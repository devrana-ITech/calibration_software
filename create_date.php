<?php 
include('./config/db.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM dte where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>

<div class="container-fluid">
	<div id="msg"></div>	
	<form action="" id="manage-date">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
	
				<?php 
				    $ip=$_SERVER['REMOTE_ADDR']; 
				    $t=date("Y-m-d h:i:s");
				    //$ccode=Session::get('Company_Code');
				    $user=$_SESSION['login_id'];
				?>
				
				<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $user ?>" >
				<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
				<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
				<?php if(isset($meta['id'])!= ''){ ?>
				<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
				<?php } ?>
		<div class="col-md-12">
			<div class="form-group">
				<label for="name">Date</label>
				<input type="text" name="dte" id="dte" class="form-control" value="<?php echo isset($meta['dte']) ? $meta['dte']: '' ?>" required>
			</div>
		</div>
		
	</div>
	</form>
<div class="col-md-12">
	<div class="card-footer border-top border-info">
		<div class="d-flex w-100 justify-content-center align-items-center">
			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="manage-date" value="Save">
			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_date'">Cancel</button>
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
$('#manage-date').submit(function(e){
		e.preventDefault();
		start_load()
		$.ajax({
			url:'ajax.php?action=save_date',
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
						location.replace('welcome.php?page=list_of_date')
					},500)
				}
			}
		})
	})
</script>
