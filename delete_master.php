<?php
include('config/db.php') ;
$woc_id=$_GET['woc_id'];
$order_id=$_GET['order_id'];
$cid=$_GET['cid'];
$uuc=$_GET['uuc'];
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
	$d="DELETE FROM master_reference_data where id = '".$_GET['id']."'"; 
	$res=mysqli_query($conn,$d);
	
	if($res){
?>
       <script>window.location.href='./welcome.php?page=calibration_reading_child_new_working&woc_id=<?php echo $woc_id ?>&order_id=<?php echo $order_id ?>&uuc=<?php echo $uuc ?>&cid=<?php echo $cid ?>'</script>";
<?php
    }
	
?>