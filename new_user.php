<?php
	if($_GET['page'] == 'new_user') {
		$id = '';
	}
?>
<?php
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_user">
				<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : '' ?>">
				<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
        		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
        		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
        	    <!--<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
        		<?php if(isset($meta['id'])!= ''){ ?>
        		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
				<div class="row">
					<div class="col-md-6 border-right">
						<div class="form-group">
							<label for="" class="control-label">Name</label>							
							<input type="text" name="name" class="form-control form-control-sm" required value="<?php echo isset($meta['name']) ? $meta['name'] : '' ?>">
						</div>
						
						<div class="form-group">
							<label class="control-label">Designation</label>
							<SELECT class="form-control form-control-sm" name="designation">
							   <option value="<?php echo $meta['designation'];?>"><?php echo $meta['designation'];?></option>
							<?php
    					        $des="SELECT designation,id from designation where Company_Code='".$_SESSION['company_session']."' order by id ASC";
    					        $des_res=mysqli_query($conn,$des);
    					        while($des_row=mysqli_fetch_array($des_res)){
    					    ?>
    					    <option value="<?php echo $des_row['designation'] ?>"><?php echo $des_row['id'] ?> : <?php echo $des_row['designation'] ?></option>
    					    <?php } ?>
    					    </SELECT>   
							<small id="#msg"></small>
						</div>
						<?php if($_SESSION['role_id'] == 1): ?>
						<div class="form-group">
							<label for="" class="control-label">User Role</label>
							<SELECT class="form-control form-control-sm" name="role_id">
							<?php
    					        $role1="SELECT role_name from role where Company_Code='".$_SESSION['company_session']."' and role_id='".$meta['role_id']."' order by id ASC";
    					        $role_res1=mysqli_query($conn,$role1);
    					        while($role_row1=mysqli_fetch_array($role_res1)){
    					    ?>
							    <option value="<?php echo $meta['role_id'];?>"><?php echo $meta['role_id'];?> : <?php echo $role_row1['role_name'] ?></option>
							<?php } ?>
							<?php
    					        $role="SELECT * from role where Company_Code='".$_SESSION['company_session']."' order by id ASC";
    					        $role_res=mysqli_query($conn,$role);
    					        while($role_row=mysqli_fetch_array($role_res)){
    					    ?>
    					    <option value="<?php echo $role_row['role_id'] ?>"><?php echo $role_row['role_id'] ?> : <?php echo $role_row['role_name'] ?></option>
    					    <?php } ?>
    					    </SELECT> 
						</div>
						<?php else: ?>
							<input type="hidden" name="role_id" value="3">
						<?php endif; ?>
						<div class="form-group">
							<label for="" class="control-label">Address</label>
							<input type="text" name="address" class="form-control form-control-sm" required value="<?php echo isset($meta['address']) ? $meta['address'] : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Avatar</label>
							<div class="custom-file">
		                      <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
		                      <label class="custom-file-label" for="customFile">Choose file</label>
		                    </div>
						</div>
						<div class="form-group d-flex justify-content-center align-items-center">
							<img src="<?php echo isset($avatar) ? 'uploads/'.$avatar :'' ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail ">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Signature</label>
							<div class="custom-file">
		                      <input type="file" class="custom-file-input" id="customFile" name="signature" onchange="displayImg1(this,$(this))">
		                      <label class="custom-file-label" for="customFile">Choose file</label>
		                    </div>
						</div>
						<div class="form-group d-flex justify-content-center align-items-center">
							<img src="<?php echo isset($avatar) ? 'uploads/'.$signature :'' ?>" alt="Signature" id="cimg1" class="img-fluid img-thumbnail ">
						</div>
					</div>
					<div class="col-md-6">					
							
						<input type="hidden" class="form-control form-control-sm" name="Company_Code" required value="<?php echo $_SESSION['company_session'] ?>">
						<div class="form-group">
							<label class="control-label">Mobile</label>
							<input type="text" class="form-control form-control-sm" name="mobile" required value="<?php echo isset($meta['mobile']) ? $meta['mobile'] : '' ?>">
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Date of Birth</label>
							<input type="date" class="form-control form-control-sm" name="dob" required value="<?php echo isset($meta['dob']) ? $meta['dob'] : '1995-09-02' ?>">
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Department</label>
							<SELECT class="form-control form-control-sm" name="department">
							<?php
    					        $dep1="SELECT DeptName,Subsidiary from department where Company_Code='".$_SESSION['company_session']."' AND id='".$meta['department']."'";
    					        $dep_res1=mysqli_query($conn,$dep1);
    					        while($dep_row1=mysqli_fetch_array($dep_res1)){
    					    ?>
							    <option value="<?php echo $meta['department'] ?>"><?php echo $meta['department'] ?> : <?php echo $dep_row1['DeptName'] ?> : <?php echo $dep_row1['Subsidiary']; ?></option>
							<?php } ?>
							<?php
    					        $dep="SELECT DeptName,id from department where Company_Code='".$_SESSION['company_session']."' order by id DESC";
    					        $dep_res=mysqli_query($conn,$dep);
    					    
    					        while($dep_row=mysqli_fetch_array($dep_res)){
    					    ?>
    					    <option value="<?php echo $dep_row['id'] ?>"><?php echo $dep_row['id'] ?> : <?php echo $dep_row['DeptName'] ?></option>
    					    <?php } ?>
    					    </SELECT>   
							<small id="#msg"></small>
						</div>
						
						<div class="form-group">
							<label class="control-label">Email</label>
							<input type="email" class="form-control form-control-sm" name="email" required value="<?php echo isset($meta['email']) ? $meta['email'] : '' ?>">
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Password</label>
							<input type="password" class="form-control form-control-sm" name="password" <?php echo !isset($_GET['id']) ? "required":'' ?>>
							<small><i><?php echo isset($_GET['id']) ? "Leave this blank if you dont want to change you password":'' ?></i></small>
						</div>
						<div class="form-group">
							<label class="label control-label">Confirm Password</label>
							<input type="password" class="form-control form-control-sm" name="cpass" <?php echo !isset($_GET['id']) ? 'required' : '' ?>>
							<small id="pass_match" data-status=''></small>
						</div>
					</div>
				</div>
				<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2">Save</button>
					<button class="btn btn-secondary" type="button" onclick="location.href = 'welcome.php?page=user_list'">Cancel</button>
				</div>
			</form>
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
<style>
	img#cimg1{
		height: 5vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 2%;
	}
</style>
<script>
	$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val()
		var cpass = $('[name="cpass"]').val()
		if(cpass == '' ||pass == ''){
			$('#pass_match').attr('data-status','')
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
			}
		}
	})
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	function displayImg1(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg1').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	$('#manage_user').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		if($('[name="password"]').val() != '' && $('[name="cpass"]').val() != ''){
			if($('#pass_match').attr('data-status') != 1){
				if($("[name='password']").val() !=''){
					$('[name="password"],[name="cpass"]').addClass("border-danger")
					end_load()
					return false;
				}
			}
		}
		$.ajax({
			url:'ajax.php?action=save_user',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('welcome.php?page=list_of_users')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
					$('[name="email"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>