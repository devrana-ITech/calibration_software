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
					<label for="" class="control-label">Calibration Date JOHN</label>
					<input type="date" class="form-control" name="date_calibration" value="<?php echo isset($meta['date_calibration']) ? $meta['date_calibration'] : date('Y-m-d');'' ?>">
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Due Date</label>
					<input type="date" class="form-control" name="RecommendedDateforNextCalibration" value="<?php echo isset($meta['RecommendedDateforNextCalibration']) ? $meta['RecommendedDateforNextCalibration'] : date('Y-m-d');'' ?>">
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
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label"> ADDITIONAL INFORMATION <br> <hr></label>
				</div>
			</div>
            
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Tag of A</label>
					<input type="text" class="form-control" name="a_name" value="<?php echo isset($meta['a_name']) ? $meta['a_name'] : '' ?>">
				</div>
			</div>
			
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Value of A</label>
					<input type="text" class="form-control" name="a_value" value="<?php echo isset($meta['a_value']) ? $meta['a_value'] : '' ?>">
				</div>
			</div>
			

			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Tag of B</label>
					<input type="text" class="form-control" name="b_name" value="<?php echo isset($meta['b_name']) ? $meta['b_name'] : '' ?>">
				</div>
			</div>
			
			

			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Value of B</label>
					<input type="text" class="form-control" name="b_value" value="<?php echo isset($meta['b_value']) ? $meta['b_value'] : '' ?>">
				</div>
			</div>


			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Tag of C</label>
					<input type="text" class="form-control" name="c_name" value="<?php echo isset($meta['c_name']) ? $meta['c_name'] : '' ?>">
				</div>
			</div>
			
			

			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Value of C</label>
					<input type="text" class="form-control" name="c_value" value="<?php echo isset($meta['c_value']) ? $meta['c_value'] : '' ?>">
				</div>
			</div>


			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Tag of D</label>
					<input type="text" class="form-control" name="d_name" value="<?php echo isset($meta['d_name']) ? $meta['d_name'] : '' ?>">
				</div>
			</div>
			
			

			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Value of D</label>
					<input type="text" class="form-control" name="d_value" value="<?php echo isset($meta['d_value']) ? $meta['d_value'] : '' ?>">
				</div>
			</div>


			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Tag of E</label>
					<input type="text" class="form-control" name="e_name" value="<?php echo isset($meta['e_name']) ? $meta['e_name'] : '' ?>">
				</div>
			</div>
			
			

			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Value of E</label>
					<input type="text" class="form-control" name="e_value" value="<?php echo isset($meta['e_value']) ? $meta['e_value'] : '' ?>">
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
			url:'save_cal_master_modal_new.php',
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
