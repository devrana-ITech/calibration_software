<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">Units</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_equipment_unit"><i class="fa fa-plus"></i> Add Equipment Unit</a>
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
					    $qry = $conn->query("SELECT * from eq_unit where delete_cd='Y' order by id DESC");
					}else{
					    $qry = $conn->query("SELECT * from eq_unit where delete_cd='Y' order by id DESC");
					}
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['eq_unit_name']) ?>, <?php echo ucwords($row['service_id']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                     
		                      <a class="dropdown-item" href="./welcome.php?page=create_equipment_unit&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_equipment_unit" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_equipment_unit').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Equipment Unit Details","view_equipment_unit.php?id="+$(this).attr('data-id'))
	})
	$('.delete_equipment_unit').click(function(){
	_conf("Are you sure to delete this Equipment Unit?","delete_equipment_unit",[$(this).attr('data-id')])
	})
	})
	function delete_equipment_unit($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_equipment_unit',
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