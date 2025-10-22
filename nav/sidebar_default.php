  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="height:58px;">
  <!--<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-image: url('assets/rr/left_nav.jpg');height:58px;">-->
    <div class="dropdown" style="text-align:center;height:57px;">
        <!--  <div class="dropdown" style="background-color:#001F40;text-align:center">
       <a href="./welcome.php"><img src="<?php echo $baseref; ?>assets/rr/logo_blue.png" style="height:52px"></a>
    <img src="assets/rr/turretglobal1.gif">--><?php //echo $_SESSION['company_name'];?>
    <a href="./welcome.php?page=home">
	<h3 class="brand-link" style="text-align:center; font-weight:bold; background-color:#001F40;">
	<?php $ccode=$_SESSION['company_session'];?>
	<?php echo $_SESSION['company_name']; ?>
	</h3>
    </div>

    <div class="sidebar pb-4 mb-4">	
      <strong>No Sidebar Available</strong>
      <div style="height: 250px"></div>
     <font color="white"> &copy; <?php echo date("Y"); ?></font> <a href="http://www.turretglobal.com/">turretglobal.com</a>
    </div>
     
  </aside>
 
  <script>
  	$(document).ready(function(){
      var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
  		var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';
      if(s!='')
        page = page+'_'+s;
  		if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
  			if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
            $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active')
  				$('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
  			}
        if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
          $('.nav-link.nav-'+page).parent().addClass('menu-open')
        }

  		}
     
  	})
  </script>