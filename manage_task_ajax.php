<?php
session_start();
include '../config/db.php';
include 'utilities/image_compresser.php';
//$q="SELECT * FROM tucon_task where id = '".$_POST['id']."'";echo $q;
if(isset($_POST['id'])){
	$qry = $conn->query("SELECT * FROM tucon_task where id = ".$_POST['id'])->fetch_array();
	foreach($qry as $k => $v){
		$k = $v;
	}
}
if(isset($_POST['weight'])){
    $weight_1=$_POST['weight'];
}
if(isset($_POST['action'])){
    $action=$_POST['action'];
}
if(isset($_POST['TaskRootId'])){
    $TaskRootId_1=$_POST['TaskRootId'];
}
if(isset($_POST['root'])){
    $root=$_POST['root'];
}

	
	if(isset($_POST['f_action'])){
    	$f_action=$_POST['f_action'];
    }
	
	if(isset($_POST['Description'])){
    	$description=$_POST['Description'];
    }
	if(isset($_POST['TaskId'])){
    	$TaskId=$_POST['TaskId'];
    }
	if(isset($_POST['status'])){
    	$status=$_POST['status'];
    }
	
	if(isset($_POST['user_ids'])){
    	$user_ids=$_POST['user_ids'];
    }
	if($user_ids==''){	}else { $cu=count($user_ids);}
	$com=$_SESSION['company_session'];
    $company=$_SESSION['company_name'];
	$today = date("d-m-Y");
	$t=date('h:i:s', time());
	$ip=$_SERVER['REMOTE_ADDR'];
	$user=$_SESSION['login_id'];
	
	if(isset($_POST['id'])){
	    $pid=$_POST['id'];
	}
	$assignedBy="SELECT TaskUser FROM tucon_task where id = '$pid'";
	$result=mysqli_query($conn,$assignedBy);
	while($rs=mysqli_fetch_array($result)){
		$masterid=$rs['0'];
	}
	$u="select concat(firstname,' ',lastname) as name from users where id='$masterid'";
	$re=mysqli_query($conn, $u);
	while($rw=mysqli_fetch_array($re)){
		$n=$rw['name'];				
	}
	
	if($f_action=='save'){
	    //check the status of job is not smaller
		$job_done = 0;
	    $check_job_done="select * from tucon_job_percent where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
	    $check_job_done_res=mysqli_query($conn,$check_job_done);
	        while($check_job_done_row=mysqli_fetch_array($check_job_done_res)){
		        $job_done=$check_job_done_row['job_done'];
	        }
		if($status<$job_done){
		    echo 3;
			exit;
	    }
	    //end of check the status of job is not smaller
	
		$sql="insert into tucon_taskproject (ProjId,rootId,TaskId, EmpId, Description, value, ip, Status, user)
		values('$pid','$root','$TaskId','$masterid','$description','$Value', '$ip','$status', '$user')";
		//var_dump($sql);
		$result=mysqli_query($conn,$sql);
		if($result){
		    $insertedId = mysqli_insert_id($conn);
		    $imageUploaded = false;
    	    $uploadImgName = null;
    		//upload image and update avatar name
    		extract($_POST);
    		if(isset($_FILES['avatar']) && $_FILES['avatar']['tmp_name'] != ''){
    		    foreach($_FILES['avatar']['name'] as $key=>$val){
    		        $inputFileName = $_FILES['avatar']['name'][$key];
    		        $uploadImgName = $fname = str_replace('.', '', microtime(true)).substr( $inputFileName, strrpos($inputFileName, '.') );
    			    //$imageUploaded = move_uploaded_file($_FILES['avatar']['tmp_name'][$key], 'assets/uploads/'. $fname);
					$file_type = $_FILES["avatar"]["type"][$key];
					$temp_name = $_FILES['avatar']['tmp_name'][$key];
					if (($file_type == "image/gif") || ($file_type == "image/jpeg") || ($file_type == "image/png") || ($file_type == "image/pjpeg"))
					{
						$imgUploadStatus = compress_image($temp_name, "uploads/" . $fname, 90);
						
					} else 
					{
						$imageUploaded = move_uploaded_file($_FILES['avatar']['tmp_name'][$key], 'uploads/'. $fname);
					}
    		    }
    		}
		    
			// insert into communication
			//$u=$_SESSION['login_id'];
			$today = date("d-m-Y");
			//echo $cu;
		    
			if(count($user_ids) > 0) {
			    foreach($user_ids as $user_id) {
			        $c_sql="insert into communication (taskProjectId,rootId, ComId,TaskId,SenderId,RecvId,dte,time,message, avatar) values ('$insertedId','$root', '$com','$TaskId','$user','$user_id','$today','$t','$description', '$uploadImgName')";
			        $c_result=mysqli_query($conn, $c_sql);
			        /*if($c_result){
			            $insert_sql = "INSERT INTO uploads(TaskId, file_name, upload_time,com_id,user, company, ip,dte) 
					    VALUES('$TaskId', '".$uploadImgName."', '".time()."','$insertedId','$uid','$com','$ip','$today')";
					    $insert_result=mysqli_query($conn, $insert_sql);
			        }*/
			    }
			}
			
			
			
			//echo'Insertion Success';
			$u=$_SESSION['login_id'];
			$today = date("d-m-Y");
			$check="select * from tucon_status where user='$u' and ProjectId='$pid' and TaskId='$TaskId'";
			//var_dump($check);
			$result_check=mysqli_query($conn,$check);
			$num_row = mysqli_num_rows($result_check);
			if($num_row){
				$update="update tucon_status set StatusName='$status' where user='$u' and ProjectId='$pid' and TaskId='$TaskId'";
				$result=mysqli_query($conn,$update);
			}else{
				$insert="insert into tucon_status (ProjectId,TaskId,StatusName,StatusWeight,StatusValue,dte,ip,user)
				values('$pid','$TaskId','$status','$weight','$Value','$today','$ip','$user');";
				$result=mysqli_query($conn,$insert);
			}
			//Job Percent insert
			$job_weight=$weight*1;
			$job_status=$status*1;
			$total_task_1=$job_weight*$job_status/100;
			$check_job_percent="select * from tucon_job_percent where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
			//var_dump($check_job_percent);
			$check_job_percent_re=mysqli_query($conn,$check_job_percent);
			$num_rows = mysqli_num_rows($check_job_percent_re);
			if($num_rows){
				$update_1="update tucon_job_percent set job_done='$status', total_job_done='$total_task_1'  where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
				$result_1=mysqli_query($conn,$update_1);
			}else{
				$insert_1="insert into tucon_job_percent (TaskRootId, TaskId, job_done, total_job_done, user, ip, dte)
				values('$TaskRootId_1','$TaskId','$status','$total_task_1','$user','$ip','$today')";
				//var_dump($insert_1);
				$result=mysqli_query($conn,$insert_1);
			}
			if($status=='100')
			{
				$query="update tucon_task set delete_cd=1 where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
				$result=mysqli_query($conn,$query);
			}
			
			echo 1;
			exit;
			//End Job Percent insert
			?>
			<?php
			//}
		} else {
		    echo 2;
			exit;
		}
	}
	?>
