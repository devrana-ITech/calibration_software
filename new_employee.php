<?php 
include('config/db_connect.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM users where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>

<div class="container-fluid">
	<div id="msg"></div>
	
	<form action="" id="manage_employee_save">
	<?php if (isset($_GET['emp_edit'])==1){ ?>
		<input type="text" name="id" value="<?php echo isset($id) ? $id : '' ?>">	
	<?php } ?>
	<!--
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Employee Code</label>
				<input type="text" name="Emp_Code" class="form-control" required>
			</div>
		</div>
	-->
	<div class="row">
		<div class="col-md-3">
			<div class="form-group">
				<label for="email">Employee Name</label>
				<input type="text" name="Emp_Name" class="form-control" value="<?php echo isset($meta['Emp_Name']) ? $meta['Emp_Name']: '' ?>" required>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Role Id</label>
				<select name="Role_Id" class="form-control" required>
					<option selected value="">Select any</option>
				<?php
					$sql="select distinct type from users order by type ASC";
					$result=mysqli_query($conn,$sql);
					while($rows=mysqli_fetch_array($result)){
						$type=$rows[0];
					echo'<option value="'.$type.'">'.$type.'</option>';
					}
				?>
				</select>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Company Code</label>
				<select name="Company_Code" class="form-control">
					<option selected value="">Select any</option>
				<?php
					$sql="select distinct Company_Code, Company_Name from company_msts order by id DESC";
					$result=mysqli_query($conn,$sql);
					while($rows=mysqli_fetch_array($result)){
						$com_code=$rows[0];
						$com_name=$rows[1];
					echo'<option value="'.$com_code.'">'.$com_name.' - '.$com_code.'</option>';
					}
				?>
				</select>				
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Department</label>
				<select name="dept" class="form-control">
					<option selected value="">Select any</option>
				<?php
					$sql="select distinct DeptName from department order by id DESC";
					$result=mysqli_query($conn,$sql);
					while($rows=mysqli_fetch_array($result)){
						$dept=$rows[0];
					echo'<option value="'.$dept.'">'.$dept.'</option>';
					}
				?>
				</select>				
			</div>
		</div>
		
		
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Email/User Name</label>
				<input type="text" name="Emp_Email" class="form-control" value="<?php echo isset($meta['Emp_Email']) ? $meta['Emp_Email']: '' ?>" required  autocomplete="off">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
			<label for="password">Password</label>			
			<input type="password" class="form-control form-control-sm" name="Emp_password" <?php echo !isset($id) ? "required":'' ?>>
			<small><i><?php echo isset($id) ? "Leave this blank if you dont want to change you password":'' ?></i></small>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Employee Address</label>				
				<input type="name" class="form-control form-control-sm" name="Emp_Address" required value="<?php echo isset($Emp_Address) ? $Emp_Address : '' ?>">
				<small id="#msg"></small>
			</div>
		</div>
		
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Employee District</label>
				<input type="text" name="Emp_District" class="form-control" value="<?php echo isset($meta['Emp_District']) ? $meta['Emp_District']: '' ?>" >
			</div>
		</div>
		
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Employee Thana</label>
				<input type="text" name="Emp_Thana" class="form-control" value="<?php echo isset($meta['Emp_Thana']) ? $meta['Emp_Thana']: '' ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Employee City</label>
				<input type="text" name="Emp_City" class="form-control" value="<?php echo isset($meta['Emp_City']) ? $meta['Emp_City']: '' ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Employee Country</label>
				<input type="text" name="Emp_Country" id="Emp_Country" class="form-control" value="<?php echo isset($meta['Emp_Country']) ? $meta['Emp_Country']: '' ?>" required>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Date of Birth</label>
				<input type="date" class="form-control form-control-sm" autocomplete="off" name="date_of_birth" value="<?php echo isset($date_of_birth) ? date("Y-m-d",strtotime($date_of_birth)) : '' ?>">
			</div>
		</div>
		
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Designation</label>
				<input type="text" name="designation" class="form-control" value="<?php echo isset($meta['designation']) ? $meta['designation']: '' ?>" required>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<div class="card-footer border-top border-info">
			<div class="d-flex w-100 justify-content-center align-items-center">
				<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="manage_employee_save" value="Save">
				<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=employee_list'">Cancel</button>
			</div>
		</div>
	</div>
	</form>	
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
	
	$('#manage_employee_save').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		
		$.ajax({
			url:'manage_employee_save.php',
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
						location.replace('welcome.php?page=employee_list')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email Or Employee ID already exist.</div>");
					$('[name="Emp_Email"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>
