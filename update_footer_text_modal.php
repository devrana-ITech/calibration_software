<?php include('config/db.php') ?>
<?php
session_start();
if(isset($_GET['id'])){
    //$q="SELECT * FROM offer_msts where id =".$_GET['id']; echo $q;
    $user = $conn->query("SELECT * FROM offer_msts where id =".$_GET['id'] );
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
		<form action="" id="update_footer_text">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="100" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<?php
		$sql= "select offer_headline from offer_msts where id = '".$_GET['id']."'";
		$result=mysqli_query($conn,$sql);
		while($row=mysqli_fetch_array($result)){
		    $ohl= $row['offer_headline'];
		    }
		?>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Offer Letter Footer</label>
					<textarea name="offer_footer" id=""  cols="10" rows="10" class="summernote form-control" style="height:50px">
						<?php echo isset($meta['offer_footer']) ? $meta['offer_footer'] : '' ?>
					</textarea>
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
	
	$('#update_footer_text').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_update_footer_text_modal.php', 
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