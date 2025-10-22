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
		$on=$_POST['order_no'];
		$uuc=$_POST['uuc_e_id'];
		//echo $_POST['id'];
		//echo $data; //exit;
		$save = "UPDATE std_cal_chds_new set $data where `id`='".$_POST['id']."'";
		//echo $save;
		$result=mysqli_query($conn,$save);
			if($result){
			//echo 1;
			header("Location: ./welcome.php?page=calibration_reading_standardCOPY&id=$on&cusID=100&eqid=$uuc&r=c");
            exit;
		}
?>