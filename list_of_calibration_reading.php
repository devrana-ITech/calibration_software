<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Calibration Reading</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
	   
		<div class="card-header">
			<div class="card-tools">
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
					$q="SELECT wo.id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd,woc.eq_uuc, woc.eq_standard, woc.approved_status,wo.created_at
                        FROM 
                        	work_order wo
                        left join 
                            work_order_chd woc on 
                        	wo.order_no = woc.order_mst_id 
                        where
                           
                           wo.delete_cd = 'Y' AND
                           woc.approved_status='Open' order by woc.id, wo.id DESC"; echo $q;
                        */
					    //$qry = $conn->query("SELECT * from work_order where delete_cd='Y' order by id DESC"); 
					    $qry = $conn->query("SELECT wo.id, wo.order_no,wo.customer_id, wo.order_recv,wo.issue_date,wo.due_date,wo.user,wo.delete_cd,woc.eq_uuc, woc.eq_standard, woc.approved_status,wo.created_at
                        FROM 
                        	work_order wo
                        left join 
                            work_order_chd woc on 
                        	wo.order_no = woc.order_mst_id 
                        where
                           
                           wo.delete_cd = 'Y' AND
                           woc.approved_status='New' order by woc.id, wo.id DESC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					    $cid=$row['customer_id'];
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th> 
						<td>
						<?php
						//$uuc = $conn->query("SELECT eq_name, eq_itentification_no from equipment where customer_id='".$row['customer_id']."'");
                        //foreach($uuc->fetch_array() as $n =>$o){
                	    //$neta[$n] = $o;
                        //}
                        $uuc= $conn->query('SELECT 
                        	concat(eq_itentification_no, ": ", eq_name)  as eq_name 
                        from 
                        	equipment 
                        where 
                        	customer_id="'.$row['customer_id'].'" AND id="'.$row["eq_uuc"].'"');
                        foreach($uuc->fetch_array() as $n =>$o){
                	    $neta[$n] = $o;
                        }
                        /*
                        $q='SELECT 
                        	concat(eq_itentification_no, ": ", eq_name)  as eq_name 
                        from 
                        	equipment 
                        where 
                        	id="'.$row["eq_standard"].'"'; echo $q;
                        	*/
                        
                        $std= $conn->query('SELECT 
                        	concat(eq_itentification_no, ": ", eq_name)  as eq_name_std
                        from 
                        	equipment 
                        where 
                        	id="'.$row["eq_standard"].'"');
                        foreach($std->fetch_array() as $l =>$m){
                	    $leta[$l] = $m;
                        }
						$cname="SELECT cus_company_name from customer where cus_company_code ='".$row['customer_id']."'";
						$cname_res=mysqli_query($conn,$cname);
						while($cname_row=mysqli_fetch_array($cname_res)){
						   $conName= $cname_row['cus_company_name'];
						}
					echo'<b>';	echo ucwords($conName) ;echo ' : </b>';?> <font color="blue"><?php echo $neta['eq_name'];?></font>, <font color="green"><?php echo $leta['eq_name_std'];?></font>,  
						Status: <?php echo $row['approved_status'] ?>, Order Date & Time: <?php echo ucwords($row['created_at']) ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_details&id=<?php echo $row['id'] ?>&cid=<?php echo $cid; ?>&work_order_id=<?php echo $row['order_no']?>&c=<?php echo $conName ?>&uuc=<?php echo $neta['eq_name']; ?>&identificationNO=<?php echo $neta['eq_itentification_no']; ?>" data-id="<?php echo $row['id'] ?>">Details</a>
		                      <!--<div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_work_order&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_wom" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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