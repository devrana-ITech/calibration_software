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
	$d="DELETE FROM raw_data_t where id = '".$_GET['id']."'"; //echo $d;
	$res=mysqli_query($conn,$d);
	//$on=$_GET['order_no'];
	//$uuc=$_GET['eqid'];
	$mid=$_GET['mid'];
	
			if($res){
			//echo 1;
			header("Location: ./welcome.php?page=show_raw_data&id=$mid");
            exit;
		}
	//if($res){
?>
       <!--<script>window.location.href='./welcome.php?page=calibration_reading_child_new_working&woc_id=<?php echo $woc_id ?>&order_id=<?php echo $order_id ?>&uuc=<?php echo $uuc ?>&cid=<?php echo $cid ?>'</script>";-->
