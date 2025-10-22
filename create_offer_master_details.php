<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $id = encryptor('decrypt',$id);
    //$q="SELECT * FROM offer_msts where id =".$id; echo $q;
    $user = $conn->query("SELECT * FROM offer_msts where id =".$id );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];
?>

<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <?php 
			        $cName = $_GET['c'];
                    $cName = encryptor('decrypt',$cName);
			        echo $cName 
			     ?> 
			        <?php //echo ' '; ?><?php //echo $_GET['uuc']?> 
			        <?php //echo ' '; ?>
			        <?php //echo $_GET['identificationNO']   ?>
			    <?php //echo $_GET['work_order_id']?>
			 </b>
        </div>
    </div>
</div>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-offer-chd">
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
					<label for="" class="control-label">Customer ID</label>
					<Select class="form-control" name="customer_id" id="customer_id">
					    <option value="<?php echo $cus_row['id'] ?>"><?php echo $meta['id'] ?></option>
					    <?php
					        $cus="SELECT cus_company_name,id from customer";
					        $cus_res=mysqli_query($conn,$cus);
					        while($cus_row=mysqli_fetch_array($cus_res)){
					    ?>
					    <option value="<?php echo $cus_row['id'] ?>"><?php echo $cus_row['id'] ?> : <?php echo $cus_row['cus_company_name'] ?></option>
					    <?php } ?>
					</Select>
				</div>
			</div>
			-->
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
					$cid = $_GET['cid'];
                    $cid = encryptor('decrypt',$cid);
					    $cus="SELECT count(id) as m from offer_chd where customer_id='".$cid."'"; //echo $cus; 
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
					<input class="form-control" type="text" name="receipt_no" value="<?php echo $pre; ?>" readonly />
				</div>
			</div>	
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service</label>
					<Select class="form-control" name="service_id" id="service_id">
					    <option>Select Service </option>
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
			<input type="hidden" class="form-control" name="order_mst_id" value="<?php echo isset($meta['order_no']) ? $meta['order_no'] : '' ?>" readonly>
			<input type="hidden" class="form-control" name="customer_id" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id'] : '' ?>" readonly>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order No</label>
					<?php
					    $d=date('dmY'); 
					    $order="SELECT order_no from offer_msts where delete_cd='Y'";
					    $order_res=mysqli_query($conn,$order);
					    while($order_row=mysqli_fetch_array($order_res)){
					        $on=$order_row['order_no'];
					    }
					    if(empty($on)){
					        $on=$d;
					    }else{
					       $on=$on+1; 
					    }
					?>
					<input type="text" class="form-control" name="service_id" value="<?php echo isset($meta['service_id']) ? $meta['service_id'] : $on ?>" readonly>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order MasterID</label>
					<select class="form-control" name="order_mst_id" id="orderMst" required></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Industry ID</label>
					<select class="form-control" name="industry_id" id="industry_id" required></select>
				</div>
			</div>
			
			
			
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Issue Date</label>
					<input type="date" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Delivery Date</label>
					<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : '' ?>">
				</div>
			</div>
			-->
			<input type="hidden" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : '' ?>">
			<input type="hidden" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : '' ?>">
			<input type="hidden" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv'] : '' ?>">
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Provided By</label>
					<Select class="form-control" name="provided_by" id="provided_by">
					    <option value="<?php echo $meta['provided_by'] ?>"><?php echo $meta['provided_by'] ?></option>
					<?php
					    $d=date('dmY'); 
					    $cus="SELECT cus_company_code, cus_company_name from customer order by id DESC";
					    $cus_res=mysqli_query($conn,$cus);
					    while($cus_row=mysqli_fetch_array($cus_res)){
					        $cusi=$cus_row['cus_company_code'];
					?>
					<option value="<?php echo $cus_row['cus_company_code'] ?>"><?php echo $cus_row['cus_company_code'] ?> : <?php echo $cus_row['cus_company_name'] ?></option>
					<?php } ?>
					</Select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Provider Mobile</label>
					<select class="form-control" name="provided_by_mobile" id="provided_by_mobile" required></select>
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Equipment</label>
					<select class="form-control" name="eq_standard" id="eq_standard" required></select>
					<!--
					<Select class="form-control" name="eq_standard" id="eq_standard">
					    <option value="<?php echo $meta['eq_standard'] ?>"><?php echo $meta['eq_standard'] ?></option>
					<?php
					    $Standard="SELECT id, eq_name,eq_itentification_no from equipment where eq_type='Standard' order by id DESC"; 
					    $Standard_res=mysqli_query($conn,$Standard);
					    while($Standard_row=mysqli_fetch_array($Standard_res)){
					    $stdn=$Standard_row['eq_name']    
					?>
					<option value="<?php echo $Standard_row['id'] ?>"><?php echo $Standard_row['eq_itentification_no'] ?> : <?php echo $Standard_row['eq_name'] ?></option>
					<?php } ?>
					</Select>
					-->
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Calibrated By</label>
					<Select class="form-control" name="assign_to" id="assign_to">
					    <option value="<?php echo $meta['assign_to'] ?>"><?php echo $meta['assign_to'] ?></option>
					<?php
					    $d=date('dmY'); 
					    $emp="SELECT id, name from users where Company_Code='$com'";
					    $emp_res=mysqli_query($conn,$emp);
					    while($emp_row=mysqli_fetch_array($emp_res)){
					?>
					<option value="<?php echo $emp_row['id'] ?>"><?php echo $emp_row['id'] ?> : <?php echo $emp_row['name'] ?></option>
					<?php } ?>
					</Select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">UUC Equipment</label>
					<Select class="form-control" name="eq_uuc" id="eq_uuc">
					    <option value="<?php echo $meta['eq_uuc'] ?>"><?php echo $meta['eq_uuc'] ?></option>
					<?php
					    $uuc="SELECT id, eq_name,eq_itentification_no from equipment where eq_type='UUC' AND customer_id='".$meta['customer_id']."' order by id DESC";
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)){
					        $uucn=$uuc_row['eq_name'];
					?>
					<option value="<?php echo $uuc_row['id'] ?>"><?php echo $uuc_row['eq_itentification_no'] ?> : <?php echo $uuc_row['eq_name'] ?></option>
					<?php } ?>
					</Select>
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i>New Equipment</a></label>
				</div>
			</div>
			<script>
                 $('#create_equipment').click(function(){
                    uni_modal('Create Equipment','create_equipment_details_modal.php?id=<?php echo $id ?>&cid=<?php echo $meta['customer_id'] ?>')
                  })
            </script>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Resolution</label>
					<select class="form-control" name="resolution" id="resolution" required></select>
				</div>
			</div>
			
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Unit</label>
					<select class="form-control" name="unit" id="unit" required></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Condition of Receipt</label>
					<input type="text" class="form-control" name="contidion_on_rept	" value="<?php echo isset($meta['contidion_on_rept	']) ? $meta['contidion_on_rept	'] : '' ?>" >
				</div>
			</div>
			
			
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-offer-chd">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_offer'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		    <div class="row">
		        <table class="table table-success table-striped">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">UUC</th>
                      <th scope="col">Standard</th>
                      <th scope="col">Assign Date</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC"; echo $q;
					    $qry = $conn->query("SELECT * from offer_chd where order_mst_id='".$meta['order_no']."' order by id DESC");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td>
                      <?php 
                        $ename="SELECT eq_name,eq_itentification_no from equipment where id ='".$row['eq_uuc']."' "; //echo $ename;
                        $ename_res=mysqli_query($conn,$ename);
                        while($ename_row=mysqli_fetch_array($ename_res)){
                            $un=$ename_row['eq_name'];
                            $uID=$ename_row['eq_itentification_no'];
                        }
                       echo ucwords($uID) ;echo' : ';  echo ucwords($un) ;
                      ?>
                      </td>
                      <td>
                            <?php 
                            $ename="SELECT eq_id,eq_name,eq_itentification_no from equipment where id ='".$row['eq_standard']."' "; //echo $ename;
                            $ename_res=mysqli_query($conn,$ename);
                            while($ename_row=mysqli_fetch_array($ename_res)){
                                $us=$ename_row['eq_name'];
                                $equipment_id=$ename_row['eq_id'];
                                $stdID=$ename_row['eq_itentification_no'];
                            }
                           echo ucwords($stdID) ;echo' : ';  echo ucwords($us) ;
                          ?>
                          
                      </td>
                      <td><?php echo ucwords($row['assign_date']) ?></td>
                      <td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <!--
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_3&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Reading</a>
		                      <div class="dropdown-divider"></div>
		                      -->
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading&uuc=<?php echo $un ?>&std=<?php echo $stdn ?>&cname=<?php echo $_GET['c'] ?>&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Reading</a>
		                      <div class="dropdown-divider"></div>
		                      <!--
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Report</a>
		                      <div class="dropdown-divider"></div>
		                      -->
		                      <a class="dropdown-item delete_woc_d" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td>
                    </tr>
                    <?php endwhile ?>
                   </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_offer_chd').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","view_offer_chd.php?id="+$(this).attr('data-id'))
	})
	$('.delete_offer_chd').click(function(){
	_conf("Are you sure to delete this Child Info?","delete_offer_chd",[$(this).attr('data-id')])
	})
	})
	function delete_offer_chd($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_offer_chd',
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
	$('#manage-offer-chd').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_offer_chd', 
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
					},550)
				}
			}
		})
	})
</script>