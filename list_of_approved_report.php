<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">Final Report</h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_work_order_child"><i class="fa fa-plus"></i> Add Work Order Child</a>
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
					    $qry = $conn->query("SELECT * from work_order_chd where delete_cd='Y' and approved_status = 'Approved' order by id DESC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td>
						<?php
						    $com="SELECT cus_company_name from customer where cus_company_code='".$row['customer_id']."'";//echo $com;
						    $com_res=mysqli_query($conn,$com);
						    while($com_row=mysqli_fetch_array($com_res)){
						        echo $com_row['cus_company_name'];
						    }
						?>,
						Order ID: <?php echo ucwords($row['order_mst_id']) ?>, 
						Service Name:
						<?php
						    $s="SELECT service_name from service where id='".$row['service_id']."'";//echo $com;
						    $s_res=mysqli_query($conn,$s);
						    while($s_row=mysqli_fetch_array($s_res)){
						        echo $s_row['service_name'];
						    }
						?>,
						
						Issue:<?php echo ucwords($row['issue_date']) ?>, Due Date:<?php echo ucwords($row['due_date']) ?>, 
						Provider: 
						<?php
						    $provider="SELECT poc from customer where cus_company_code='".$row['customer_id']."'";//echo $com;
						    $provider_res=mysqli_query($conn,$provider);
						    while($provider_row=mysqli_fetch_array($provider_res)){
						        echo $provider_row['poc'];
						    }
						?>, 
						Provider Mobile: <?php echo ucwords($row['provided_by_mobile']) ?>
						Status <?php echo ucwords($row['approved_status']) ?>
						UUC <?php echo ucwords($row['eq_uuc']) ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                    <!--
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report&id=<?php echo $row['id']?>&uuc_e_id=<?php echo $row['eq_uuc']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $row['order_mst_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Report</a>
		                    <div class="dropdown-divider"></div>
		                    -->
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report_by_equipment&id=<?php echo $row['id']?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>" data-id="<?php echo $row['id'] ?>">Calibration Report by Equipment</a>
		                    <div class="dropdown-divider"></div>
		                     <a class="dropdown-item view_customer" target="_blank" href="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf_new_format.php?cusID=<?php echo $row['customer_id']; ?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>&id=<?php echo $row['id']?>" data-id="<?php echo $row['id'] ?>"><font color="green">Calibration Report DYSIN Formated (MAIN)</font></a>
		                    <!--
		                    <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report_by_equipment&id=<?php echo $row['id']?>&uuc_e_id=<?php echo $row['eq_uuc']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $row['order_mst_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Report by Equipment</a>
		                    -->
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
	$('.view_work_order_child').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> work_order_child Details","view_work_order.php?id="+$(this).attr('data-id'))
	})
	$('.delete_woc').click(function(){
	_conf("Are you sure to delete this Work Order?","delete_woc",[$(this).attr('data-id')])
	})
	})
	function delete_woc($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_woc',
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