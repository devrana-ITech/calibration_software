<?php include('config/db.php') ?>
<?php
//$q="SELECT * FROM equipment where id =".$_GET['uuc']; echo $q;
if(isset($_GET['uuc'])){
    $eq = $conn->query("SELECT * FROM equipment where id =".$_GET['uuc'] );
    foreach($eq->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
//$q="SELECT woc.*, se.service_name FROM work_order_chd woc, service se where woc.service_id = se.id AND woc.id = '".$_GET['woc_id']."' and  woc.order_mst_id ='".$_GET['order_id']."' AND woc.eq_uuc='".$_GET['uuc']."' LIMIT 1" ;echo $q;
    //$woc = $conn->query("SELECT woc.*, se.service_name FROM work_order_chd woc, service se where woc.service_id = se.id AND woc.id = '".$_GET['woc_id']."' and  woc.order_mst_id ='".$_GET['order_id']."' AND woc.eq_uuc='".$_GET['uuc']."' LIMIT 1" );
    $woc = $conn->query("SELECT woc.*, se.service_name FROM work_order_chd woc LEFT JOIN service se ON woc.service_id = se.id WHERE woc.id = '".$_GET['woc_id']."' AND woc.order_mst_id = '".$_GET['order_id']."' AND woc.eq_uuc = '".$_GET['uuc']."' LIMIT 1" );
    foreach($woc->fetch_array() as $m =>$n){
	$child[$m] = $n;
}
}
	
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id']; 
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");

// With user
//$q="SELECT * FROM work_order_chd where user ='".$_SESSION['login_id']."' AND id = '".$_GET['woc_id']."' and order_mst_id ='".$_GET['order_id']."' AND eq_uuc='".$_GET['uuc']."' order by id DESC" ; echo $q;
//without user
$woc_sql = $conn->query("SELECT * FROM work_order_chd where id = '".$_GET['woc_id']."' and order_mst_id ='".$_GET['order_id']."' AND eq_uuc='".$_GET['uuc']."' order by id DESC" );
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
                <H4><?= $com_name ?> : &nbsp;&nbsp;<?php echo $_GET['uuc'] ?>-<?= $meta['eq_name'] ?> | <font color="red"><?= $child['service_name']?></font></h4>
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
    		        if($_GET['n']=='1'){ 
    		    ?>
    		    <a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" id="update_equipment_modal">Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?></a>
    		    <a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" id="update_dates_modal">Dates_Change: <?php echo $_GET['woc_id'] ?></a>
    		    
    		    <?php
    		        }else if($child_sql['approved_status']=='Open'){
    		    ?>
    		    <a class="btn btn-flat  bg-gradient-secondary mx-2" >Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?></a>
    		    
    		    <a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" id="update_dates_modal">Dates_Change: <?php echo $_GET['woc_id'] ?></a>
    		  
    		    <?php }else{ ?>
    		    <a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" id="update_equipment_modal">Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?></a>
    		    <a class="btn btn-flat  bg-gradient-primary mx-2" href="javascript:void(0)" id="update_dates_modal">Dates_Change: <?php echo $_GET['woc_id'] ?></a>
    		    
    		    <?php } ?>
    		</div>
    	</div>
    	
        <script>
             $('#update_equipment_modal').click(function(){
                uni_modal('Details Entry of UUC: <?php echo $_GET['uuc'] ?>-<?php echo $meta['eq_name'] ?>','equipment_edit_modal.php?uuc=<?php echo $_GET['uuc'] ?>')
              })
        </script> 
        
        <script>
             $('#update_dates_modal').click(function(){
                uni_modal('Dates_change: <?php echo $_GET['woc_id'] ?>','dates_change_modal.php?woc_id=<?php echo $_GET['woc_id'] ?>')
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
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Rel. Hum.</label>
					<input type="text" name="relative_humidity" value="<?php echo isset($child_sql['relative_humidity']) ? $child_sql['relative_humidity']: '' ?>" class='form-control form-control-sm' required>
				</div>
			</div>
			
			<!--<div class="col-md-1">-->
			<!--	<div class="form-group">-->
			<!--		<label for="" class="control-label">Unit</label>-->
			<!--		<SELECT name="relative_humidity_unit" class='form-control form-control-sm' required>-->
					    <?php
					       // $sql_r="SELECT eq_unit_name from eq_unit where service_id='13'";
					       // $res_r=mysqli_query($conn,$sql_r);
					       // while($row_r=mysqli_fetch_array($res_r)){
					    ?>
					    <!--<option value="<?php  echo  $row_r['eq_unit_name']?>"><?php echo $row_r['eq_unit_name']?></option>-->
					    <?php
					       // }
					    ?>
			<!--		 </SELECT>-->
			<!--	</div>-->
			<!--</div>-->
			
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Temp</label>
					<input type="text" name="temperature" value="<?php echo isset($child_sql['temperature']) ? $child_sql['temperature']: '' ?>" class='form-control form-control-sm' required>
				</div>
			</div>
			<!--<div class="col-md-1">-->
			<!--	<div class="form-group">-->
			<!--		<label for="" class="control-label">Unit</label>-->
			<!--		<SELECT name="temperature_unit" class='form-control form-control-sm' required>-->
			<!--		    <option value="°C">°C</option>-->
			<!--		    <option value="°F">°F</option>-->
			<!--		</SELECT>-->
			<!--	</div>-->
			<!--</div>-->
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
			<div class="col-md-2">
			    <label for="" class="control-label" >Condition</label>
			    <input type="text" class="form-control form-control-sm" name="contidion_on_rept" value="<?php echo isset($child_sql['contidion_on_rept']) ? $child_sql['contidion_on_rept'] : '' ?>" required>
			</div>
			<div class="col-md-1">
			    <label for="" class="control-label" >Resolution</label>
			    <input type="text" class="form-control form-control-sm" name="resolution" value="<?php echo isset($child_sql['resolution']) ? $child_sql['resolution'] : '' ?>" required>
			</div>
			<div class="col-md-1">
			    <label for="" class="control-label" >Eq. Unit</label>
			    <SELECT type="text" class="form-control form-control-sm" name="uuc_unit">
				    <?php if(isset($child_sql['id'])!= ''){ ?>
            		<option value="<?php echo $child_sql['uuc_unit']; ?>" ><?php echo $child_sql['uuc_unit']; ?></option>
            		<?php }else{ ?>
				    <option>Select Name</option>
				    <?php } ?>
				    <?php
				    $unit="SELECT distinct eq_unit_name from eq_unit where delete_cd='Y' order by id ASC"; //echo $unit;
				    $unit_res=mysqli_query($conn,$unit);
				    while($unit_row=mysqli_fetch_array($unit_res)){
				    ?>
				    <option value="<?php echo $unit_row['eq_unit_name']?>"><?php echo $unit_row['eq_unit_name']?></option>
				    <?php } ?>
				 </SELECT>
			</div>
			
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Meniscus</label>
					<input type="text" name="meniscus" value="<?php echo isset($child_sql['meniscus']) ? $child_sql['meniscus']: '' ?>" class='form-control form-control-sm' >
				</div>
			</div>
			
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Coef.Therm.</label>
					<input type="text" name="coeff_thermal_exp" value="<?php echo isset($child_sql['coeff_thermal_exp']) ? $child_sql['coeff_thermal_exp']: '' ?>" class='form-control form-control-sm' >
				</div>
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
		                <td style="border-right:1px solid #333"><a href="./welcome.php?page=calibration_reading_child_new_working&woc_id=<?= $row['id'] ?>&order_id=<?= $_GET['order_id'] ?>&uuc=<?= $_GET['uuc'] ?>&cid=<?= $_GET['cid'] ?>"><?php echo $row['service_name'] ?></a>&nbsp;|&nbsp;</td>
		                <?php } ?>
		                <td>
		                    <a href="./welcome.php?page=calibration_reading_child_new_working&woc_id=<?= $_GET['woc_id'] ?>&order_id=<?= $_GET['order_id'] ?>&uuc=<?= $_GET['uuc'] ?>&cid=<?= $_GET['cid'] ?>&n=1">New</a>
		                    &nbsp;|&nbsp;
		                    <?php
		                    $wid=$_GET['woc_id']; 
		                    $n=$_GET['n'];
		                    if(!empty($wid)){
		                    ?>
		                    <a class="delete_woc" href="javascript:void(0)" data-id="<?= $_GET['woc_id'] ?>"><font color="red"><i>Delete</i></font></a>
		                    <?php
		                    }else  {
		                    ?>
		                    <a href="#"><font color="#fff">Delete</font></a> 
		                    <?php
		                        }
		                    ?>
		                     &nbsp;|&nbsp;
		                    <?php
		                    $wid=$_GET['woc_id']; 
		                    $n=$_GET['n'];
		                    if(!empty($wid)){
		                    ?>
		                    <a class="show_raw" href="./welcome.php?page=show_raw_data&id=<?= $_GET['woc_id'] ?>" data-id="<?= $_GET['woc_id'] ?>"><font color="blue"><i>View Raw Data</i></font></a>
		                    <?php
		                    }else  {
		                    ?>
		                    <a href="#"><font color="#fff">View Raw Data</font></a> 
		                    <?php
		                        }
		                    ?>
		                </td>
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
		                   <SELECT  class="from-control select2" id="service_id" name="service_id" value="<?php echo $eq_n;?>" required >
		                    <?php if($child_sql['service_id']) {?>
		                    <option value="<?php echo $child_sql['service_id'] ?>"><?php echo $child_sql['service_id'] ?></option>
		                    <?php }else{ ?>
        			        <option value="" disabled selected></option>
        			        <?php } ?>
        			        
        			        <?php
        			          //  $serviceName="SELECT id, service_name from service where Company_Code='$ccode'";//form-control-border select2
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
                		        if($_GET['n']=='1'){ 
                		   ?>
                		   <button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-data-woc" style="width:100%;border-radius:4px">Calibration Start</button>
                		   <?php }else if($child_sql['approved_status']=='Open'){ ?>
		                   <input type="button"  value="Calibration Start" class="btn btn-flat  bg-gradient-secondary mx-2" style="width:100%;border-radius:4px;">
		                   <?php }else{ ?>
		                   <input type="button"  value="Calibration Start" class="btn btn-flat  bg-gradient-secondary mx-2" style="width:100%;border-radius:4px;">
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
        			            $el="SELECT em.element_id, em.element
                                FROM element_master em, service se
                                WHERE
                                em.work_sheet_id = se.worksheet_ref and 
                                se.id='".$child_sql['service_id']."' AND em.delete_cd='Y'"; //echo $el;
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
        				    
        				        <input type="hidden" name="page" value="calibration_reading_child_new_working">
        				        <input type="hidden" name="action" value="rc">
        				        <input type="hidden" name="cname" value="<?php echo $_GET['cname']?>">
        				        <input type="hidden" name="order_id" value="<?php echo $_GET['order_id']?>">
        				        <input type="hidden" name="uuc" value="<?php echo $_GET['uuc']?>">
        				        <input type="hidden" name="cid" value="<?php echo $_GET['cid']?>">
        				        <input type="hidden" name="woc_id" value="<?php echo $_GET['woc_id']?>">
        				        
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
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMS'){
            include('calibration_reading_for_row_column_dms.php');
        }else if($_GET['action']=='rc' && $_GET['content_type']=='MSDMS'){
            include('calibration_reading_for_row_column_msdms.php');
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMPRU'){
            include('calibration_reading_for_row_column_dmpru.php');
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DM'){
            include('calibration_reading_for_row_column_dm.php');
        }else if($_GET['content_type']=='PRESSUR1'){
            include('calibration_reading_for_row_column_pressure_rk.php');
        }else if($_GET['content_type']=='PRESSURE'){
            include('calibration_reading_for_row_column_pressure.php');
        }else if($_GET['content_type']=='BAL_REP'){
            include('calibration_reading_for_row_column_repeatability.php'); // New Add Element 26/06/2025 Rana
        }else if($_GET['content_type']=='BAL_LINE'){
            include('calibration_reading_for_row_column_linearity.php'); // New Add Element 15/07/2025 Rana
        }else if($_GET['content_type']=='BAL_OF_C'){
            include('calibration_reading_for_row_column_balance.php');  // New Add Element 05/07/2025 Rana
        }else if($_GET['content_type']=='AIR_DEN'){
            include('calibration_reading_for_row_column_airdensity.php');  // New Add Element 05/07/2025 Rana
        }else if($_GET['content_type']=='BAL_HYS'){
            include('calibration_reading_for_row_column_hysteresis.php');  // New Add Element 05/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMU'){
            include('calibration_reading_for_row_column_dmu.php');  // New Add Element 26/05/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMP'){
            include('calibration_reading_for_row_column_dmp.php');  // New Add Element 10/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMPU'){
            include('calibration_reading_for_row_column_dmpu.php');  // New Add Element 15/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMPT'){
            include('calibration_reading_for_row_column_dmpt.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMPTU'){
            include('calibration_reading_for_row_column_dmptu.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMMSPT'){
            include('calibration_reading_for_row_column_dmmspt.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='V'){
            include('calibration_reading_for_row_column_vernier.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='IRRADI'){
            include('calibration_reading_for_row_column_irradiance.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='MICRO_D'){
            include('calibration_reading_for_row_column_micropipette_data.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='MIC_D'){
            include('calibration_reading_for_row_column_micrometer.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='VOL_D'){
            include('calibration_reading_for_row_column_volume_data.php');  // New Add Element 17/07/2025 Rana
        }else if($_GET['action']=='rc' && $_GET['content_type']=='DMRU'){
            include('calibration_reading_for_row_column_dmru.php');  // New Add Element 17/07/2025 Rana
        }
        // else if($_GET['action']=='rc'){
        //     include('calibration_reading_for_row_column.php');
        // }
        ?>
        <!-- END Row and Colum Select Option -->
        
<script>
	$(document).ready(function(){
	$('#list').dataTable()
	$('.delete_woc').click(function(){
	_conf("Are you sure to delete this data?","delete_woc",[$(this).attr('data-id')])
	})
	})
	function delete_woc($id){
		start_load()
		$.ajax({
			url:'delete_calibration_reading_WOC.php',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
				    let newURL = new URL(window.location.href);
                    newURL.searchParams.set("woc_id", "");
            
                    // Change the browser's address bar
                    window.history.pushState({ path: newURL.href }, '', newURL.href);
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					})

				}
			}
		})
	}
</script>    	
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
						//let redirectUrl = `welcome.php?page=calibration_reading_child_new_working&woc_id=${resp.woc_id}&order_id=${resp.order_id}&uuc=${resp.uuc}&cid=${resp.cid}`;
						//location.href = redirectUrl;
					},150)
				}
			}
		})
	})
</script>
<!--
<script>
    $('#manage-data-woc').submit(function(e) {
    e.preventDefault();
    start_load();

    $.ajax({
        url: 'save_data_woc.php',
        data: new FormData($(this)[0]),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        type: 'POST',
        success: function(resp) {
            console.log(resp); // Debugging

            try {
                let data = JSON.parse(resp);
                console.log(data); // Debugging parsed response

                if (data.success) {
                    alert_toast('Data successfully saved', "success");

                    setTimeout(function() {
                        //let redirectUrl = `welcome.php?page=calibration_reading_child_new_working&woc_id=${data.woc_id}&order_id=${data.order_id}&uuc=${data.uuc}&cid=${data.cid}`;
                        let redirectUrl = 'www.google.com';
                        console.log('Redirecting to:', redirectUrl);
                        //location.href = redirectUrl;
                        window.location.assign(redirectUrl);
                    }, 150);
                } else {
                    alert_toast('An error occurred while saving data.', "error");
                }
            } catch (e) {
                console.error('Error parsing JSON:', e, resp);
                alert_toast('An error occurred while saving data.', "error");
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            alert_toast('A server error occurred.', "error");
        }
    });
});
</script>
-->