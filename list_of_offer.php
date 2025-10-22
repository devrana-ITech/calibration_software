<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Offer List</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_offer"><i class="fa fa-plus"></i> Add Offer</a>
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
					/*
					$q="SELECT wo.id,wo.offer_id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd
                                            FROM 
                                            	offer_msts wo
                                            left join 
                                                offer_chd woc on 
                                            	wo.order_no = woc.order_mst_id 
                                            where
                                               woc.order_mst_id is null AND
                                               wo.status is null and    
                                               wo.delete_cd = 'Y'
                                               order by wo.id desc";
                    echo $q;
                   */
					    //$qry = $conn->query("SELECT * from work_order where delete_cd='Y' order by id DESC");
					/*    $qry= $conn -> query("SELECT wo.id,wo.offer_id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd
                                            FROM 
                                            	offer_msts wo
                                            left join 
                                                offer_chd woc on 
                                            	wo.order_no = woc.order_mst_id 
                                            where
                                               woc.order_mst_id is null AND
                                               wo.status is null and    
                                               wo.delete_cd = 'Y'
                                               order by wo.id desc");
                     */     
                     
                     $qry= $conn -> query("SELECT 
                                            wo.id,
                                            wo.offer_id, 
                                            wo.order_no,
                                            wo.customer_id, 
                                            wo.order_recv,
                                            wo.issue_date,
                                            wo.due_date,
                                            wo.user,
                                            wo.delete_cd,
                                            concat(wo.receipt_no, wo.offer_id) as recpt_no1,
                                            concat(wo.receipt_no, wo.offer_id,'/',wo.revision_no) as recpt_no
                                        FROM 
                                            offer_msts wo
                                        LEFT JOIN 
                                            offer_chd woc ON wo.order_no = woc.order_mst_id 
                                        WHERE 
                                            woc.order_mst_id IS NULL 
                                            AND wo.status IS NULL 
                                            AND wo.delete_cd = 'Y'
                                        GROUP BY 
                                            wo.offer_id  -- Group by offer master to get the highest id for each offer master
                                        ORDER BY 
                                            MAX(wo.id) DESC");
                                            
                        $qry11= $conn -> query("SELECT wo.id, concat(wo.receipt_no, wo.offer_id,'/',wo.revision_no) as recpt_no,wo.revision_no, wo.offer_id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd
                            FROM 
                            	offer_msts wo
                            left join 
                                offer_chd woc on 
                            	wo.order_no = woc.order_mst_id 
                            where
                               woc.order_mst_id is null AND
                               wo.status is null and    
                               wo.delete_cd = 'Y' AND
                               wo.offer_id='".$_GET['id']."' order by wo.id desc");                    
                     
					    //$qry = $conn->query("SELECT * from work_order where delete_cd='Y' and user='".$_SESSION['user_session']."' order by id DESC LIMIT 1");
					
					while($row= $qry->fetch_assoc()):
					    $mid=$row['id'];
					    $mid = encryptor('encrypt', $row['id']);
					    
					    $oid=$row['offer_id'];
					    $oid = encryptor('encrypt', $oid);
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
						//echo ucwords($conName) ;
						
						$cName=$conName;
					    $cName = encryptor('encrypt', $cName);
					    
						$cid=$row['customer_id'];
					    $cid = encryptor('encrypt', $cid);
						?>
						
						<?php echo ucwords($row['recpt_no']) ?>|	<?php echo ucwords($conName) ?> | Order Date: <?php echo ucwords($row['issue_date']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                  <!--    <a class="dropdown-item view_customer" href="./welcome.php?page=revise_order_master_details_offer_group&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $conName ?>&cid=<?php echo $cid ?>" data-id="<?php echo $row['id'] ?>">Offer Details (General)</a>
		                      <div class="dropdown-divider"></div>
		                  -->    
		                   <!--   <a class="dropdown-item view_customer" href="./welcome.php?page=revise_order_master_details_offer_group_dis&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $conName ?>&cid=<?php echo $cid ?>" data-id="<?php echo $row['id'] ?>">Offer Details Entry</a>
		                      <div class="dropdown-divider"></div>
		                   -->
		                   <!--    <a class="dropdown-item view_customer" href="./welcome.php?page=create_offer_master_details&c=<?php echo $cName ?>&cid=<?php echo $cid ?>&id=<?php echo $mid ?>&work_order_id=<?php echo $row['order_no']?>" data-id="<?php echo $row['id'] ?>">Details</a>
		                      <div class="dropdown-divider"></div>
		                   -->  
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=list_of_offer_revise&id=<?php echo $row['offer_id'] ?>">List of Revise Offer</a>
		                      <div class="dropdown-divider"></div>
		                    <!--   <a class="dropdown-item" href="./welcome.php?page=create_offer&id=<?php echo $mid ?>">Edit</a>
		                    -->
		                    <!--  <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this item?');" href="./welcome.php?page=delete_offer&id=<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_offer').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Offer Details","view_offer.php?id="+$(this).attr('data-id'))
	})
	$('.delete_offer').click(function(){
	_conf("Are you sure to delete this Offer?","delete_offer",[$(this).attr('data-id')])
	})
	})
	function delete_offer($id){
		start_load()
		$.ajax({
			url:'delete_offer.php',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},100)
				}
			}
		})
	}
	/*
	function delete_wom($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_offer',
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
	*/
</script>