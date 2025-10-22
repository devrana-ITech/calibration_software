
<?php
    include('config/db.php') ;
    if(isset($_GET['id'])){
    	$uid=$_GET['id'];
    }
    
   // echo $uid;
    //echo "/";
    // offer id as id1
    if(isset($_GET['id1'])){
    	$uid1=$_GET['id1'];
    	
    } 
    
    //echo $uid1;
    //exit;
   
    $sql="INSERT INTO `offer_msts`( `order_no`, `customer_id`, `order_recv`, `price`, `issue_date`, `due_date`, `status`, `offer_id`, `receipt_no`,
    `ip`, `user`, `delete_cd`, `created_at`, `updated_at`, `try`,`revision_no`, `currency`, `offer_header`, `offer_footer`,`unit_discount_percent`,`group_discount`) SELECT `order_no`, `customer_id`, `order_recv`, `price`, `issue_date`, 
    `due_date`, `status`, `offer_id`, `receipt_no`, `ip`, `user`, `delete_cd`, `created_at`, `updated_at`, `try`, 
    (`revision_no`+1) as new_rev, `currency`, `offer_header`, `offer_footer`,`unit_discount_percent`, `group_discount`
    FROM `offer_msts` WHERE `id`='$uid'";
    $result=mysqli_query($conn,$sql);
    //echo $sql;
    //echo '<br>';
   /* john work on inserting work order child data  august 2 2024 */
   
    $sql2="INSERT INTO `offer_chd`( `customer_id`, `order_mst_id`, `service_id`, `issue_date`, `due_date`, `order_recv`, `provided_by`, `provided_by_mobile`, 
    `eq_uuc`, `eq_standard`, `calibrated_by`, `reviewed_by`, `approved_by`, `assign_to`, `assign_by`, `assign_date`, `trial_repeat`, `approved_status`,
    `work_status`, `contidion_on_rept`, `environmental_details`, `relative_humidity`, `relative_humidity_unit`, `temperature`, `temperature_unit`, 
    `location`, `certificate`, `receipt_no`, `std_unit`, `uuc_unit`, `resolution`, `range1`, `unit_price`, `unit_tax`, `unit_discount`, `price`, `unit_discount_percent`,
    `qty`, `tax`,`discount`,`offer_id`,`main_offer_id`, `revision_no`, `ip`, `user`, `delete_cd`, `created_at`, `updated_at`,`group_discount_child`,`currency`,`remarks`) 
    
    SELECT  `customer_id`, `order_mst_id`, `service_id`, `issue_date`, `due_date`, `order_recv`, `provided_by`, `provided_by_mobile`, `eq_uuc`, `eq_standard`,
    `calibrated_by`, `reviewed_by`, `approved_by`, `assign_to`, `assign_by`, `assign_date`, `trial_repeat`, `approved_status`, `work_status`, `contidion_on_rept`,
    `environmental_details`, `relative_humidity`, `relative_humidity_unit`, `temperature`, `temperature_unit`, `location`, `certificate`, `receipt_no`, 
    `std_unit`, `uuc_unit`, `resolution`, `range1`, `unit_price`,`unit_tax`, `unit_discount`, `price`,`unit_discount_percent`, `qty`,`tax`,`discount`, `offer_id`,
    (SELECT max(id) from offer_msts where offer_id = '$uid1'), 
    (SELECT MAX(`revision_no`) from offer_msts WHERE `id`=(SELECT max(id) from offer_msts where offer_id = '$uid1') ), `ip`, `user`,
    `delete_cd`, `created_at`, `updated_at`,`group_discount_child`, `currency`, `remarks`  
    FROM `offer_chd` WHERE `main_offer_id` ='$uid'";
    //echo $sql2;
    
    $result2=mysqli_query($conn,$sql2);
    //exit;
  
    
    
    if($result2){
		    //echo 1;
		    echo "<script>window.location.href='./welcome.php?page=list_of_offer_revise&id=$uid1'</script>";
			exit;
		}
	
    
   ?>