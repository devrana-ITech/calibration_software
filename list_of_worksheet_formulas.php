<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">Worksheet Formulas</h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_worksheet_formula"><i class="fa fa-plus"></i> Add Workshet Formula</a>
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
					    $qry = $conn->query("SELECT worksheet_formula.*, service.service_name as service_name from worksheet_formula, service where worksheet_formula.service_id= service.id AND worksheet_formula.delete_cd='Y' order by id ASC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['service_name']) ?> | ws-<?php echo ucwords($row['ws_no']) ?> : <?php echo ucwords($row['id']) ?> :  <?php echo ucwords($row['sources_uncertinty']) ?> (<?php echo ucwords($row['short_code']) ?>) | Data Format: <?php echo ucwords($row['val_source_map']) ?> | Divisor: <?php echo number_format($row['divisor'],8) ?> | SC: <?php echo ucwords($row['sc']) ?> <?php //echo ucwords($row['service_charge']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item" href="./welcome.php?page=create_worksheet_formula&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_wf" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.delete_wf').click(function(){
	_conf("Are you sure to delete this WF?","delete_wf",[$(this).attr('data-id')])
	})
	})
	function delete_wf($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_wf',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					})

				}
			}
		})
	}
</script>