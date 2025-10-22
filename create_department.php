<?php 
include('config/db.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM department where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$company=$_SESSION['company_name'];
$ccode=$_SESSION['company_session'];
$d=date("Y-m-d");
$t=date("Y-m-d h:i:s");
?>

<div class="container-fluid">
	<div id="msg"></div>	
	<form action="" id="manage-dept">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
	<div class="row">
		<div class="col-md-4">
			<div class="form-group">
				<?php $ip=$_SERVER['REMOTE_ADDR']; ?>
				<?php $t=date("F d, Y h:i:s A"); ?>
				<?php
				    $d=date('dmY'); 
				    $di="SELECT DeptId from department where delete_cd='Y'";
				    $di_res=mysqli_query($conn,$di);
				    while($di_row=mysqli_fetch_array($di_res)){
				        $deptId=$di_row['DeptId'];
				    }
				    if(empty($deptId)){
				        $deptId=1;
				    }else{
				       $deptId=$deptId+1; 
				    }
				?>
				<label for="name">Department Id</label>
				<input type="text" name="DeptId" id="DeptId" class="form-control" value="<?php echo $deptId ?>" readonly>
				<input type="hidden" name="DeptUser" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
				<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
				<input type="hidden" name="dte" id="dte" class="form-control" value="<?php echo $d; ?>" >
				<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
				<?php if(isset($meta['id'])!= ''){ ?>
				<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
				<?php } ?>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="name">Department Name</label>
				<input type="text" name="DeptName" id="DeptName" class="form-control" value="<?php echo isset($meta['DeptName']) ? $meta['DeptName']: '' ?>" required>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="name">Subsidiary Name</label>
				<input type="text" name="Subsidiary" id="Subsidiary" class="form-control" value="<?php echo isset($meta['Subsidiary']) ? $meta['Subsidiary']: '' ?>">
			</div>
		</div>
		<input type="hidden" name="Company" id="Company" class="form-control" value="<?php echo isset($company) ? $company: '' ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo isset($ccode) ? $ccode: '' ?>">
		<!--
		<div class="col-md-3">
			<div class="form-group">
				<label for="email">Company</label>
				<input type="text" name="Company" id="Company" class="form-control" value="<?php echo isset($company) ? $company: '' ?>" disabled>
				
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="email">Company code</label>
				<input type="text" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo isset($ccode) ? $ccode: '' ?>" disabled>
				<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo isset($ccode) ? $ccode: '' ?>">
			</div>
		</div>
		-->
		
				
	</div>
	</form>
<div class="col-md-12">
	<div class="card-footer border-top border-info">
		<div class="d-flex w-100 justify-content-center align-items-center">
			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="manage-dept" value="Save">
			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_depertments'">Cancel</button>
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
$('#manage-dept').submit(function(e){
		e.preventDefault();
		start_load()
		$.ajax({
			url:'ajax.php?action=save_dept',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp ==1){
					alert_toast("Data successfully saved",'success')
					setTimeout(function(){
						//location.reload()
						location.replace('welcome.php?page=list_of_depertments')
					},500)
				}else{
					$('#msg').html('<div class="alert alert-danger">Username already exist</div>')
					end_load()
				}
			}
		})
	})
</script>
