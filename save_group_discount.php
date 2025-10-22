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
		$save = "UPDATE `offer_msts` SET `group_discount`='".$_POST['group_discount']."' , 
		tax_percentage = (select `vat_percent` from tbl_vat where delete_cd='Y' order by id desc limit 1) WHERE `id`='".$_POST['id']."'";
		
		$result=mysqli_query($conn,$save);
			if($result){
			echo 1;
		}
?>