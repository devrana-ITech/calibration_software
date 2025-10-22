  <?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">Standatd Equipments -- All </h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_equipment"><i class="fa fa-plus"></i> Add Standard Instrument</a>
			</div>
		</div>
		<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
		<div class="card-body" style="overflow:scroll">
			<table class="table tabe-hover table-bordered" id="list" >
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th height=20>Name</th>
						<th> Equipment Id</th>
						<th>Manufacturer</th>
						<th>Model</th>
						<th>Serial</th>
						<th>Range</th>
						<th>Accuracy</th>
						<th>Receive Date</th>
						<th>Location</th>
						<th>Calibration Date</th>
						<th>Due Date</th>
						<th>Traceability</th>
						<th>From</th>
						<th>Certificate</th>
						<th>Remarks</th>
					<!--	<th>Action</th> -->
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$level=$_SESSION['role_id'];
					    $qry = $conn->query("SELECT 
                                eq.id,
                                eq.eq_name, 
                                eq.eq_itentification_no, 
                                eq.eq_manufacturer,
                                eq.eq_model,
                                eq.eq_serial,
                                eq.eq_range,
                                CONCAT(eq.eq_resolution, eq.eq_unit) AS accuracy, 
                                eq.eq_type,
                                scm.date_receipt,
                                scm.location,
                                scm.date_calibration,
                                scm.due_date,
                                scm.standard_traceability as standard_traceability_full,
                                SUBSTRING(scm.standard_traceability, 1, 10) AS standard_traceability,
                                scm.calibration_from,
                                scm.certificate_no,
                                eq.eq_remarks
                            FROM  
                            equipment eq
                            LEFT JOIN 
                                (
                                    SELECT 
                                        john.* 
                                    FROM 
                                        std_cal_msts john
                                    INNER JOIN 
                                        (
                                            SELECT 
                                                eq_id, 
                                                MAX(id) AS max_id 
                                            FROM 
                                                std_cal_msts 
                                            GROUP BY 
                                                eq_id
                                        ) latest
                                        ON john.eq_id = latest.eq_id AND john.id = latest.max_id
                                ) scm
                            ON 
                                scm.eq_id = eq.id
                            WHERE 
                                eq.eq_type='Standard'");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?= ucwords($row['eq_name']) ?></td>
						<td><?= $row['eq_itentification_no']; ?></td>
						<td><?= $row['eq_manufacturer']; ?></td>
						<td><?= $row['eq_model']; ?></td>
						<td><?= $row['eq_serial']; ?></td>
						<td><?= $row['eq_range']; ?></td>
						<td><?= $row['accuracy']; ?></td>
						<td><?= $row['date_receipt']; ?></td>
						<td><?= $row['location']; ?></td>
						<td><?= $row['date_calibration']; ?></td>
						<td><?= $row['due_date']; ?></td>
						<td><?= $row['standard_traceability']; ?></td>
						<td><?= $row['calibration_from']; ?></td>
						<td><?= $row['certificate_no']; ?></td>
						<td><?= $row['eq_remarks']; ?></td>
					<!--	<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_standard_calibration_info&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Calibration Entry</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_standardCOPY&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Entry Direct</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=view_standard_calibration_info&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Calibration View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_equipment_service&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Service</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=view_equipment&id=<?php echo $row['id'] ?>&eqid=<?php echo $row['eq_id'] ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_equipment&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_equipment" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td> -->
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
if (!$.fn.DataTable.isDataTable('#example')) {
    $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
}
</script>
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