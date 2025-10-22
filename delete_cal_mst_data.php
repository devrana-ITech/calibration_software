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
	$d="DELETE FROM std_cal_chds_new where id = '".$_GET['id']."'"; 
	$res=mysqli_query($conn,$d);
	$on=$_GET['order_no'];
	$uuc=$_GET['eqid'];
	
		$result=mysqli_query($conn,$save);
			if($result){
			//echo 1;
			header("Location: ./welcome.php?page=calibration_reading_standardCOPY&id=$on&cusID=100&eqid=$uuc&r=c");
            exit;
		}
	//if($res){
?>
       <!--<script>window.location.href='./welcome.php?page=calibration_reading_child_new_working&woc_id=<?php echo $woc_id ?>&order_id=<?php echo $order_id ?>&uuc=<?php echo $uuc ?>&cid=<?php echo $cid ?>'</script>";-->
