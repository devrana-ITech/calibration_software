  <aside class="main-sidebar sidebar-dark-primary elevation-4" style="height:58px;background-color:#052343">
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
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
           <?php if($_SESSION['role_id'] == 4 || $_SESSION['role_id'] == 2 || $_SESSION['role_id'] == 1): ?>
           <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-cog"></i>
              <p>
               Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php if($_SESSION['role_id'] != 4): ?><!--it was 3 -->
              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_depertments" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Department</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_roles" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Role Mgt.</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_users" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Employee</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_equipment_groups" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-object-group nav-icon"></i>
                  <p>Equipment Group</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_eq_unit" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Equipment Unit</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_report_template" class="nav-link nav-user_list tree-item">
                  <i class="far fa-handshake nav-icon"></i>
                  <p>Report Template</p>
                </a>
              </li> 
              <!--
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_industries" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Industry</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_customers" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Customer</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_worksheets" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Work Sheet</p>
                </a>
              </li>
              -->
            <?php endif; ?>
              </ul>
            </li>
            <?php endif ;?>
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-snowflake"></i>
              <p>
               Services/Parameters Mgt.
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
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_worksheet_formulas" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>WorkSheet Formula</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_worksheets" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Work Sheet</p>
                </a>
              </li>
              </ul>
            </li>
            
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-mountain"></i>
              <p>
               Master (std.) Mgt.
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_equipments" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p> Standard/Master</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_details_equipments_all" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p> Standard Equipments - All</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_details_equipments" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p> Standard Equipment - Calibrated</p>
                </a>
              </li>
              <!--
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_standard_calibration" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Std/Master Calibration Details</p>
                </a>
              </li>
              -->
              </ul>
            </li>
            
            <!-- =====  Start of Customer  ===  -->
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-users"></i>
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
              <!--
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_crm" class="nav-link nav-user_list tree-item">
                  <i class="far fa-handshake nav-icon"></i>
                  <p>CRM</p>
                </a>
              </li>
              -->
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
            
           <!-- ==== end of commercial-->
            
            
           <!-- =====  Start of Commercial ===  -->
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-business-time"></i>
              <!--<i class="fa fa-fw fa-user nav-icon"></i>-->
              <p>
               Commercial
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
<!--              <li class="nav-item">
                <a href="./welcome.php?page=create_work_order" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-fw fa-user nav-icon"></i>
                  <p> Offer Entry</p>
                </a>
              </li>
-->
              <li class="nav-item">
                <a href="./welcome.php?page=create_offer" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-plus-square nav-icon"></i>
                  <p> Offer Entry (General)</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_offer" class="nav-link nav-user_list tree-item">
                  <i class="fas fa-tasks nav-icon"></i>
                  <p> Offer List  (General)</p>
                </a>
              </li>
              
              <!--
              <li class="nav-item">
                <a href="./welcome.php?page=create_order_master_details_offer_group" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-fw fa-user nav-icon"></i>
                  <p> Offer Entry (General)</p>
                </a>
              </li>
              -->
<!--              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order_new" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Draft Offers</p>
                </a>
              </li>
           
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order_commercial" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Offer to Technician</p>
                </a>
              </li>
-->                
              </ul>
            </li>
          
           <!-- ==== end of commercial-->
            
         
             <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-campground"></i>
              <p>
               Calibration 
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php //if($_SESSION['role_id'] != 4): ?><!--it was 3 -->
<!--
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Order by john</p>
                </a>
              </li>
-->
              <!--<li class="nav-item">
                <a href="./welcome.php?page=list_of_calibration_reading" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Reading Entry full</p>
                </a>
              </li>
              
              -->
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order_chd_reading_pre" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Reading Entry</p>
                </a>
              </li>
<!--
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order_all_group" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Reading Entry Group</p>
                </a>
              </li>
-->              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_work_order_chd" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Report on Review</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_report_approval" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Waiting for Approval</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./welcome.php?page=list_of_approved_report" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Final Report</p>
                </a>
              </li>
            <?php //endif; ?>
              </ul>
            </li>
            
            
            
            
            
            <?php if($_SESSION['role_id'] == 5 ): ?>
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
                <a href="./welcome.php?page=list_of_raw_data" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Calibration Entry</p>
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
            <!-- 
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
                  <p>Work Orde MST</p>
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
            -->
            
            <!--
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./welcome.php?page=dash_project" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Project Mgt</p>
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
            -->
            <?php endif ?>
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>
              Archive
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php if($_SESSION['role_id'] != 4): ?><!--it was 3 -->
              <li class="nav-item">
                <a href="./welcome.php?page=report&action=p" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Report</p>
                </a>
              </li>
               <li class="nav-item">
                <a href="./welcome.php?page=list_of_report_approval_reviewed_open" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Waiting for Approval</p>
                </a>
              </li>
<!--              
              <li class="nav-item"><li class="nav-item">
               <a href="./welcome.php?page=list_of_work_order_all" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>All Work Orders</p>
                </a>
              </li>
-->
                <?php endif; ?>
              </ul>
            </li>
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fa fa-envelope"></i>
              <p>
              Email
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php if($_SESSION['role_id'] != 4): ?><!--it was 3 -->
              <li class="nav-item">
                <a href="./welcome.php?page=email_sending" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Email Sending</p>
                </a>
              </li>
                <?php endif; ?>
              </ul>
            </li>
            
            <li class="nav-item">
            <a href="#" class="nav-link nav-edit_project nav-view_project">
              <i class="nav-icon fas fa-square-root-alt"></i>
              <p>
              Formula
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <?php if($_SESSION['role_id'] != 4): ?><!--it was 3 -->
              <li class="nav-item">
                <a href="./welcome.php?page=data" class="nav-link nav-user_list tree-item">
                  <i class="fa fa-list nav-icon"></i>
                  <p>Show Data</p>
                </a>
              </li>
                <?php endif; ?>
              </ul>
            </li>
          </li>
          
         </ul>
      </nav>
    
      <div class="fixed-element">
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