
<?php
    include('config/db.php') ;
    if(isset($_POST['id'])){
    	$uid=$_POST['id'];
    }
    
    $sql="INSERT INTO work_order(order_no, customer_id, order_recv, price, issue_date, due_date, status, offer_id,receipt_no, ip, user, delete_cd, created_at, updated_at)
    SELECT id,customer_id, order_recv, price, issue_date, due_date, 'New', offer_id,concat(receipt_no,offer_id), ip, user, delete_cd, created_at, updated_at FROM offer_msts 
    WHERE id='$uid'";
    $result=mysqli_query($conn,$sql);
    
   /* john work on inserting work order child data  august 2 2024 */
   
     $sql2="INSERT INTO `work_order_chd`( `customer_id`, `order_mst_id`, `offer_chd_id`, `service_id`, `group_id`, `eq_uuc`,  `approved_status`, `offer_id`, `seq_ref`,`issue_date`,`due_date`,`order_recv`,`receipt_no`) 
    SELECT  `customer_id`, `main_offer_id`, id, 0 as n_service_id, `eq_uuc` as group_id,  `eq_uuc`, 'New'  as spp_std, `main_offer_id`, `seq`,`issue_date`,`due_date`,`order_recv`,`receipt_no` FROM `offer_chd_to_work_order_chd_data_v1` where `main_offer_id` ='$uid'";
    
    $result2=mysqli_query($conn,$sql2);

   /* end of john's work on inserting work order child data  august 2 2024 */    
   
    /* john work on inserting assosiated equipments data  august 3 2024 * revised on 2nd Sep 2024 */
   
    $sql3="INSERT INTO `equipment`(`customer_id`, `eq_id`, `eq_name`, `reference_code`,`seq_ref`,`eq_group_id`,`eq_type`,`delete_cd`) 
    SELECT woc.`customer_id`,concat(DATE_FORMAT(now(), '%d%m%Y'),eg.id,woc.id) as eq_id,eg.group_name as eq_name,  woc.id, woc.seq_ref,
    woc.`group_id` as group_id,'UUC'as eq_type, 'N' FROM work_order_chd woc, `equipment_group` eg where eg.id=woc.group_id AND woc.`offer_id`='$uid' group by woc.seq_ref";
    $result3=mysqli_query($conn,$sql3);
    
     //echo $sql3;

   /* end of john's work on inserting equipments data  august 3 2024 */
   
  /* john work on updating work order child table to give the right  data  august 3 2024*/
   
    $sql4="UPDATE work_order_chd wo JOIN equipment eq ON wo.seq_ref = eq.seq_ref SET wo.eq_uuc = eq.id where wo.offer_id ='$uid'";
    $result4=mysqli_query($conn,$sql4);
    
    //echo $sql4;


   /* end of john's work on updating work order child table to give the right  data data  august 3 2024 */
   
   

   /*  important..but not executed 
   $i=0;
            for ($i = 0; $i < $counts; $i++) {
            $sql1="INSERT INTO `work_order_chd`( `customer_id`, `order_mst_id`, `offer_chd_id`, `service_id`) 
                    SELECT customer_id,offer_id,id,service_id FROM offer_chd WHERE offer_id='143' AND id=62";
            $result1=mysqli_query($conn,$sql1);
        }
   */
    
    
    if($result){
        $up_offer_msts="UPDATE offer_msts SET status='transfer' where offer_id='$uid'";
        $result_1=mysqli_query($conn,$up_offer_msts);
    }
    
    
    if($result_1){
		    echo 1;
			exit;
		}
	
    
    
    /*$child="INSERT INTO `work_order_chd`(`offer_chd_id`, `customer_id`, `order_mst_id`,  `issue_date`, `due_date`, `order_recv`, `provided_by`, `provided_by_mobile`, 
		   `group_id`, `calibrated_by`, `reviewed_by`, `approved_by`, `assign_to`, `assign_by`, `assign_date`, `trial_repeat`, `approved_status`, `unit`, `price`, 
		   `offer_id`, `qty`, `ip`, `user`, `delete_cd`, `created_at`, `updated_at`,`service_id`,`eq_uuc`,`eq_standard`,`certificate`,`receipt_no`,`approved_user`, 
		   `approved_ip`,`approved_at`) SELECT  `id`,`customer_id`, `offer_id`,  `issue_date`, `due_date`, `order_recv`, `provided_by`, `provided_by_mobile`, `eq_uuc`, 
		   `calibrated_by`, `reviewed_by`, `approved_by`, `assign_to`, `assign_by`, `assign_date`, `trial_repeat`, 'New', `unit`, `price`,  `offer_id`, `qty`, `ip`,
		   `user`, `delete_cd`, `created_at`, `updated_at`,0,0, 0,0,0,0,0,0 FROM `offer_chd` WHERE `offer_id`='$uid'"; 
		   $child_result=mysqli_query($conn,$child); 
		   echo $chid;
	*/
	
		
    
    
    /*
    $customer_id=$_POST['customer_id'];
    $price=$_POST['price'];
    $order_recv=$_POST['order_recv'];
    	
	   //echo $uid;exit;
	   foreach($price as $index => $prices)
        {
            $s_price=$prices;
            $s_customer_id=$customer_id;
            $s_order_recv=$order_recv;
            // $s_otherfiled = $empid[$index];
    
            $query = "INSERT INTO `work_order`( `customer_id`, `order_recv`, `price`)
            VALUES 
            ('$s_customer_id','$s_order_recv','$s_price')";
            $query_run = mysqli_query($conn, $query);
            var_dump($query);
        }
		/*if(($uid) > 0) {
		    foreach($uid as $id) {
        		$sql="INSERT INTO `work_order`( `customer_id`, `order_recv`, `price`, `issue_date`, `due_date`, `status`, `offer_id`, `ip`, `user`, `created_at`)
        		VALUES 
        		('".$_POST['customer_id']."','".$_POST['order_recv']."','".$price']."','".$_POST['issue_date']."','".$_POST['due_date']."','".$_POST['status']."','".$_POST['offer_id']."','".$_POST['ip']."','".$_POST['user']."','".$_POST['created_at']."')";
        		$result=mysqli_query($conn,$sql);
		    }
		}
        */		
		//var_dump($query);exit;
		
		//
?>