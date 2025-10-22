<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM role where id =".$_GET['id'] );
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
		<form action="" id="manage-role">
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
					<label for="" class="control-label">Role Name</label>
					<SELECT class="form-control" name="role_name" required>
					    <option value="<?php echo $meta['role_name'];?>"><?php echo $meta['role_name'];?></option>
					    <?php
					         $role = "SELECT * FROM designation ORDER BY id ASC";
                             $res=mysqli_query($conn,$role);
                             while($reta=mysqli_fetch_array($res)){
					    ?>
					    <option value="<?php echo $reta['designation']; ?>"><?php echo $reta['designation']; ?></option>
					    <?php } ?>
					</SELECT>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Role ID</label>
					<SELECT class="form-control" name="role_id" required>
					    <option value="<?php echo $meta['role_id'];?>"><?php echo $meta['role_id'];?></option>
					    <?php
					         $role = "SELECT * FROM designation ORDER BY id ASC";
                             $res=mysqli_query($conn,$role);
                             while($reta=mysqli_fetch_array($res)){
					    ?>
					    <option value="<?php echo $reta['id']; ?>"><?php echo $reta['id']; ?> : <?php echo $reta['designation']; ?></option>
					    <?php } ?>
					</SELECT>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Role Type</label>
					<SELECT class="form-control" name="role_id" required>
					    <option value="<?php echo $meta['role_id'];?>"><?php echo $meta['role_id'];?></option>
					    <?php
					         $role = "SELECT * FROM designation ORDER BY id ASC";
                             $res=mysqli_query($conn,$role);
                             while($reta=mysqli_fetch_array($res)){
					    ?>
					    <option value="<?php echo $reta['id']; ?>"><?php echo $reta['id']; ?> : <?php echo $reta['designation']; ?></option>
					    <?php } ?>
					</SELECT>
				</div>
			</div>
			 
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Description</label>
					<input type="text" class="form-control" name="description" value="<?php echo isset($meta['description']) ? $meta['description'] : '' ?>">
				</div>
			</div> 
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-role">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_roles'">Cancel</button>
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

<script>
	$('#manage-role').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_role',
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
						location.href = 'welcome.php?page=list_of_roles'
					},550)
				}
			}
		})
	})
</script>