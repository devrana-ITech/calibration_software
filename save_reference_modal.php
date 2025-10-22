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
	    //$sid=$_POST['service_id'];
	    //$sql="SELECT s.worksheet_ref , w.ws_no
                //from service s, work_sheet w
                //where s.worksheet_ref= w.id AND s.id='$sid'"; //echo $sql;
	    //$res=mysqli_query($conn,$sql);
	    //while($row=mysqli_fetch_array($res)){
	           //$wr=$row['worksheet_ref']; 
	           //$wn=$row['ws_no']; 
	     //}
	    //$data .= ", worksheet_ref = '$wr' ";
	    //$data .= ", worksheet_name = '$wn' ";
	    //$calibrated_by=$_POST['assign_to'];
	    //$data .= ", calibrated_by = '$calibrated_by' ";
	    
		$save = "INSERT into master_reference_data set $data";  //echo $save;
		$result=mysqli_query($conn,$save);
			if($result){
			echo 1;
		}
?>