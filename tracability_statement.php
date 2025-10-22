<?php include'config/db.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_raw_data"><i class="fa fa-plus"></i> Add Raw Data</a>
			</div>
		</div>
		<div class="card-body">
		    <table class="table tabe-hover table-bordered" id="list">
		        <tr>
					<th class="text-center">Traceability Statement</th>
				</tr>
				<tr>
					<th class="text-center">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory DYSIN Internation Ltd.</th>
				</tr>
			</table>
			<table class="table table-bordered" id="list">
				<tr>
					<th class="text-center">Standard Instrument</th>
					<th class="text-center">ID/Serial</th>
					<th class="text-center">Certificate Number</th>
					<th class="text-center">Record Due Date</th>
				</tr>
				<?php
				    $qry = $conn->query("SELECT * from raw_data where delete_cd='Y' order by id DESC");
				    while($row1= $qry->fetch_assoc()){
				        $raw_data_id=$row1['raw_data_id'];
				        $order_child_no=$row1['order_child_no'];
				        $parameter_name=$row1['parameter_name'];
				        $service_id=$row1['raw_data_id'];
				    }
				?>
				<tr>
					<td class="text-center"><?php echo $raw_data_id; ?></th>
					<td class="text-center"><?php echo $order_child_no; ?></th>
					<td class="text-center"><?php echo $parameter_name; ?></th>
					<td class="text-center"><?php echo $service_id; ?></th>
				</tr>
			</table>
			<table class="table table-bordered" id="list">
				<tr>
					<th class="text-center">Calibration Result</th>
				</tr>
				<tr>
					<th class="text-center">Parameter</th>
					<th class="text-center">Standard Value</th>
					<th class="text-center">UUC Value</th>
					<th class="text-center">Error</th>
					<th class="text-center">Expanded Uncertainty</th>
				</tr>
				<?php
				    $qry = $conn->query("SELECT * from raw_data where delete_cd='Y' order by id DESC");
				    while($row= $qry->fetch_assoc()):
				?>
				<tr>
					<td class="text-center"><?php echo $row['parameter_name']; ?></th>
					<td class="text-center"><?php echo $row['std_e_id']; ?></th>
					<td class="text-center"><?php echo $row['uuc_e_id']; ?></th>
					<td class="text-center"><?php echo '0'; ?></th>
					<td class="text-center"><?php echo '1.1 Degree Cel.'; ?></th>
				</tr>
				<?php endwhile ?>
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