<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">Equipments</h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_equipment_copy"><i class="fa fa-plus"></i> Add Standard Instrument</a>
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
					    $qry = $conn->query("SELECT * from equipment where delete_cd='Y' and eq_type='Standard' order by id DESC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php  echo $row['eq_itentification_no'];echo': '; echo ucwords($row['eq_name']); echo' | '; echo $row['id'] ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_standard_calibration_info&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Calibration Entry</a>
		                      <!--<div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_standardCOPY&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Entry Direct</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=view_standard_calibration_info&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Calibration View</a>
		                      <div class="dropdown-divider"></div>
		                      -->
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_equipment_service&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Service</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=view_equipment&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_equipment_copy&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_equipment" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_equipment').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","view_equipment.php?id="+$(this).attr('data-id'))
	})
	$('.delete_equipment').click(function(){
	_conf("Are you sure to delete this equipment?","delete_equipment",[$(this).attr('data-id')])
	})
	})
	function delete_equipment($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_equipment',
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