<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM customer where id =".$_GET['id']);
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
								<dt><b class="border-bottom border-primary">Customer Company</b></dt>
								<dd><?php echo ucwords($meta['cus_company_code']) ?></dd>
								<dt><b class="border-bottom border-primary">Company Name</b></dt>
								<dd><?php echo $meta['cus_company_name']; ?></dd>
								<dt><b class="border-bottom border-primary">POC</b></dt>
								<dd><?php echo $meta['poc']; ?></dd>
								<dt><b class="border-bottom border-primary">Mobile</b></dt>
								<dd><?php echo $meta['mobile']; ?></dd>
							</dl>
						</div>
						<div class="col-md-6">
							<dl>
								<dt><b class="border-bottom border-primary">Address</b></dt>
								<dd><?php echo $meta['address']; ?></dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">Industry ID</b></dt>
								<dd><?php echo $meta['industry_id']; ?></dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">Bank Account</b></dt>
								<dd><?php echo $meta['bank_ac_no']; ?></dd>
							</dl>
							<dl>
								<dt><b class="border-bottom border-primary">Created at</b></dt>
								<dd><?php echo $meta['created_at']; ?></dd>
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