<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    //$q="SELECT * FROM work_order where id =".$_GET['id']; echo $q;
    //$user = $conn->query("SELECT * FROM work_order where order_no =".$_GET['order_no'] );
    $user = $conn->query("SELECT * FROM work_order where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$order_no=$meta['order_no']; //echo $order_no;
//$mid=$meta['id'];
$ltype=$_SESSION['login_type']; //echo $ltype;  
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];
?>
 
<div class="col-12"> 
    <div class="card card-outline card-primary">
        <div class="card-body">
              <?php
                $cname="SELECT cus_company_name from customer where cus_company_code ='".$_GET['cid']."' "; //echo $cname;
			    $cname_res=mysqli_query($conn,$cname);
			    while($cname_row=mysqli_fetch_array($cname_res)){
			        $company_name=$cname_row['cus_company_name'];
			    }
			    $ename="SELECT eq_name from equipment where eq_id ='".$_GET['eqid']."' "; //echo $ename;
			    $ename_res=mysqli_query($conn,$ename);
			    while($ename_row=mysqli_fetch_array($ename_res)){
			        $eq_name=$ename_row['eq_name'];
			    }
			    echo '<h3 class="m-0">Transfer Offer to Tecnicians for Calibration : '; 
			    echo'&nbsp;';echo $company_name; echo'</h3>';
            ?> 
        </div>
    </div>
</div>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-woc-d">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="assign_by" id="assign_by" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="assign_date" id="assign_date" class="form-control" value="<?php $dt=date ('Y-m-d');echo $dt; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	<!--	<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    <!--
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Receipt No</label>
					
					<?php
					    $d=date('dmY'); 
					    $p="SELECT prefix from company_msts where Company_Code='$com'"; //echo $p;
					    $p_res=mysqli_query($conn,$p);
					    while($p_row=mysqli_fetch_array($p_res)){
                            $pr=$p_row['prefix'];
					    }
					?>
					<?php 
					    $cus="SELECT count(id) as m from work_order_chd where customer_id='".$_GET['cid']."'"; //echo $cus; 
					    //$cus="SELECT max(id) as m from work_order_chd where customer_id='".$_GET['cid']."'"; //echo $cus; 
					    $cus_res=mysqli_query($conn,$cus);
					    while($cus_row=mysqli_fetch_array($cus_res)){
                            $maxid=$cus_row['m'];
					    }
					    $maxid=$maxid+1;
					?>
					<?php
					    $date = date('d-m-Y'); //echo $date;
					    $month = date('m', strtotime($date));  
                        $year = date('Y', strtotime($date)); 
                        $pre=$pr.'/'.$month.'/'. $year.'/'.$maxid;  
					?>
				</div>
			</div>
			-->
			<?php
					    $d=date('dmY'); 
					    $p="SELECT prefix from company_msts where Company_Code='$com'"; //echo $p;
					    $p_res=mysqli_query($conn,$p);
					    while($p_row=mysqli_fetch_array($p_res)){
                            $pr=$p_row['prefix'];
					    }
					?>
					<?php 
					    $cus="SELECT count(id) as m from work_order_chd where customer_id='".$_GET['cid']."'"; //echo $cus; 
					    //$cus="SELECT max(id) as m from work_order_chd where customer_id='".$_GET['cid']."'"; //echo $cus; 
					    $cus_res=mysqli_query($conn,$cus);
					    while($cus_row=mysqli_fetch_array($cus_res)){
                            $maxid=$cus_row['m'];
					    }
					    $maxid=$maxid+1;
					?>
					<?php
					    $date = date('d-m-Y'); //echo $date;
					    $month = date('m', strtotime($date));  
                        $year = date('Y', strtotime($date)); 
                        $pre=$pr.'/'.$month.'/'. $year.'/'.$maxid;  
					?>
			<input class="form-control" type="hidden" name="receipt_no" value="<?php echo $pre; ?>" readonly />
			
			
			<input type="hidden" name="approved_status" value="Offer_Draft">
			<input type="hidden" class="form-control" name="order_mst_id" value="<?php echo isset($meta['order_no']) ? $meta['order_no'] : '' ?>" readonly>
			<input type="hidden" class="form-control" name="customer_id" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id'] : '' ?>" readonly>
			
			<input type="hidden" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : '' ?>">
			<input type="hidden" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : '' ?>">
			<input type="hidden" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv'] : '' ?>">
			
			
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Product/Item Name</label> 
					<Select class="form-control" name="eq_uuc" id="eq_uuc" required>
					    <option value="<?php echo $meta['eq_uuc'] ?>"><?php echo $meta['eq_uuc'] ?></option>
					<?php
					    $uuc="SELECT id, eq_name,eq_itentification_no from equipment where eq_type='UUC' AND customer_id='".$meta['customer_id']."' order by id DESC";
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)){
					        $uucn=$uuc_row['eq_name'];
					?>
					<option value="<?php echo $uuc_row['id'] ?>"><?php echo $uuc_row['eq_name'] ?></option>
					<?php } ?>
					</Select>
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i>New Equipment</a></label>
				</div>
			</div>
			<script>
                 $('#create_equipment').click(function(){
                    uni_modal('Product/Item Name Entry','create_equipment_details_commercial_modal.php?id=<?php echo $_GET['id']?>&cid=<?php echo $meta['customer_id'] ?>')
                  })
            </script>
            <div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Service</label>
					<Select class="form-control" name="service_id" id="service_id" required>
					    <option></option>
					    <?php
					        $srv="SELECT service_name,id from service";
					        $srv_res=mysqli_query($conn,$srv);
					        while($srv_row=mysqli_fetch_array($srv_res)){
					    ?>
					    <option value="<?php echo $srv_row['id'] ?>"><?php echo $srv_row['id'] ?> : <?php echo $srv_row['service_name'] ?></option>
					    <?php } ?>
					</Select>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Price</label>
					<input type="number" class="form-control" name="price" value="<?php echo isset($meta['price']) ? $meta['price'] : '' ?>" required>
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Quantity</label>
					<input type="number" class="form-control" id="qty" name="qty" value="<?php echo isset($meta['qty']) ? $meta['qty'] : '' ?>" min="1" max="50">
				</div>
			</div>
			-->
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-woc-d">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_work_order'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		    <div class="row">
		        <!-- 
		        <table style="border:1px solid #ccc; width:100%">
                    <tr>
                    <td style="border-right:0px solid #ccc;padding: 10px 0;width:150px;text-align:center"><img src="uploads/iso.gif" height="100px"></td>
                    <td style="border-right:0px solid #ccc;padding: 30px 0;width:230px;text-align:center">DYSIN Internation Ltd</td>
                    <td style="border-right:0px solid #ccc;padding: 10px 0;width:120px;text-align:center"><img src="uploads/dysin_logo.gif" height="100px"></td>
                    <td >&nbsp;<b>Calibration Laboratory</b><br>&nbsp;2/K, Road-04,Plot-19, Rupnagar I/A<br>&nbsp;Mirpur, Dhaka-1216</td>
                    </tr>
                </table>
                -->
		        <table class="table table-success table-striped">
                  <thead>
                    <tr>
                      <th scope="col" style="text-align:left;border-right:1px solid #ccc;">#</th>
                      <th scope="col">Product/Item Name</th>
                      <th scope="col" style="text-align:left;border-left:1px solid #ccc;">Description</th>
                      <th scope="col" style="text-align:right;border-left:1px solid #ccc;border-right:1px solid #ccc;">Per Unit Price</th>
                      <!--<th scope="col">Quntity</th>-->
                      <th scope="col" style="text-align:center;">Action</th>
                    </tr>
                  </thead>
                  <tbody> 
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC"; echo $q;
					    $qry = $conn->query("SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC");
					while($row= $qry->fetch_assoc()):
					   $sid= $row['service_id']; 
					?>
                    <tr>
                      <th scope="row" style="text-align:left;border-right:1px solid #ccc;"><?php echo $i++ ?></th>
                      <td>
                      <?php 
                        $ename="SELECT eq_name,eq_itentification_no from equipment where id ='".$row['eq_uuc']."' "; //echo $ename;
                        $ename_res=mysqli_query($conn,$ename);
                        while($ename_row=mysqli_fetch_array($ename_res)){
                            $un=$ename_row['eq_name'];
                            $uID=$ename_row['eq_itentification_no'];
                        }
                       echo ucwords($un) ;
                       //echo ucwords($uID) ;echo' : ';  echo ucwords($un) ;
                      ?>
                      </td>
                      <td style="text-align:left;border-left:1px solid #ccc;">
                            <?php 
                            $sname="SELECT service_name from service where id ='".$sid."' "; //echo $sname;
                            $sname_res=mysqli_query($conn,$sname);
                            while($sname_row=mysqli_fetch_array($sname_res)){
                                $sname1=$sname_row['service_name'];
                            }
                           echo ucwords($sname1);
                          ?>
                          
                      </td>
                      <td style="text-align:right;border-left:1px solid #ccc;border-right:1px solid #ccc;"><?php echo ucwords($row['price']) ?></td> 
                      <!--<td><?php echo ucwords($row['qty']) ?></td>-->
                      <td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true"> 
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <!--
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_3&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Reading</a>
		                      <div class="dropdown-divider"></div>
		                      
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_details_commercial&id=<?php echo $row['id'] ?>&cid=<?php echo $_GET['cid'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      
		                      
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_details_commercial_approve&id=<?php echo $row['id']?>&cid=<?php echo $row['customer_id']; ?>" data-id="<?php echo $row['id'] ?>">Approve</a>
		                      <div class="dropdown-divider"></div>
		                      -->
		                      <a class="dropdown-item delete_woc_d" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td>
                    </tr>
                    <?php endwhile ?>
                    <tr><td colspan="6">
                        
                    <!-- test approval -->
                    
                    <form action="" id="transfer-to-technician">
                    <div class="col-lg-12"> 
                    	<div class="row">
                    	    <input type="hidden" name="order_mst_id" value="<?php echo $order_no; ?>">
                    	    <input type="hidden" name="approved_user" value="<?php echo $_SESSION['login_id'] ?>">
                    		<input type="hidden" class="form-control" name="approved_ip" value="<?php echo $ip?>">
                    		<input type="hidden" class="form-control" name="approved_at" value="<?php echo $t?>">
                    		
                    		<div class="col-md-6">
                    		   <div class="form-group">
                        			<button class="btn btn-flat form-control  bg-gradient-primary" form="transfer-to-technician">Transfer to Technician </button>
                        	    </div>
                        	 </div>
                        	 <div class="col-md-6">
                    		   <div class="form-group">
                        			<a  href="./welcome.php?page=create_order_master_details_commercial_print&id=<?php echo $_GET['id']?>&cid=<?php echo $_GET['cid']?>" id="manage_offer"  class="btn btn-flat form-control  bg-gradient-primary" >Print Preview</a>
                        	    </div>
                        	 </div>
                        	 <!--
                        	 <div class="col-md-6">
                    		   <div class="form-group">
                        			<a  href="javascript:void(0)" id="manage_offer"  class="btn btn-flat form-control  bg-gradient-primary" >Print Preview</a>
                        	    </div>
                        	 </div>
                        	 -->
                	</form>
                    </div>
                    <!-- end test approval -->  
                    </td></tr>
                   </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    <script>
     $('#manage_offer').click(function(){
        uni_modal('Manage Offer','create_order_master_details_commercial_print.php?id=<?php echo $row['id'] ?>')
      })
  </script>

<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_equipment').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","view_equipment.php?id="+$(this).attr('data-id'))
	})
	$('.delete_woc_d').click(function(){
	_conf("Are you sure to delete this Child Info?","delete_woc_d",[$(this).attr('data-id')])
	})
	})
	function delete_woc_d($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_woc_d',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},500)

				}
			}
		})
	}
</script>
<script>
    
    $(document).ready(function() {
    $('#eq_uuc').on('change', function() {
    var eq_uuc = this.value;
    $.ajax({
    url: "fetch_resolution_by_eq_uuc.php",
    type: "POST",
    data: {
    eq_uuc: eq_uuc
    },
    cache: false,
    success: function(result){
    $("#resolution").html(result);
    }
    });
    });
    });
    

    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_unit_by_serviceID.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#unit").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_stdID_by_serviceID.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#eq_standard").html(result);
    }
    });
    });
    });
    
     $(document).ready(function() {
    $('#customer_id').on('change', function() {
    var customer_id = this.value;
    $.ajax({
    url: "fetch_industry_id_by_com_id.php",
    type: "POST",
    data: {
    customer_id: customer_id
    },
    cache: false,
    success: function(result){
    $("#industry_id").html(result);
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
	}
</script>
<script>
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_unit_by_service.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#eq_standard").html(result);
    }
    });
    });
    });
</script>
<script>
	$('#manage-woc-d').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_woc_d',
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
					    location.reload()
						//location.href = 'welcome.php?page=create_order_master_details&id='+ id
						 //window.location.href = response.welcome.php + "?page=" + response.create_order_master_details+ "&id=" response.id.toString() 
					},750)
				}
			}
		})
	})
	
	$('#transfer-to-technician').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_transfer_technician',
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
					location.href = 'welcome.php?page=list_of_work_order_commercial'
					},250)
				}
			}
		})
	})
</script>