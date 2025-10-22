<?php
include('config/db.php') ;
$id=$_POST['id'];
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
	$d="DELETE FROM work_order_chd where id = '$id'";  //echo $d;
	$res=mysqli_query($conn,$d);
	
	if($res){
	    echo 1;
	    exit;
	}
?>
 