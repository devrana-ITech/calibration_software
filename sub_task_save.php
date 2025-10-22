<?php
include '../config/db.php';
include 'utilities/image_compresser.php';
if(isset($_POST['id'])){
    $id=$_POST['id'];
}
if(isset($_POST['TaskId'])){
    $TaskId=$_POST['TaskId'];
}
if(isset($_POST['ParentTaskId'])){
    $ParentTaskId=$_POST['ParentTaskId'];
}
if(isset($_POST['TaskRootId'])){
    $TaskRootId_1=$_POST['TaskRootId'];
}
if(isset($_POST['weight_1'])){
    $weight_1=$_POST['weight_1'];
}
if(isset($_POST['value'])){
    $value=$_POST['value'];
}
if(isset($_POST['weight'])){
    $weight=$_POST['weight'];
}
if(isset($_POST['dte'])){
    $dte=$_POST['dte'];
}
if(isset($_POST['TaskUser'])){
    $TaskUser=$_POST['TaskUser'];
}
if(isset($_POST['company'])){
    $company=$_POST['company'];
}
if(isset($_POST['Company_Code'])){
    $cc=$_POST['Company_Code'];
}
if(isset($_POST['ProjectName'])){
    $ProjectName=addslashes($_POST['ProjectName']);
}
if(isset($_POST['StartDate'])){
    $StartDate=$_POST['StartDate'];
}
if(isset($_POST['EndDate'])){
    $EndDate=$_POST['EndDate'];
}
if(isset($_POST['Description'])){
    $Description=addslashes($_POST['Description']);
}
if(isset($_POST['user_ids'])){
    $user_ids=$_POST['user_ids'];
}
if(isset($_POST['ip'])){
    $ip=$_POST['ip'];
}

if(isset($_POST['MasterKey'])){
    $MasterKey=$_POST['MasterKey'];
}
if(isset($_POST['record'])){
    $record=$_POST['record'];
}
//echo $weight_1;echo'm'; echo $weight;

//echo 'SUB TASK SAVE';

?>
<?php
	$sql="select weight from tucon_task where TaskId='$ParentTaskId'";
	$res=mysqli_query($conn,$sql);
	while($rw=mysqli_fetch_array($res)){
		$wweight=$rw[0];
	}
	$rootWeight=$wweight*$weight_1/100;
	//echo $weight;
	//$backweight=$weight-$rootWeight;
	//echo $rootWeight;
	//exit;
?>
<?php
	$imageNamesAr = array();
		
		if(isset($_FILES['avatar']) && $_FILES['avatar']['tmp_name'] != ''){
			foreach($_FILES['avatar']['name'] as $key=>$val){
				$inputFileName = $_FILES['avatar']['name'][$key];
				$uploadImgName = $fname = str_replace('.', '', microtime(true)).substr( $inputFileName, strrpos($inputFileName, '.') );
				//array_push($imgs, $uploadImgName);
				$file_type = $_FILES["avatar"]["type"][$key];
				$temp_name = $_FILES['avatar']['tmp_name'][$key];
				if (($file_type == "image/gif") || ($file_type == "image/jpeg") || ($file_type == "image/png") || ($file_type == "image/pjpeg"))
				{
					$imgUploadStatus = compress_image($temp_name, "uploads/" . $fname, 90);
					
				} else 
				{
					$imgUploadStatus = move_uploaded_file($_FILES['avatar']['tmp_name'][$key], 'uploads/'. $fname);
				}
				
				if($imgUploadStatus){
					array_push($imageNamesAr, $fname);
				}
			}
		}

	$query="INSERT INTO tucon_task(TaskRootId, TaskId, ParentTaskId, Description, weight, weight_1, Value, StartDate, EndDate, user_ids, ip, flag, TaskUser, dte, ProjectName, company,Company_Code, store, district,record) 
	VALUES ('$TaskRootId_1','$TaskId','$ParentTaskId','$Description','$rootWeight','$weight_1','$value','$StartDate','$EndDate','$user_ids','$ip','1','$TaskUser','$dte','$ProjectName','$company','$cc','','','$record')";
	$result=mysqli_query($conn,$query);
	$finalStatus = 0;
	if($result){
		//check child
	    $queryChildWghtTtl = "SELECT SUM(IFNULL(weight_1, 0)) as totalWeight FROM tucon_task where ParentTaskId='$ParentTaskId'";
	    $resultChildWghtTtl=mysqli_query($conn, $queryChildWghtTtl);
	    
	    $totalWeigt = 0;
	    if(mysqli_num_rows($resultChildWghtTtl) > 0){
	        $rowChildWghtTtl = mysqli_fetch_assoc($resultChildWghtTtl);
	        $totalWeigt = $rowChildWghtTtl['totalWeight'];
	    }
	    
	    //update task flag
	    if($totalWeigt == 100){
	        $update="UPDATE tucon_task set flag=3 where TaskId='$ParentTaskId'";
		    $res_update=mysqli_query($conn,$update);
	    } else {
	        $update="UPDATE tucon_task set flag=2 where TaskId='$ParentTaskId'";
		    $res_update=mysqli_query($conn,$update);
	    }
		// upload image
		$ip=$_SERVER['REMOTE_ADDR'];
			$today=date('h:i:s', time());
			$com=$_POST['company'];
			$uid=$_POST['TaskUser'];
			foreach($imageNamesAr as $key => $fileName){
				$insert_sql = "INSERT INTO tucon_uploads(TaskId, file_name, upload_time,com_id,user, company, ip,dte) 
				VALUES('".$_POST['TaskId']."', '".$fileName."', '".time()."','101','$uid','$com','$ip','$today')";
				//$this->db->query($insert_sql);
				$res_insert=mysqli_query($conn,$insert_sql);
			}
			
			$finalStatus = 1;
	}
	//echo $insert_sql;
	echo 1;
	//echo $finalStatus;
	//exit;
	//var_dump($query);echo'<br>';
	//var_dump($update);
	
?>
