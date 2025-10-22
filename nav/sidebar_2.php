  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-image: url('assets/rr/left_nav.jpg');height:58px;">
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
    
    <p style="text-align: center; color:white; font-weight: 900 " > --- Commercial Menu --- </p>	
    
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">


            <! ==== service parameters ====== -->
            
             <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>
               Services/Parameters
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_services" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Services / Parameters</p>
                </a>
              </li>
              
              </ul>
            </li>

            
            <!-- =====  Start of Customer  ===  -->
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-layer-group"></i>
              <!--<i class="fa fa-fw fa-user nav-icon"></i>-->
              <p>
               Customer
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_industries" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Industry</p>
                </a>
              </li>
              
              
              <li class="nav-item">
                <a href="./welcome.php?page=create_customer" class="nav-link nav-user_list tree-item">
                  <!-- <i class="fa fa-fw fa-user nav-icon"></i> -->
                  <i class="far fa-address-card nav-icon"></i>
                  <p> Customer Entry</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_customers" class="nav-link nav-user_list tree-item">
                  <!-- <i class="fa fa-fw fa-user nav-icon"></i> -->
                  <i class="far fa-address-card nav-icon"></i>
                  <p> Customer List</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="./welcome.php?page=crm_workshop" class="nav-link nav-user_list tree-item">
                  <i class="far fa-handshake nav-icon"></i>
                  <p>CRM - New</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=crm_workshop_regular" class="nav-link nav-user_list tree-item">
                  <i class="far fa-handshake nav-icon"></i>
                  <p>CRM - Regular</p>
                </a>
              </li>  
              
              </ul>
            </li>
            
           <!-- ==== end of customer-->
            
            
           <!-- =====  Start of Commercial ===  -->
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-layer-group"></i>
              <!--<i class="fa fa-fw fa-user nav-icon"></i>-->
              <p>
               Commercial
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="./welcome.php?page=create_offer" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-fw fa-user nav-icon"></i>
                  <p> Offer Entry (General)</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_offer" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-fw fa-user nav-icon"></i>
                  <p> Offer List  (General)</p>
                </a>
              </li>
              
          
              </ul>
            </li>
          
           <!-- ==== end of commercial-->


          </li>
          
         </ul>
      </nav>
      <div style="height: 230px"></div>
         <div style="text-align:center">
        <font color="white"> &copy; <?php echo date("Y"); ?></font> <a href="http://www.turretglobal.com/">turretglobal.com</a><br>
        <font color="white">Cell : +880 1301439486</font>
      </div>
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