<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_order where id =".$_GET['id'] );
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
<form id="manage-woc">
<input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
            <div class="row">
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
			
			
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Equipment</label>
					<select class="form-control" name="eq_standard" id="eq_standard" required></select>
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
				</div>
			</div>
		
			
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
            <div class="col-md-12">
    			<div class="form-group">
    				<button class="form-control btn btn-flat  bg-gradient-primary" form="manage-woc">UPDATE INFORMATION</button>
    			</div>
    		</div>
    	</div>
	</div>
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
        })
         
    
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
					    location.reload()
					})
				}
			}
		})
	})
</script>
</div>