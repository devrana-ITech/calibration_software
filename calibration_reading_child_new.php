<?php include('config/db.php') ?>
<?php
//$q="SELECT * FROM equipment where id =".$_GET['uuc']; echo $q;
if(isset($_GET['uuc'])){
    $eq = $conn->query("SELECT * FROM equipment where id =".$_GET['uuc'] );
    foreach($eq->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
        //if(isset($_GET['id'])){
        //If we get ID from child
            //$woc = $conn->query("SELECT * FROM work_order_chd where id =".$_GET['id'] );
        //}else{
            $woc = $conn->query("SELECT * FROM work_order_chd where order_mst_id ='".$_GET['order_id']."' AND eq_uuc='".$_GET['uuc']."' LIMIT 1" );   
        //}
        foreach($woc->fetch_array() as $m =>$n){
	    $child[$m] = $n;
    
    //$woc = $conn->query("SELECT * FROM work_order_chd where order_mst_id ='".$_GET['order_id']."' AND eq_uuc='".$_GET['uuc']."' LIMIT 1" );
    //foreach($woc->fetch_array() as $m =>$n){
	//$child[$m] = $n;
}
}
	
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id']; 
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$woc_sql = $conn->query("SELECT * FROM work_order_chd where user ='".$_SESSION['login_id']."' AND  order_mst_id ='".$_GET['order_id']."' AND eq_uuc='".$_GET['uuc']."' order by id DESC" );
    foreach($woc_sql->fetch_array() as $p =>$q){
	$child_sql[$p] = $q;
    }
?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <div class="row">
                <?php
                    $comName="SELECT cus_company_name from customer where cus_company_code ='".$child['customer_id']."'"; 
                    $comRes=mysqli_query($conn,$comName);
                    while($comRow=mysqli_fetch_array($comRes)){
                        $com_name=$comRow['cus_company_name'];
                    }
                ?>
                <H4><?= $com_name ?> : &nbsp;&nbsp;<?php echo $_GET['uuc'] ?>-<?= $meta['eq_name'] ?></h4>
            </div>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline">
		<form action="" id="manage-data-woc">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		
		<input type="hidden" name="eq_uuc" value="<?php echo $_GET['uuc'] ?>">
		<input type="hidden" name="order_mst_id" value="<?php echo $_GET['order_id'] ?>">
		<input type="hidden" name="offer_chd_id" value="<?php echo $_GET['offer_chd_id'] ?>">
		
		
		<input type="hidden" name="issue_date" value="<?php echo $child['issue_date'] ?>">
		<input type="hidden" name="due_date" value="<?php echo $child['due_date'] ?>">
		<input type="hidden" name="order_recv" value="<?php echo $child['order_recv'] ?>">
		<input type="hidden" name="group_id" value="<?php echo $child['group_id'] ?>">
		<input type="hidden" name="eq_standard" value="<?php echo $child['eq_standard'] ?>">
		<input type="hidden" name="receipt_no" value="<?php echo $child['receipt_no'] ?>">
		
		
		
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo $_GET['cid'] ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    		    <?php
    		        if($child_sql['approved_status']=='Open'){
    		    ?>
    		    <a class="btn btn-flat  bg-gradient-secondary mx-2" >Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?></a>
    		    <?php }else{ ?>
    		    <a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" id="update_equipment_modal">Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?></a>
    		    <?php } ?>
    		</div>
    	</div>
    	
        <script>
             $('#update_equipment_modal').click(function(){
                uni_modal('Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?>','equipment_edit_modal.php?uuc=<?php echo $_GET['uuc'] ?>')
              })
        </script> 
        <table width="100%"></tr><td align="center">
        <table style="border:1px solid #ccc; width:99%">
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php echo $meta['eq_name'] ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php echo isset($meta['eq_serial']) ? $meta['eq_serial'] : '' ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php echo isset($meta['eq_model']) ? $meta['eq_model'] : '' ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
               <?php echo isset($meta['eq_itentification_no']) ? $meta['eq_itentification_no'] : '' ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php echo isset($meta['eq_manufacturer']) ? $meta['eq_manufacturer'] : '' ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <table cellspacing="0" cellpadding="0" width="100%">
                    <tr>
                        <td width="100%">
                            <?php echo isset($meta['eq_range']) ? $meta['eq_range'] : '' ?>
                        </td>
            		</tr>
            	</table>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Unit </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php echo isset($meta['eq_unit']) ? $meta['eq_unit'] : '' ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Resolution in</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php echo $meta['eq_resolution']; ?><input type="hidden" name="resolution" value="<?php echo $meta['eq_resolution']; ?>">
            </td>
        </tr>
        </table>
        </td></tr></table>
        <!-- Environmental Details -->
    	<div class="col-lg-12">
            <div class="row" style="text-align:center;">
                <table style="border:0px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
        	    <tr>
    				<td width="100%"  style="border-bottom:1px solid #ccc;text-align:center; padding:5px;font-weight:bold;font-size:15pt">Environmental Details</td>
    			</tr>
    			</table>
    		</div>
        </div>
    <div class="col-lg-12">
        <div class="row">
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Rel. Humidity</label>
					<input type="text" name="relative_humidity" value="<?php echo isset($child_sql['relative_humidity']) ? $child_sql['relative_humidity']: '' ?>" class='form-control form-control-sm' required>
				</div>
			</div>
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Unit</label>
					<SELECT name="relative_humidity_unit" class='form-control form-control-sm' required>
					    <?php
					        $sql_r="SELECT eq_unit_name from eq_unit where service_id='13'";
					        $res_r=mysqli_query($conn,$sql_r);
					        while($row_r=mysqli_fetch_array($res_r)){
					    ?>
					    <option value="<?php echo $row_r['eq_unit_name']?>"><?php echo $row_r['eq_unit_name']?></option>
					    <?php
					        }
					    ?>
					 </SELECT>
				</div>
			</div> 
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Temp</label>
					<input type="text" name="temperature" value="<?php echo isset($child_sql['temperature']) ? $child_sql['temperature']: '' ?>" class='form-control form-control-sm' required>
				</div>
			</div>
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Unit</label>
					<SELECT name="temperature_unit" class='form-control form-control-sm' required>
					    <option value="°C">°C</option>
					    <option value="°F">°F</option>
					</SELECT>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Location</label>
					<input type="text" name="location" value="<?php echo isset($child_sql['location']) ? $child_sql['location']: '' ?>" class='form-control form-control-sm'>
				</div>
			</div>
			<div class="col-md-2">
		    <label for="" class="control-label" Details of Standard Instrument>Calibrated By</label>
		    <?php
	            $uName="SELECT name from users where Company_Code='".$ccode."' and delete_cd='Y'";
	            $uRes=mysqli_query($conn,$uName);
	            while($u_row=mysqli_fetch_array($uRes)){
	               $uname=$u_row['name'] ;
	            }
	        ?>
		    <Select class="from-control form-control-sm form-control-border select2" name="assign_to" id="assign_to" required>
		        <?php if($child_sql['service_id']) {?>
                <option value="<?php echo $child_sql['assign_to'] ?>"><?php echo $child_sql['assign_to'] ?>  <?php //echo $uname ?></option>
                <?php }else{ ?>
		        <option value="" disabled selected></option>
		        <?php } ?>
		        
			<?php
			    $d=date('dmY'); 
			    $emp="SELECT id, name from users where Company_Code='$ccode'";
			    $emp_res=mysqli_query($conn,$emp);
			    while($emp_row=mysqli_fetch_array($emp_res)){
			?>
			<option value="<?php echo $emp_row['id'] ?>"><?php echo $emp_row['name'] ?> : <?php echo $emp_row['id'] ?></option>
			<?php } ?>
			</Select>
			</div>
			<div class="col-md-3">
			    <label for="" class="control-label" >Condition of Instrument</label>
			    <input type="text" class="form-control form-control-sm" name="contidion_on_rept" value="<?php echo isset($child_sql['contidion_on_rept']) ? $child_sql['contidion_on_rept'] : '' ?>" required>
			</div>
		   </div>
		</div>
		<div class="col-lg-12" style="background-color:#ddd">
		    <div class="row">
		        <div class="col-lg-12"
		        <table width="100%" cellspacing="0" cellpadding="0" border="1">
		            <tr>
		                <?php
		                    $sql="SELECT woc.id, ser.service_name 
                                    from service ser
                                    INNER JOIN work_order_chd woc ON
                                    ser.id = woc.service_id AND
                                    woc.order_mst_id = '".$_GET['order_id']."' AND
                                    woc.eq_uuc='".$_GET['uuc']."'";
		                
                            $result=mysqli_query($conn,$sql);
                            while($row=mysqli_fetch_array($result)){
                        ?>
		                <td style="border-right:1px solid #333"><a href="./welcome.php?page=calibration_reading_child_new&id=<?= $row['id'] ?>&order_id=<?= $_GET['order_id'] ?>&uuc=<?= $_GET['uuc'] ?>&cid=<?= $_GET['cid'] ?>"><?= $row['service_name'] ?>&nbsp;|&nbsp;</td>
		                <?php } ?>
		            </tr>
		      </table>
		      </div>
		    </div>
		</div>
		<div class="col-lg-12" style="background-color:#ddd">
		   <div class="row">
		       <table width="100%"><tr><td align="center">
		       <table width="99%">
		           <tr><td width="50%"><b>&nbsp;</b></td><td width="50%">&nbsp;</td></tr>
		           <tr>    
		               <td width="50%">
		                   <SELECT  class="from-control form-control-border select2" id="service_id" name="service_id" required >
		                    <?php if(isset($_GET['id'])) { ?>
		                    <?php
		                        //$sname="SELECT service_name from service where id='".$child['service_id']."'"; 
		                        //$sname_res=mysqli_query($conn,$sname);
		                        //while($sname_row=mysqli_fetch_array($sname_res)){
		                            //$ser_sname=$sname_row['service_name'];
		                        //}
		                    ?>
		                    <option value="<?= $child['service_id'] ?>"><?= $ser_sname ?> : <?= $child['service_id'] ?></option>
		                    <?php }else if($child_sql['service_id']) { ?>
		                    <?php
		                        //$sname="SELECT service_name from service where id='".$child_sql['service_id']."'"; 
		                        //$sname_res=mysqli_query($conn,$sname);
		                        //while($sname_row=mysqli_fetch_array($sname_res)){
		                            //$ser_sname=$sname_row['service_name'];
		                        //}
		                    ?>
		                    <option value="<?= $child_sql['service_id'] ?>"><?= $ser_sname ?> : <?= $child_sql['service_id'] ?></option>
		                    <?php }else{ ?>
        			        <option value="" disabled selected></option>
        			        <?php } ?>
        			        
        			        <?php
        			          //  $serviceName="SELECT id, service_name from service where Company_Code='$ccode'";
        			            
        			            
                    			$serviceName="SELECT ser.id, ser.service_name 
                                                	from service ser
                                                    LEFT JOIN work_order_chd woc ON
                                                    ser.id = woc.service_id AND
                                                    woc.order_mst_id = '".$_GET['order_id']."' AND
                                                    woc.`eq_uuc`='".$_GET['uuc']."' 
                                                 where  woc.service_id IS NULL"; 
        			            
        			            $serviceRes=mysqli_query($conn,$serviceName);
        			            while($service_row=mysqli_fetch_array($serviceRes)){
        			               $service_id=$service_row['id'] ;
        			               $service_name=$service_row['service_name'] ;
        			        ?>
        			        <option value="<?php echo $service_id ?>"><?php echo $service_name ?> : <?php echo $service_id ?></option>
        			        <?php } ?>
                        </SELECT>
		               </td>
		               <td width="49%">
		                   <?php
                		        if($child_sql['approved_status']=='Open'){
                		    ?>
                		    <button class="btn btn-flat  bg-gradient-secondary mx-2" style="width:100%;border-radius:4px">Calibration Start</button>
                		    <?php }else{ ?>
		                   <button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-data-woc" style="width:100%;border-radius:4px">Calibration Start</button>
		                   <?php } ?>
		               </td>
		               <td width="1%">&nbsp;</td>
		          </tr>
		      </table>
		      </td></tr></table>
		      </form>
		 </div>
	</div>
	<div style="background-color:#ddd; height:15px;"></div>
	<form action="" method="get">
		  <div class="card card-outline" style="background-color:#ddd">
    		  <div class="row" style="99%">
    		        <div class="col-md-3">
        				<div class="form-group">
        					<a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" style="width:99%;border-radius:4px" id="master_modal">Add/View Master</a>
        				</div>
        			</div>
        			<div class="col-md-3">
        				<div class="form-group">
        					<a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" style="width:99%;border-radius:4px" id="reference_modal">Add/View Reference</a>
        				</div>
        			</div>
        			<div class="col-md-3">
        				<div class="form-group">
        					<SELECT  class="from-control form-control-border select2" id="element_id" name="element_id" required >
        					<?php
        					if(isset($_GET['element_id'])){
        					$ele="SELECT element_id, element from element_master where element_id='".$_GET['element_id']."'";
        					$re=mysqli_query($conn,$ele);
        					while($el_r=mysqli_fetch_array($re)){
        					    $element=$el_r['element'];
        					    $element_id=$el_r['element_id'];
        					}
        					}
        					?>
		                    <?php if($element_id) {?>
		                    <option value="<?php //echo $element_id ?>"><?php //echo $element ?></option>
		                    <?php }else{ ?>
        			        <option value="" disabled selected></option>
        			        <?php } ?>
        			        
        			        <?php
        			        if(isset($_GET['id'])){
        			            $el="SELECT em.element_id, em.element
                                FROM element_master em, service se
                                WHERE
                                em.work_sheet_id = se.worksheet_ref and 
                                se.id='".$child['service_id']."' AND em.delete_cd='Y'"; //echo $el;
        			        }else{
        			            $el="SELECT em.element_id, em.element
                                FROM element_master em, service se
                                WHERE
                                em.work_sheet_id = se.worksheet_ref and 
                                se.id='".$child_sql['service_id']."' AND em.delete_cd='Y'"; //echo $el;
        			        }
        			            $elRes=mysqli_query($conn,$el);
        			            while($el_row=mysqli_fetch_array($elRes)){
        			               $el_id=$el_row['element_id'] ;
        			               $element=$el_row['element'] ;
        			        ?>
        			        <option value="<?php echo $el_id ?>"><?php echo $element ?></option>
        			        <?php } ?>
                        </SELECT>
        				</div>
        			</div>
        			<select hidden id="content_type" name="content_type"></select>
        			<div class="col-md-3">
        				<div class="form-group">
        				    
        				        <input type="hidden" name="page" value="calibration_reading_child_new">
        				        <input type="hidden" name="action" value="rc">
        				        <input type="hidden" name="cname" value="<?php echo $_GET['cname']?>">
        				        <input type="hidden" name="order_id" value="<?php echo $_GET['order_id']?>">
        				        <input type="hidden" name="uuc" value="<?php echo $_GET['uuc']?>">
        				        <input type="hidden" name="cid" value="<?php echo $_GET['cid']?>">
        				        <input type="hidden" name="r" value="c">
        				        <?php
        				            if($content_type=='D'){
        				        ?>
        				            <input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" style="width:94%;border-radius:4px" class="form-control" value="Entry" required>
        				        <?php  }else{    ?>
        					        <input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" style="width:94%;border-radius:4px" class="form-control" value="Entry" required>
        					    <?php } ?>
        					
        				</div>
        			</div>
        	   </div>
        </div>
        </form>
        <script>
             $('#master_modal').click(function(){
                uni_modal('Master Entry:','master_modal.php?oid=<?php echo $child_sql['order_mst_id'] ?>&sid=<?php echo $child_sql['service_id'] ?>&uuc=<?php echo $child_sql['eq_uuc'] ?>&child_id=<?php echo $child_sql['id'] ?>')
              })
        </script>
        <script>
             $('#reference_modal').click(function(){
                uni_modal('Reference Entry:','reference_modal.php?oid=<?php echo $child_sql['order_mst_id'] ?>&sid=<?php echo $child_sql['service_id'] ?>&uuc=<?php echo $child_sql['eq_uuc'] ?>&child_id=<?php echo $child_sql['id'] ?>')
              })
        </script>
        
        <!-- Row and Colum Select Option -->
        <?php
        if($_GET['content_type']=='S'){
            include('dynamic_fields.php');
        }else if($_GET['action']=='rc'){
            include('calibration_reading_for_row_column.php');
        }
        ?>
        <!-- END Row and Colum Select Option -->
        
    	
<script>
    $(document).ready(function() {
    $('#element_id').on('change', function() {
    var element_id = this.value;
    $.ajax({
    url: "fetch_contentType_by_elementID.php",
    type: "POST",
    data: {
    element_id: element_id
    },
    cache: false,
    success: function(result){
    $("#content_type").html(result);
    }
    });
    });
    });
    </script>
<script>
	function displayImg(input,_this) {
	    if (input.files && input.files.length > 0) {
	        for(let i = 0; i < input.files.length; i++){
	            let reader = new FileReader();
    	        reader.onload = function (e) {
    	            let imgElement = document.createElement('img');
    	            imgElement.setAttribute("class", "img-fluid img-thumbnail circularImage");
    	            imgElement.setAttribute("src", e.target.result);
    	            $("#imageWrapper").append(imgElement);
    	        	//$('#cimg').attr('src', e.target.result);
    	        }
    	        reader.readAsDataURL(input.files[i]);
	        }
	        
	    }
	    /*if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }*/
	}
</script>

<script>
	$('#manage-data-woc').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_data_woc.php',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved',"success");
					setTimeout(function(){
					    location.reload();
						//location.href = 'welcome.php?page=list_of_services'
					},150)
				}
			}
		})
	})
</script>