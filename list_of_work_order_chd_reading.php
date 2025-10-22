<?php include'config/db.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Calibration Order Details</h2>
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
					//$q="SELECT * from work_order_chd where approved_status='New' AND order_mst_id='".$_GET['order_id']."' and delete_cd='Y' order by id DESC";echo $q;
					$qry = $conn->query("SELECT * from work_order_chd where approved_status in ('New', 'Open') AND order_mst_id='".$_GET['order_id']."' and delete_cd='Y' group by eq_uuc order by id ASC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					    $wid=$row['id'];
					?>
					<?php
                    $uuc = $conn->query("SELECT eq_name FROM equipment where id='".$row['eq_uuc']."'");
                        foreach($uuc->fetch_array() as $n =>$o){
                    	$neta[$n] = $o;
                        }
                        $un=$neta['eq_name'];
                    ?>
                    <?php
                    $std = $conn->query("SELECT eq_name FROM equipment where id='".$row['eq_standard']."'");
                        foreach($std->fetch_array() as $s =>$t){
                    	$steta[$s] = $t;
                        }
                        $stdn=$steta['eq_name'];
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
						$cid=$row['customer_id'];
						    $com="SELECT cus_company_name from customer where cus_company_code='".$row['customer_id']."'";//echo $com;
						    $com_res=mysqli_query($conn,$com);
						    while($com_row=mysqli_fetch_array($com_res)){
						        echo $com_row['cus_company_name'];
						    }
						?></b></font> | 

						
						UUC Name: <b><?php echo $row['eq_uuc']; echo ':';echo $un; ?></b>
						|
						
						<!--	
						<?php
						    $s="SELECT service_name from service where id='".$row['service_id']."'";//echo $com;
						    $s_res=mysqli_query($conn,$s);
						    while($s_row=mysqli_fetch_array($s_res)){
						        echo $s_row['service_name'];
						    }
						?>|
						
						
						Issue:<?php echo ucwords($row['issue_date']) ?>, Due Date:<?php echo ucwords($row['due_date']) ?>, 
						Provider: 
						<?php
						    $provider="SELECT poc,cus_company_name from customer where cus_company_code='".$row['customer_id']."'";//echo $com;
						    $provider_res=mysqli_query($conn,$provider);
						    while($provider_row=mysqli_fetch_array($provider_res)){
						        $cname=$provider_row['cus_company_name'];
						        echo $provider_row['poc'];
						    }
						?> 
						Provider Mobile: <?php echo ucwords($row['provided_by_mobile']) ?>
						-->
						Status <?php echo ucwords($row['approved_status']) ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_child_new_working&order_id=<?= $row['order_mst_id'] ?>&uuc=<?= $row['eq_uuc'] ?>&cid=<?= $cid ?>&woc_id=<?= $wid ?>" data-id="<?= $row['id'] ?>">Calibration Reading New</a>
		                      <!--
		                      <div class="dropdown-divider"></div>
		                       <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading&uuc=<?php echo $un ?>&std=<?php echo $stdn ?>&cname=<?php echo $cname ?>&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Reading</a>
		                       <div class="dropdown-divider"></div>
		                       <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_auto&uuc=<?php echo $un ?>&std=<?php echo $stdn ?>&cname=<?php echo $cname ?>&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Reading Auto</a>
		                      <div class="dropdown-divider"></div>
		                     
		                     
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