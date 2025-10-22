<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM raw_data where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<div class="col-12">
    <div class="card">
        <div class="card-body">
              Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
        </div>
    </div>
    
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-raw-data">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="entry_by" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >
		<
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Raw Data ID</label>
					<input type="text" class="form-control" name="raw_data_id" value="<?php echo isset($meta['raw_data_id']) ? $meta['raw_data_id'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order No</label>
					<input type="text" class="form-control" name="order_no" value="<?php echo isset($meta['order_no']) ? $meta['order_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order Child ID</label>
					<input type="text" class="form-control" name="order_child_no" value="<?php echo isset($meta['order_child_no']) ? $meta['order_child_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service ID</label>
					<input type="text" class="form-control" name="service_id" value="<?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?>">
				</div>
			</div>
			
			
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Value</label>
					<input type="text" class="form-control" name="std_e_id" value="<?php echo isset($meta['std_e_id']) ? $meta['std_e_id'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">UUC Value</label>
					<input type="text" class="form-control" name="uuc_e_id" value="<?php echo isset($meta['uuc_e_id']) ? $meta['uuc_e_id'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Company Code</label>
					<input type="text" class="form-control" name="Company_Code" value="<?php echo isset($meta['Company_Code']) ? $meta['Company_Code'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Work Instruction Number</label>
					<input type="text" class="form-control" name="work_instruction_no" value="<?php echo isset($meta['work_instruction_no']) ? $meta['work_instruction_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Parameter</label>
					<input type="text" class="form-control" name="parameter_name" value="<?php echo isset($meta['parameter_name']) ? $meta['parameter_name'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Checked By</label>
					<input type="text" class="form-control" name="checked_by" value="<?php echo isset($meta['checked_by']) ? $meta['checked_by'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Reading Frequence</label>
					<input type="text" class="form-control" name="reading_frequence_no" value="<?php echo isset($meta['reading_frequence_no']) ? $meta['reading_frequence_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Value</label>
					<input type="text" class="form-control" name="value" value="<?php echo isset($meta['value']) ? $meta['value'] : '' ?>">
				</div>
			</div>
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_account_head'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<script>
    $(document).ready(function() {
    $('#cc').on('change', function() {
    var cc = this.value;
    $.ajax({
    url: "fetch_subcat_by_cat.php",
    type: "POST",
    data: {
    cc: cc
    },
    cache: false,
    success: function(result){
    $("#branch").html(result);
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
<!--
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
-->
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<script>
	$('#manage-raw-data').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_raw_data',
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
						location.href = 'welcome.php?page=list_of_raw_data'
					},750)
				}
			}
		})
	})
</script>