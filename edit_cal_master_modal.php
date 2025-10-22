<?php include('config/db.php') ?>
<?php
//$q="SELECT * FROM std_cal_msts where id =".$_GET['id']; echo $q;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM std_cal_msts where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}

$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$Company_Name=$meta['Company_Name'];
?>



<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-cal-master-modal">
		
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
	    <input type="hidden" name="id" class="form-control" value="<?php echo $_GET['id']; ?>" >
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Calibration Date</label>
					<input type="date" class="form-control" name="date_calibration" value="<?php echo isset($meta['date_calibration']) ? $meta['date_calibration'] : date('Y-m-d');'' ?>">
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Due Date</label>
					<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : date('Y-m-d');'' ?>">
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Calibration No</label>
					<input type="text" class="form-control" name="certificate_no" value="<?php echo isset($meta['certificate_no']) ? $meta['certificate_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Traceability</label>
					<input type="text" class="form-control" name="standard_traceability" value="<?php echo isset($meta['standard_traceability']) ? $meta['standard_traceability'] : '' ?>">
				</div>
			</div>
        </div>
        </form>
    	</div>
	</div>
</div>

<script>
	$('#manage-cal-master-modal').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_cal_master_modal.php',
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
						//location.href = 'welcome.php?page=create_work_order'
						location.reload()
					})
				}
			}
		})
	})
</script>
