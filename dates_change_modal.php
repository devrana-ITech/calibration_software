<?php include('config/db.php') ?>
<?php
session_start();
//$q="SELECT * FROM work_order_chd where id =".$_GET['woc_id']; echo $q;
//$qq="Set/Update Date information for ".$_GET['woc_id']; echo $qq;
if(isset($_GET['woc_id'])){
    $user = $conn->query("SELECT * FROM `work_order_chd` where id =".$_GET['woc_id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="update-dates">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id']; ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Receiving Date</label>
					
			    	<input type="date" class="form-control" name="received_date" value="<?php echo isset($meta['received_date']) ? $meta['received_date']  : date('Y-m-d');  '' ?>"required>
			
			
				</div>
			</div>		

			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Calibration Date</label>
					
			    	<input type="date" class="form-control" name="calibration_date" value="<?php echo isset($meta['calibration_date']) ? $meta['calibration_date']  : date('Y-m-d');  '' ?>"required>
			
			
				</div>
			</div>
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Issue Date</label>
					<input type="date" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : date('Y-m-d'); '' ?>" required >
				</div>
			</div>
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Validity Days</label>
					
			    	<input type="number" class="form-control" name="validity_days" value="<?php echo isset($meta['validity_days']) ? $meta['validity_days']  : date('Y-m-d');  '' ?>"required>
			
			
				</div>
			</div>
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Due Date</label>
					<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : date('Y-m-d'); '' ?>" required readonly>
				</div>
			</div>

			
        </div>
        </form>
    	</div>
	</div>
</div>




<script>
	// Function to calculate due date
	function calculateDueDate() {
		const issueDate = $('input[name="issue_date"]').val();
		const validityDays = $('input[name="validity_days"]').val();
		const dueDateField = $('input[name="due_date"]');
		
		if (issueDate && validityDays) {
			const issueDateObj = new Date(issueDate);
			const dueDate = new Date(issueDateObj);
			dueDate.setDate(issueDateObj.getDate() + parseInt(validityDays));
			
			// Format to YYYY-MM-DD for date input
			const year = dueDate.getFullYear();
			const month = String(dueDate.getMonth() + 1).padStart(2, '0');
			const day = String(dueDate.getDate()).padStart(2, '0');
			
			dueDateField.val(`${year}-${month}-${day}`);
		}
	}
	
	$(document).ready(function(){
		// Add event listeners to trigger calculation
		$('input[name="issue_date"]').on('change', calculateDueDate);
		$('input[name="validity_days"]').on('input change', calculateDueDate);
		
		// Also calculate on page load if both fields have values
		if($('input[name="issue_date"]').val() && $('input[name="validity_days"]').val()) {
			calculateDueDate();
		}
	});

	$('#update-dates').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'dates_change_update.php',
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
						//location.href = 'welcome.php?page=create_equipment_details_commercial&id=<?php echo $meta['customer_id']?>'
					},150)
				}
			}
		})
	})
</script>
