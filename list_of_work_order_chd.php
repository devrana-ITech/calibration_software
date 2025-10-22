<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Report Review</h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
	    <!--
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_work_order_child"><i class="fa fa-plus"></i> Add Work Order Child</a>
			</div>
		</div>
		-->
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
					    $qry = $conn->query("SELECT * from work_order_chd where approved_status='Open' and delete_cd='Y' group by `order_mst_id`, `offer_chd_id`,`eq_uuc` order by id DESC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<?php
                    $uuc = $conn->query("SELECT eq_name FROM equipment where id='".$row['eq_uuc']."'");
                        foreach($uuc->fetch_array() as $n =>$o){
                    	$neta[$n] = $o;
                        }
                    ?>
                    <?php
                    $std = $conn->query("SELECT *, eq_name FROM equipment where id='".$row['eq_standard']."'");
                        foreach($std->fetch_array() as $s =>$t){
                    	$steta[$s] = $t;
                        }
                    ?>
                    <?php //echo'UUC :'; echo $neta['eq_name']; ?>
                    <?php 
                        //echo'Standard :'; echo $steta['eq_name']; 
                    ?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td>
						    
						<?php
						
						    $com1="SELECT receipt_no from work_order where order_no='".$row['order_mst_id']."'";//echo $com;
						    $com1_res=mysqli_query($conn,$com1);
						    while($com1_row=mysqli_fetch_array($com1_res)){
						        echo $com1_row['receipt_no'];
						    }
						?></b></font> | 
						    
						<font color="green"><b>
						<?php
						    $com="SELECT cus_company_name from customer where cus_company_code='".$row['customer_id']."'";//echo $com;
						    $com_res=mysqli_query($conn,$com);
						    while($com_row=mysqli_fetch_array($com_res)){
						        echo $com_row['cus_company_name'];
						    }
						?> 
						</b></font> |
						 
				
						<font color="red"> UUC <?php echo $row['eq_uuc']; echo ' SL: '; echo $neta['eq_id']; echo '/ ID: '; echo $neta['eq_itentification_no'];echo '/';echo $neta['eq_name'];  ?></font>
						|
						
						
						Status <?php echo ucwords($row['approved_status']) ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true"> 
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report_child&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $row['order_mst_id'] ?>&c=<?php echo $conName ?>&std=<?php echo $steta['eq_name']; ?>&stdid=<?php echo $row['eq_standard']?>&r=c&uuc=<?php echo $row['eq_uuc'] ?>" data-id="<?php echo $row['id'] ?>">Report Review</a>
		                      <div class="dropdown-divider"></div>
		                       <!--<a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report_by_equipment_child&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $row['order_mst_id'] ?>&c=<?php echo $conName ?>&std=<?php echo $steta['eq_name']; ?>&stdid=<?php echo $row['eq_standard']?>&r=c&uuc=<?php echo $row['eq_uuc'] ?>" data-id="<?php echo $row['id'] ?>">Calibration Report By Equipment (TEST)</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" target="_blank" href="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf.php?cusID=<?php echo $row['customer_id']; ?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>&id=<?php echo $row['id']?>" data-id="<?php echo $row['id'] ?>">Calibration Report By Equipment PDF (TEST)</a>
		                      
		                      <div class="dropdown-divider"></div>
		                      -->
		                      <a class="dropdown-item view_customer" target="_blank" href="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf_new_format.php?cusID=<?php echo $row['customer_id']; ?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>&id=<?php echo $row['id']?>" data-id="<?php echo $row['id'] ?>"><font color="green">Calibration Report DYSIN Formated (MAIN)</font></a>
		                      <a class="dropdown-item view_customer" target="_blank" href="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf_new_format_2025a.php?cusID=<?php echo $row['customer_id']; ?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>&id=<?php echo $row['id']?>" data-id="<?php echo $row['id'] ?>"><font color="blue">Calibration Report DYSIN Formated (NEW)</font></a>
		                      <div class="dropdown-divider"></div>
		                      
		                      
		                      <!--
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report_by_equipment_child_approval_workings&id=<?php echo $row['id']?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>" data-id="<?php echo $row['id'] ?>">Calibration Report By Equipmentjohnh (TEST)</a>
		                      
		                      <a class="dropdown-item view_customer" target="_blank" href="https://tgn24.com/tucal/calibration_report_by_equipment_child_pdf.php?cusID=<?php echo $row['customer_id']; ?>&work_order_id=<?php echo $row['order_mst_id'] ?>&uuc=<?php echo $row['eq_uuc'] ?>&id=<?php echo $row['id']?>" data-id="<?php echo $row['id'] ?>">Calibration Report By Equipment PDF</a>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=view_work_order_child&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_work_order_child&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_woc" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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