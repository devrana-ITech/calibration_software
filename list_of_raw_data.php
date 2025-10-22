<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <?php echo $_GET['c']?>
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_calibration_entry"><i class="fa fa-plus"></i> Add Calibration Entry</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Description</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$level=$_SESSION['role_id'];
					
					    $qry = $conn->query("SELECT * from raw_data where delete_cd='Y' order by id DESC");
					
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['order_no']) ?>, <?php echo ucwords($row['parameter_name']) ?>; <?php echo ucwords($row['std_e_id']) ?>, <?php echo ucwords($row['uuc_e_id']) ?>,</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_raw_data" href="./welcome.php?page=view_raw_data&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_raw_data&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_raw_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_raw_data').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Raw Data Details","view_raw_data.php?id="+$(this).attr('data-id'))
	})
	$('.delete_raw_data').click(function(){
	_conf("Are you sure to delete this Raw Data?","delete_raw_data",[$(this).attr('data-id')])
	})
	})
	function delete_raw_data($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_raw_data',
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