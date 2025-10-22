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
		//echo $data; //exit;
		//if(empty($id)){
			//$save = "INSERT INTO std_cal_msts set $data";
		//}else{
		    $save="UPDATE std_cal_msts set $data where id = $id";
		//}
		//echo $save;
		$result=mysqli_query($conn,$save);
			if($result){
			echo 1;
		}
?>
