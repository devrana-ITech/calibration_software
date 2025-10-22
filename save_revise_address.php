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
		//$save = "INSERT INTO tbl_crm set $data";
		$save = "UPDATE `offer_msts` SET `offer_address`='".$_POST['offer_address']."'  WHERE `id`='".$_POST['id']."'";
		
		$result=mysqli_query($conn,$save);
			if($result){
			echo 1;
		}
?>