<?php include'config/db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_account_head"><i class="fa fa-plus"></i> Add Account Head</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Date</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$level=$_SESSION['type'];
					if($level=='1' || $level=='2'){
					    $qry = $conn->query("SELECT * from tucon_accounts_heads where delete_cd='Y' order by id DESC");
					}else{
					    $qry = $conn->query("SELECT * from tucon_accounts_heads where delete_cd='Y' order by id DESC");
					}
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['description']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_date" href="./welcome.php?page=view_account_head&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_account_head&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_account_head" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_account_head').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Account Head Details","view_date.php?id="+$(this).attr('data-id'))
	})
	$('.delete_account_head').click(function(){
	_conf("Are you sure to delete this Account Head?","delete_account_head",[$(this).attr('data-id')])
	})
	})
	function delete_account_head($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_account_head',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},500)

				}
			}
		})
	}
</script>