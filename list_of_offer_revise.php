<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Revised offers </h2>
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
			</div>	<?php echo $rcpt;  echo "ami john"; ?>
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
					$lid=$_SESSION['login_id'];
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
                           wo.delete_cd = 'Y' AND
                           woc.offer_id='".$_GET['id']."' order by wo.id desc";
                    echo $q;
                   */
					    
					    $qry= $conn -> query("SELECT wo.id, concat(wo.receipt_no, wo.offer_id,'/',wo.revision_no) as recpt_no,wo.revision_no, wo.offer_id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd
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
					
					while($row= $qry->fetch_assoc()):
					    $mid=$row['id'];
					    $mid = encryptor('encrypt', $row['id']);
					    
					    $oid=$row['offer_id'];
					    $oid = encryptor('encrypt', $oid);
					    $rcpt=$row['recpt_no'];
					    
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td> 
						
						
						<?php echo ucwords($row['id']) ?>
					    |
					    <?php echo ucwords($row['recpt_no']) ?>
					    |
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
						?>
						|
						<?php echo ucwords($row['issue_date']) ?></td>
						
						
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                     <!-- <a class="dropdown-item view_customer" href="./welcome.php?page=revise_order_master_details_offer_group_dis_new&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $conName ?>&cid=<?php echo $cid ?>&rev=<?php echo $row['revision_no']?>" data-id="<?php echo $row['id'] ?>">Offer Details Entry (New)</a>
		                      <div class="dropdown-divider"></div>
		                      --><a class="dropdown-item view_customer" href="./welcome.php?page=revise_order_master_details_offer_group_dis&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $conName ?>&cid=<?php echo $cid ?>&rev=<?php echo $row['revision_no']?>" data-id="<?php echo $row['id'] ?>">Offer Details Entry</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=revise_order_master_details_offer_group_dis_working&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $conName ?>&cid=<?php echo $cid ?>&rev=<?php echo $row['revision_no']?>" data-id="<?php echo $row['id'] ?>">Details with Comment</a>
		                      <div class="dropdown-divider"></div>
		                       <!--<a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_details_offer_group&offer_id=<?php echo $oid ?>&id=<?php echo $mid ?>&c=<?php echo $conName ?>&cid=<?php echo $cid ?>&rev=<?php echo $row['revision_no']?>" data-id="<?php echo $row['id'] ?>">Offer Details (General)</a>
		                       
		                     
		                      <div class="dropdown-divider"></div>
		                      -->
		                      <a class="dropdown-item" target="_blank" href="<?php echo $baseref; ?>pdf_proposal.php?order_child_no=<?php echo $row['id'] ?>&uid=<?php echo $lid; ?>" >Print (VAT)</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" target="_blank" href="<?php echo $baseref; ?>pdf_proposal_no_vat.php?order_child_no=<?php echo $row['id'] ?>&uid=<?php echo $lid; ?>" >Print (No-VAT)</a>
		                     
		                    
		                      <!--
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_offer&id=<?php echo $mid ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_offer" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
</script>