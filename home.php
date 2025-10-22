<?php include('config/db.php') ?>
<?php
$twhere ="";
if($_SESSION['login_type'] != 1)
  $twhere = "  ";
?>
<!-- Info boxes 
 <div class="col-12">
	<div class="row">
		<div class="col-md-6">
		  <div class="card">
			<div class="card-body">
			  Welcome <?php //echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
			</div>
		  </div>
		</div>
		<div class="col-md-6">
		  <div class="card">
			<div class="card-body">
			<?php if($_SESSION['login_id'] == 1 ){ ?>
			  <a class="" href="./welcome.php?page=home"><i class="fa fa-home"></i> Home</a>  <a class="" href="./welcome.php?page=crm_workshop"><i class="fa fa-plus"></i> Create CRM</a>
			<?php }else{ ?>
				<a class="" href="./welcome.php?page=home"><i class="fa fa-home"></i> Home</a>
			<?php } ?>
			</div>
		  </div>
		</div>
	</div>
  </div>
  <hr>
-->  
      <div class="row">
      
        <div class="col-md-3">
			<div class="card card-outline card-warning small-box bg-info">
				<a href="./welcome.php?page=crm_workshop">
				<div class="small-box">
				  <div class="inner">
					<h3>
					<?php echo $conn->query("SELECT tc.id as id,tc.`Company_Name`, tc.`Company_Code`,tc.`CRM_status`, ws.`work_status`,tc.`point_of_contact`,tc.`address`,tc.`note`,
					    tc.`user` ,left(tc.created_at,10) as dt, em.Emp_Name as emp_name from tbl_crm tc, `employee_msts` em, `work_status` ws 
					    where tc.`user`= em.id AND tc.`CRM_status`= ws.id AND convertion_status is null and
					    tc.delete_cd='Y' AND tc.id in (select max(id) from tbl_crm group by Company_Code) ORDER by tc.id DESC")->num_rows; ?>
					</h3>
					<p>CRM: NEW</p>
				  </div>
				  <div class="icon" style="color:white">
					<i class="fa fa-user-plus"></i>
				  </div>
				</div>
				</a>
			</div>
		</div>
		
        <div class="col-md-3">
			<div class="card card-outline card-warning small-box bg-secondary">
				<a href="./welcome.php?page=crm_workshop_regular">
				<div class="small-box">
				  <div class="inner">
					<h3>
					<?php echo $conn->query("SELECT tc.id as id,tc.`Company_Name`, tc.`Company_Code`,tc.`CRM_status`, ws.`work_status`,tc.`point_of_contact`,tc.`address`,tc.`note`,
					    tc.`user` ,left(tc.created_at,10) as dt, em.Emp_Name as emp_name from tbl_crm tc, `employee_msts` em, `work_status` ws 
					    where tc.`user`= em.id AND tc.`CRM_status`= ws.id and
					    tc.delete_cd='Y' AND tc.id in (select max(id) from tbl_crm group by Company_Code) ORDER by tc.id DESC")->num_rows; ?>
					</h3>
					<p>REGULAR</p>
				  </div>
				  <div class="icon" style="color:white">
					<i class="fa  fa-envelope"></i>
				  </div>
				</div>
				</a>
			</div>
		</div>
		
		<div class="col-md-3">
			<a href="./welcome.php?page=list_of_offer">
			<div class="card card-outline card-success small-box bg-info">
				<div class="small-box">
				  <div class="inner">
					<h3><?php echo $conn->query("SELECT * FROM offer_msts where delete_cd='Y'")->num_rows; ?></h3>
					<p>Offer</p>
				  </div>
				  <div class="icon">
					<i class="fa fa-gift" style="color:white"></i>
				  </div>
				</div>
			</div>
			</a>
		</div>
		<div class="col-md-3">
			<div class="card card-outline card-warning small-box bg-success">
				<a href="./welcome.php?page=list_of_work_order">
				<div class="small-box">
				  <div class="inner">
					<h3><?php echo $conn->query("SELECT * FROM work_order where delete_cd='Y'")->num_rows; ?></h3>
					<p>Work Order</p>
				  </div>
				  <div class="icon" style="color:white">
					<i class="fa fa-tasks"></i>
				  </div>
				</div>
				</a>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card card-outline card-warning small-box bg-danger">
			<a href="./welcome.php?page=list_of_customers">
				<div class="small-box">
				  <div class="inner">
					<h3>
					<?php
					//if($_SESSION['login_type']==1 || $_SESSION['login_type']==2 || $_SESSION['login_type']==3){
					?>
					<?php echo $conn->query("SELECT * FROM customer where delete_cd='Y'")->num_rows; ?>					
					<?php //} ?>					
					</h3>
					<p>Customer</p>
				  </div>
				  <div class="icon" style="color:white">
					<i class="fa fa-user-circle"></i>
				  </div>
				</div>
				</a>
			</div>
		</div>
		
		<div class="col-md-3">
			<div class="card card-outline card-success small-box bg-primary">
				<a href="./welcome.php?page=list_of_users">
				<div class="small-box">
				  <div class="inner">
					<h3>
					  <?php echo $conn->query("SELECT * FROM users where delete_cd='Y'")->num_rows; ?>
					</h3>
					<p>Total Users</p>
				  </div>
				  <div class="icon">
					<i class="fa fa-user" style="color:white"></i>
				  </div>
				</div>
				</a>
			</div>
		</div>
		
		<div class="col-md-3">
			<div class="card card-outline card-success small-box bg-orange">
				<a href="./welcome.php?page=list_of_approved_report">
				<div class="small-box">
				  <div class="inner">
					<h3>
					  <?php echo $conn->query("SELECT * FROM work_order_chd where delete_cd='Y' AND approved_status='Approved'")->num_rows; ?>
					</h3>
					<p>Final Calibration</p>
				  </div>
				  <div class="icon">
					<i class="fa fa-tasks" style="color:white"></i>
				  </div>
				</div>
				</a>
			</div>
		</div>
		
	  </div>
      
