<?php
include('config/db.php') ;
extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		//echo $data; exit;
		$order_id=$_POST['order_mst_id'];
		$uuc=$_POST['eq_uuc'];
		$cid=$_POST['customer_id'];
	    $sid=$_POST['service_id'];
	    $sql="SELECT s.worksheet_ref , w.ws_no
                from service s, work_sheet w
                where s.worksheet_ref= w.id AND s.id='$sid'"; //echo $sql;
	    $res=mysqli_query($conn,$sql);
	    while($row=mysqli_fetch_array($res)){
	           $wr=$row['worksheet_ref']; 
	           $wn=$row['ws_no']; 
	     }
	    $data .= ", worksheet_ref = '$wr' ";
	    $data .= ", worksheet_name = '$wn' ";
	    $calibrated_by=$_POST['assign_to'];
	    $data .= ", calibrated_by = '$calibrated_by' ";
	    //echo $data;
		$save = "INSERT into work_order_chd set $data"; //echo $save;
		$result=mysqli_query($conn,$save);
		$woc_id = mysqli_insert_id($conn);
			if($result){
			echo 1;
			exit;
			}
		?>
		<?php
		/*
        		$response = [
                'success' => true,
                'woc_id' => $woc_id,
                'order_id' => $order_id,
                'uuc' => $uuc,
                'cid' => $cid
            ];
        
            // Return JSON response
            header('Content-Type: application/json');
            echo json_encode($response);
            exit();
            */
        ?>
