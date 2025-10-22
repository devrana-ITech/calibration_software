  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-image: url('assets/rr/left_nav.jpg');height:58px;">
    <div class="dropdown" style="text-align:center;height:57px;">
        <!--  <div class="dropdown" style="background-color:#001F40;text-align:center">
       <a href="./welcome.php"><img src="<?php echo $baseref; ?>assets/rr/logo_blue.png" style="height:52px"></a>
    <img src="assets/rr/turretglobal1.gif">--><?php //echo $_SESSION['company_name'];?>
	<h3 class="brand-link" style="text-align:center; font-weight:bold; background-color:#001F40;">
	<?php $ccode=$_SESSION['company_session'];?>
	<?php echo $_SESSION['company_name'];?>
	</h3>
    </div>

    <div class="sidebar pb-4 mb-4">	
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="#" class="nav-link nav-edit_user">
              <i class="nav-icon fa fa-bars"></i>
              <p>
                Tucal Menu
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_services" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Service</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_industries" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Industry</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_depertments" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Department</p>
                </a>
              </li>
            </ul>

            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_users" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Employee</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_customers" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Customer</p>
                </a>
              </li>
            </ul>
            
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_equipments" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Standard Instrument</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Work-Order Management</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order_chd" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Work Orde CHD</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_raw_data" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Raw Data</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=tracability_statement" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Tracability Statement</p>
                </a>
              </li>
            </ul>
            
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=dash_project" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Project Management</p>
                </a>
              </li>
            </ul>
            
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_projects" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Project</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_lands" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Land</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_land_aquisition" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Land Aquisition</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_plans" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Plan</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_properties" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Property</p>
                </a>
              </li>
            </ul>
             <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_customers" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Customer</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_banks" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Bank</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_property_sales" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Property Sales</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_account_head" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Account Heads</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_expense_booking" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Expense Booking</p>
                </a>
              </li>
            </ul>
            
            
          </li>
          
         </ul>
      </nav>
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