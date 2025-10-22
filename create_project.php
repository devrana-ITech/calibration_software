<?php include('config/db.php') ?>
<?php 
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM tucon_project where id =".$_GET['id'] );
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
		<form action="" id="manage-project">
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
    				<label for="name">Project ID</label>
    				<?php
                        $pro = "SELECT * FROM tucon_project order by id DESC LIMIT 1" ;
                        //echo $pro;
                        $res_pro=mysqli_query($conn,$pro);
                            while($row_pro=mysqli_fetch_array($res_pro)){
                                $project_id=$row_pro['project_id'];
                        }
                        //echo $project_id;
                        if(!$project_id){
                            $project_id=1;
                        }else{
                             $project_id1=$project_id+1;
                        }
                    ?>
                    <?php
                    $id=$meta['id'];
                        if(empty($id)){
                    ?>
    				<input type="text" class="form-control" name="project_id" value="<?php echo $project_id1 ?>" readonly>
    				<?php }else{ ?>
    				<input type="text" class="form-control" name="project_id" value="<?php echo $project_id ?>" readonly>
    				<?php } ?>
			    </div>
		    </div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Project Name</label>
					<input type="text" class="form-control" name="project_name" value="<?php echo isset($meta['project_name']) ? $meta['project_name'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Project Location</label>
					<input type="text" class="form-control" name="project_location" value="<?php echo isset($meta['project_location']) ? $meta['project_location'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Project Address</label>
					<input type="text" class="form-control" name="project_address" value="<?php echo isset($meta['project_address']) ? $meta['project_address'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Project Latitude</label>
					<input type="text" class="form-control" name="project_lat" value="<?php echo isset($meta['project_lat']) ? $meta['project_lat'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Project Longlitude</label>
					<input type="text" class="form-control" name="project_long" value="<?php echo isset($meta['project_long']) ? $meta['project_long'] : '' ?>">
				</div>
			</div>
			<div class="col-md-2">
		        <div class="form-group">
				<label for="name">Project Type</label>
				<select name="project_type" class="form-control" required>
				    <?php if(isset($_GET['id'])){ ?>
        		    <option value="<?php echo $meta['type'] ; ?>"><?php echo $meta['type'] ; ?></option>
        		    <?php } ?>
                    <option value="0">Type</option>
				</select>
			    </div>
            </div>
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Initial Date</label>
					<input type="date" class="form-control" name="project_initial_date" value="<?php echo isset($meta['project_initial_date']) ? $meta['project_initial_date'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Opening Date</label>
					<input type="date" class="form-control" name="opening_date" value="<?php echo isset($meta['opening_date']) ? $meta['opening_date'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Irrection Date</label>
					<input type="date" class="form-control" name="date_of_errection" value="<?php echo isset($meta['date_of_errection']) ? $meta['date_of_errection'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Completion Date</label>
					<input type="date" class="form-control" name="date_completion" value="<?php echo isset($meta['date_completion']) ? $meta['date_completion'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Esteemated Value</label>
					<input type="text" class="form-control" name="estimatted_project_value" value="<?php echo isset($meta['estimatted_project_value']) ? $meta['estimatted_project_value'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Actual Value</label>
					<input type="text" class="form-control" name="actual_value" value="<?php echo isset($meta['actual_value']) ? $meta['actual_value'] : '' ?>">
				</div>
			</div>
			<div class="col-md-4">
				
				<style>
				img#cimg, .circularImage{
					height: 10vh;
					width: 10vh;
					object-fit: cover;
					border-radius: 5% 5%;
				}
				</style>
				
				<div class="form-group">
					<label for="" class="control-label">Image</label>
					<div class="custom-file">
                      <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))" multiple>
                      <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
				</div>
			</div>			
    		<div class="col-md-4">
    		    <label for="">Image</label>
    		    <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center" style="height:70px; border:0px solid #dddddd">
    		        <img src="<?php echo isset($meta['img']) ? 'https://tgn24.com/demo_tucon/uploads/'.$meta['img'] :'' ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
				</div>
    		</div>
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-project">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_news'">Cancel</button>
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
	$('#manage-project').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_project',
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
						location.href = 'welcome.php?page=list_of_projects'
					},750)
				}
			}
		})
	})
</script>