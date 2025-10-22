<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">All Work Orders Group</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<!--<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_work_order"><i class="fa fa-plus"></i> Add Work Order</a>
			    -->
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
					    //$qry = $conn->query("SELECT * from work_order where delete_cd='Y' order by id DESC");
					    $qry= $conn -> query("SELECT wo.id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd
                                            FROM 
                                            	work_order wo
                                            left join 
                                                work_order_chd woc on 
                                            	wo.order_no = woc.order_mst_id 
                                            where
                                               wo.delete_cd = 'Y'
                                               order by wo.id desc");
					    //$qry = $conn->query("SELECT * from work_order where delete_cd='Y' and user='".$_SESSION['user_session']."' order by id DESC LIMIT 1");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					    $mid=$row['id'];
					    $mid = encryptor('encrypt', $row['id']);
					    
					    $oid=$row['offer_id']; 
					    $oid2 = encryptor('encrypt', $oid);
					    
					    $orderN=$row['order_no'];
					    $oid1 = encryptor('encrypt', $orderN);
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td> 
						
						<?php 
						$cname="SELECT cus_company_name from customer where cus_company_code ='".$row['customer_id']."'";
						$cname_res=mysqli_query($conn,$cname);
						while($cname_row=mysqli_fetch_array($cname_res)){
						   $conName= $cname_row['cus_company_name'];
						}
						echo ucwords($conName) ;
						$cName=$conName;
					    $cName = encryptor('encrypt', $cName); 
					    
						$cid=$row['customer_id'];
					    $cid = encryptor('encrypt', $cid);
						?>; 
						
						<?php echo ucwords($row['order_no']) ?>, Order Date: <?php echo ucwords($row['issue_date']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_group&id=<?php echo $row['id'] ?>&cname=<?php echo $conName ?>&cusID=<?php echo $row['customer_id'] ?>&c=&r=c" data-id="<?php echo $row['id'] ?>">Reading Entry Group</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_group_final&id=<?php echo $row['id'] ?>&oid=<?php echo $oid1  ?>&cname=<?php echo $conName ?>&cusID=<?php echo $row['customer_id'] ?>&c=&r=c" data-id="<?php echo $row['id'] ?>">Reading Entry Final</a>
		                      <div class="dropdown-divider"></div>
		                      <!--<a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_reading_offer_group&id=<?php echo $row['id'] ?>&cname=<?php echo $conName ?>&cusID=<?php echo $row['customer_id'] ?>&c=&r=c" data-id="<?php echo $row['id'] ?>">Reading Offer</a>-->
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_reading_offer_group&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $cName ?>&cid=<?php echo $cid ?>" data-id="<?php echo $row['id'] ?>">Reading Offer</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_details&id=<?php echo $row['id'] ?>&work_order_id=<?php echo $row['order_no']?>&c=<?php echo $conName ?>&cid=<?php echo $row['customer_id'] ?>" data-id="<?php echo $row['id'] ?>">Details</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_work_order&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_wom" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_work_order').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> work_order Details","view_work_order.php?id="+$(this).attr('data-id'))
	})
	$('.delete_wom').click(function(){
	_conf("Are you sure to delete this Work Order?","delete_wom",[$(this).attr('data-id')])
	})
	})
	function delete_wom($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_wom',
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