<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_order_chd where id =".$_GET['id'] );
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
<!--
<div class="col-12">
    <div class="card">
        <div class="card-body">
              Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
        </div>
    </div>
    
</div>
-->
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-woc">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	<!--	<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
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
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order MasterID</label>
					<select class="form-control" name="order_mst_id" id="orderMst" required></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order No</label>
					<?php
					    $d=date('dmY'); 
					    $order="SELECT order_no from work_order where delete_cd='Y'";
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
			<!--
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
			-->
			
			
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
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Provided By</label>
					<input type="text" class="form-control" name="provided_by" value="<?php echo isset($meta['provided_by']) ? $meta['provided_by'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Provider Mobile</label>
					<input type="text" class="form-control" name="provided_by_mobile" value="<?php echo isset($meta['provided_by_mobile']) ? $meta['provided_by_mobile'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">UUC Equipment</label>
					<input type="text" class="form-control" name="eq_uuc" value="<?php echo isset($meta['eq_uuc']) ? $meta['eq_uuc'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Equipment</label>
					<input type="text" class="form-control" name="eq_standard" value="<?php echo isset($meta['eq_standard']) ? $meta['eq_standard'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Calibrated By</label>
					<Select class="form-control" name="calibrated_by" id="calibrated_by">
					    <option value="<?php echo $meta['calibrated_by'] ?>"><?php echo $meta['calibrated_by'] ?></option>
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
					<label for="" class="control-label">Reviewed By</label>
					<Select class="form-control" name="reviewed_by" id="reviewed_by">
					    <option value="<?php echo $meta['reviewed_by'] ?>"><?php echo $meta['reviewed_by'] ?></option>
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
					<label for="" class="control-label">Approved By</label>
					<Select class="form-control" name="approved_by" id="approved_by">
					    <option value="<?php echo $meta['approved_by'] ?>"><?php echo $meta['approved_by'] ?></option>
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
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-woc">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_work_order'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<script>
    $(document).ready(function() {
    $('#customer_id').on('change', function() {
    var customer_id = this.value;
    $.ajax({
    url: "fetch_OrderMstId_by_com_id.php",
    type: "POST",
    data: {
    customer_id: customer_id
    },
    cache: false,
    success: function(result){
    $("#orderMst").html(result);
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
	$('#manage-woc').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_woc',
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
						location.href = 'welcome.php?page=list_of_work_order_chd'
					},750)
				}
			}
		})
	})
</script>