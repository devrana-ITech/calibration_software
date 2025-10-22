<?php
session_start();
if(!isset($_SESSION['user_session'])){
	header("Location: index.php");
}
include('config/config.php');
include_once("config/db.php");
$sql = "SELECT * FROM users WHERE id='".$_SESSION['user_session']."'";
$resultset = mysqli_query($conn, $sql) or die("database error:". mysqli_error($conn));
$row = mysqli_fetch_assoc($resultset);
?>

<!DOCTYPE html>
<html lang="en">
<style>
  .fixed-element {
        position: sticky;
        bottom: 10px;
        right: 10px;
        background-color: #021B34;
        padding: 10px;
        border-radius: 5px;
    }
</style>
<?php
	//if(!isset($_SESSION['login_id']))
	    //header('location:login.php');
	    //echo " <script> window.location='login.php' </script> ";
	 if(!isset($_SESSION['user_session'])){
	    header("Location: index.php");
    }
    //include 'db_connect.php';
    $sql = "SELECT * FROM users WHERE id='".$_SESSION['user_session']."'";
    //echo $sql;
	$resultset = mysqli_query($conn, $sql) or die("database error:". mysqli_error($conn));
	$row = mysqli_fetch_assoc($resultset);
    ob_start();
    //company name
       $cn ="SELECT * FROM company_msts where Company_Code='".$_SESSION['company_session']."'"; //exit;
       $rs=mysqli_query($conn,$cn);
		while($com=mysqli_fetch_array($rs)){
	    $com_name   = $com['Company_Name'];
	    $com_address= $com['Company_Address'];
		}
	    $_SESSION['company_name'] = $com_name;
	    $_SESSION['Company_Address'] = $com_address;
	    //echo $_SESSION['company_name'];
	    //exit; 
    //end company name
    
  ob_end_flush();

	include 'inc/header.php' 
?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <?php include 'nav/topbar.php' ?>
  <?php 
  
    $role_qry="select role_type from role where role_id='".$_SESSION['role_id']."'"; //echo $role_qry;
    $role_res=mysqli_query($conn,$role_qry);
    while($role_row=mysqli_fetch_array($role_res)){
        $role_type=$role_row['role_type'];
    }
    
    $s='nav/sidebar_'.$_SESSION['role_id']; 
    $s1=$s.'.php'; //echo $s1;
    if($role_type){
        include $s1;
    }else{
        include ('nav/sidebar_default.php');
    }
    //include isset($s1) ? $s1:'sidebar_default.php';
    
  ?>
  <?php //include 'nav/sidebar.php' ?>
  
  <!--<div class="content-wrapper" style="background-image: url('assets/rr/work_monitor.jpg');">-->
  <div class="content-wrapper">
  	 <div class="toast" id="alert_toast" role="alert" aria-live="assertive" aria-atomic="true">
	    <div class="toast-body text-white">
	    </div>
	  </div>
    <div id="toastsContainerTopRight" class="toasts-top-right fixed"></div>
    <!--
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>
          </div>
        </div>
        <hr class="border-primary">
      </div>
    </div>
    -->
    <div style="height:10px"></div>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
         <?php 
            $page = isset($_GET['page']) ? $_GET['page'] : 'my_home';
            //$page = isset($_GET['page']) ? $_GET['page'] : 'home';
            if(!file_exists($page.".php")){
                include '404.html';
            }else{
            include $page.'.php';

            }
          ?>
      </div><!--/. container-fluid -->
    </section>
    
    
    <div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title">Confirmation</h5>
      </div>
      <div class="modal-body">
        <div id="delete_content"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id='confirm' onclick="">Continue</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title"></h5>
      </div>
      <div class="modal-body">
      </div>
    <?php if(isset($_GET['page']) && $_GET['page'] == 'manage_task' || $_GET['page'] == 'new_first_task' || $_GET['page'] == 'edit_root_task'): ?>
		
	<?php else:?>
	    <div class="modal-footer">
			<button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button>
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
		 </div>
	<?php endif; ?>
      </div>
    </div>
  </div>
  <div class="modal fade" id="uni_modal_right" role='dialog'>
    <div class="modal-dialog modal-full-height  modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span class="fa fa-arrow-right"></span>
        </button>
      </div>
      <div class="modal-body">
      </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="viewer_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
              <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
              <img src="" alt="">
      </div>
    </div>
  </div>
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
  </aside>
  <!--
  <footer class="main-footer" style="background-image: url('assets/rr/bottom_back.jpg');">
    <strong>Copyright &copy; <?php echo date("Y"); ?> <a href="http://www.turretglobal.com/">turretglobal.com</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b><?php echo $_SESSION['company_name'] ?></b>
    </div>
  </footer>
  -->
</div>

<?php include 'inc/footer.php' ?>
</body>
</html>
