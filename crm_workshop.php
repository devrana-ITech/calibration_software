<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">CRM</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_crm"><i class="fa fa-plus"></i> Add CRM</a>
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
					// Masud Change here tc.user=em.Emp_Code
					    $qry = $conn->query("SELECT tc.id as id,tc.`Company_Name`, tc.`Company_Code`,tc.`CRM_status`, ws.`work_status`,tc.`point_of_contact`,tc.`address`,tc.`note`,
					    tc.`user` ,left(tc.created_at,10) as dt, em.Emp_Name as emp_name from tbl_crm tc, `employee_msts` em, `work_status` ws 
					    where tc.`user`= em.Emp_Code AND tc.`CRM_status`= ws.id AND convertion_status is null and
					    tc.delete_cd='Y' AND tc.id in (select max(id) from tbl_crm group by Company_Code) ORDER by tc.id DESC"); 
					    
					    /*
					    $qry = $conn->query("SELECT tc.id as id,tc.`Company_Name`, tc.`Company_Code`,tc.`CRM_status`, ws.`work_status`,tc.`point_of_contact`,tc.`address`,tc.`note`,
					    tc.`user` ,left(tc.created_at,10) as dt, em.Emp_Name as emp_name from tbl_crm tc, `employee_msts` em, `work_status` ws 
					    where tc.`user`= em.id AND tc.`CRM_status`= ws.id AND convertion_status is null and
					    tc.delete_cd='Y' AND tc.id in (select max(id) from tbl_crm group by Company_Code) ORDER by tc.id DESC"); 
					    
					   
					    $q="SELECT tc.id as id,tc.`Company_Name`, tc.`Company_Code`,tc.`CRM_status`, ws.`work_status`,tc.`point_of_contact`,tc.`address`,tc.`note`,
					    tc.`user` ,left(tc.created_at,10) as dt, em.Emp_Name as emp_name from tbl_crm tc, `employee_msts` em, `work_status` ws 
					    where tc.`user`= em.Emp_Code AND tc.`CRM_status`= ws.id AND convertion_status is null and
					    tc.delete_cd='Y' AND tc.id in (select max(id) from tbl_crm group by Company_Code) ORDER by tc.id DESC";
					    echo $q;
				        */
					while($row= $qry->fetch_assoc()):
					    $mid=$row['id'];
					    $mid = encryptor('encrypt', $row['id']);
					    $ccode=$row['Company_Code'];
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php $cname=$row['Company_Name']; ?>
						    <b><?php echo ucwords($cname); //echo $row['id']; ?></b> | Status: <?php echo ucwords($row['work_status']) ?> on  
						    <?php echo ucwords($row['dt']) ?> | <?php echo ucwords($row['note']) ?> | By: <?php echo ucwords($row['emp_name']) ?> | <b>Assign To:</b><font color="blue"> 
						    <?
						        $assign="SELECT u.name 
						        FROM users u, tbl_crm c
						        WHERE
						        u.id=c.assign_to AND
						        c.id='".$row['id']."'"; 
						        $res_assign=mysqli_query($conn, $assign);
						        while($row_assign=mysqli_fetch_array($res_assign)){
						            $uname=$row_assign['name'];
						            echo $uname;
						        }
						        
						    ?>
						    </font>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style=""> 
		                      <a class="dropdown-item crm-modal" href="javascript:void(0)"  data-id="<?php echo $row['id'] ?>">CRM</a>
		                      <?php if($_SESSION['role_id']==1) { ?>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_crm&id=<?php echo $mid ?>">Edit</a>
		                      <?php } ?>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_crm" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_crm').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> CRM Details","view_crm.php?id="+$(this).attr('data-id'))
	})
		$('.crm-modal').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> CRM","crm_modal.php?cname=<?php echo $Company_Name ?>&id="+$(this).attr('data-id'))
	})
	$('.delete_crm').click(function(){
	_conf("Are you sure to delete this CRM?","delete_crm",[$(this).attr('data-id')])
	})
	})
	function delete_crm($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_crm',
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