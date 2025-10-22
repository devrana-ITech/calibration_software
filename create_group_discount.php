<?php include('config/db.php') ?>
<?php
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="group_dis1">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="100" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<?php
		$sql= "select group_discount from offer_msts where id = '".$_GET['id']."'";
		$result=mysqli_query($conn,$sql);
		while($row=mysqli_fetch_array($result)){
		    $group_discount= $row['group_discount'];
		    }
		?>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Group Discount</label>
					<input type="text" class="form-control" name="group_discount" value= "<?php echo $group_discount ?>" required>
					<input type="hidden" name="id" value="<?php echo $_GET['id']?>">
				</div>
			</div>
        </div>
        </form>
    	</div>
    
	</div>
</div>

<script>
$(document).ready(function(){
	$('#list').dataTable()
	$('.view_date').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Date Details","view_date.php?id="+$(this).attr('data-id'))
	})
	$('.delete_equipment').click(function(){
	_conf("Are you sure to delete this equipment?","delete_equipment",[$(this).attr('data-id')])
	})
	})
	
	$('#group_dis1').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_group_discount.php',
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
					})
				}
			}
		})
	})
</script>