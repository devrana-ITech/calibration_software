<?php 
include('config/db_connect.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM equipment where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
			<div class="callout callout-info">
				<div class="col-md-12">
					<div class="row">
						<div class="col-sm-6">
							<dl>
								<dt><b class="border-bottom border-primary">Company Name</b></dt>
								<dd>
								<?php 
								    $cn = $conn->query("SELECT * FROM company_msts where Company_Code =".$_GET['cid']);
                                    foreach($cn->fetch_array() as $c =>$d){
                                    	$ceta[$c] = $d;
                                    }
								    echo ucwords($ceta['Company_Name']) 
								?></dd>
								<dt><b class="border-bottom border-primary">Equipment Name</b></dt>
								<dd><?php echo $meta['eq_name']; ?></dd>
								<dt><b class="border-bottom border-primary">Model</b></dt>
								<dd><?php echo $meta['eq_model']; ?></dd>
							</dl>
						</div>
						<div class="col-md-6">
							<dl>
								<dt><b class="border-bottom border-primary">Type</b></dt>
								<dd><?php echo $meta['eq_type']; ?></dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">Environment</b></dt>
								<dd><?php echo $meta['environment']; ?></dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">Manufacturer</b></dt>
								<dd><?php echo $meta['eq_manufacturer']; ?></dd>
							</dl>							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
</div>
<style>
	.users-list>li img {
	    border-radius: 50%;
	    height: 67px;
	    width: 67px;
	    object-fit: cover;
	}
	.users-list>li {
		width: 33.33% !important
	}
	.truncate {
		-webkit-line-clamp:1 !important;
	}
</style>
<script>
	$('#new_task').click(function(){
		uni_modal("New Task For <?php echo ucwords($name) ?>","manage_task.php?pid=<?php echo $id ?>","mid-large")
	})
	$('.edit_task').click(function(){
		uni_modal("Edit Task: "+$(this).attr('data-task'),"manage_task.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),"mid-large")
	})
	$('.view_task').click(function(){
		uni_modal("Task Details","view_task.php?id="+$(this).attr('data-id'),"mid-large")
	})
	$('#new_productivity').click(function(){
		uni_modal("<i class='fa fa-plus'></i> New Progress","manage_progress.php?pid=<?php echo $id ?>",'large')
	})
	$('.manage_progress').click(function(){
		uni_modal("<i class='fa fa-edit'></i> Edit Progress","manage_progress.php?pid=<?php echo $id ?>&id="+$(this).attr('data-id'),'large')
	})
	$('.delete_progress').click(function(){
	_conf("Are you sure to delete this progress?","delete_progress",[$(this).attr('data-id')])
	})
	function delete_progress($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_progress',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>