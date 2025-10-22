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
		$w=$_POST['order_child_no'];
		//echo $_POST['id'];
		//echo $data; exit;
		$save = "UPDATE  raw_data_t set $data where `id`='".$_POST['id']."'";
		//echo $save;
		$result=mysqli_query($conn,$save);
			if($result){
			//echo 1;
			header("Location: ./welcome.php?page=show_raw_data&id=$w");
            exit;
		}
?>