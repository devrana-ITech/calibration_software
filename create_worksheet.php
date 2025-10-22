<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_sheet where id =".$_GET['id'] );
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
		<form action="" id="manage-ws">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
		    
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Worksheet No</label>
					<input type="text" class="form-control" name="ws_no" value="<?php echo isset($meta['ws_no']) ? $meta['ws_no'] : '' ?>">
				</div>
			</div>
						<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Name</label>
					<input type="text" class="form-control" name="ws_name" value="<?php echo isset($meta['ws_name']) ? $meta['ws_name'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service Name</label>
					<Select type="text" class="form-control" name="service_id">
					    <?php if(isset($_GET['id'])){ ?>
					    <option value="<?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?>"><?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?></option>
					    <?php 
					    }
					        $s="SELECT service_name,id from service order by id DESC";
					        $s_res=mysqli_query($conn,$s);
					        while($s_row=mysqli_fetch_array($s_res)){
					    ?>
					    <option value="<?php echo $s_row['id']?>"> <?php echo $s_row['id'] ?> : <?php echo $s_row['service_name'] ?></option>
					    <?php } ?>
					 </select>
				</div>
			</div>

			<div class="col-md-3">
    			<div class="form-group">
    				<label for="" class="control-label">Attachment(pdf)</label>
    				<div class="custom-file">
                      <input type="file" class="custom-file-input" id="customFile" name="path" onchange="displayImg(this,$(this))">
                      <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
    			</div>
			</div>
			<div class="col-md-3">
    			<div class="form-group d-flex justify-content-center align-items-center">
    			    <?php
    			        $path=$meta['path'];
    			    ?>
    				<img src="<?php echo isset($path) ? 'uploads/'.$path :'' ?>" alt="Attachment" id="cimg" class="img-fluid img-thumbnail ">
    			</div>
			</div>
			
		
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-ws">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_worksheets'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>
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
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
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
	$('#manage-ws').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_ws',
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
						location.href = 'welcome.php?page=list_of_worksheets'
					},750)
				}
			}
		})
	})
</script>