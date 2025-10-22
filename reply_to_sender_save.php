<?php 
include('config/db_connect.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM users where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<?php
if(isset($_GET['MasterKey'])){
    	$MasterKey=$_GET['MasterKey'];
    }
if(isset($_GET['f_action'])){
    	$f_action=$_GET['f_action'];
    }
if(isset($_GET['reply'])){
    	$reply=$_GET['reply'];
    }
//echo $MasterKey;
$sql="SELECT * from communication where id='$MasterKey'";
	//var_dump($sql_1);
	$res_1=mysqli_query($conn,$sql);
		while($row_1=mysqli_fetch_array($res_1)){
			$id=$row_1['id'];
			$comp=$row_1['ComId'];
			$TaskId=$row_1['TaskId'];
			$SenderId=$row_1['SenderId'];
			$RecvId=$row_1['RecvId'];
			$dte=$row_1['dte'];
			$message=$row_1['message'];
		}

if($f_action=='save'){	
	//image upload
	function GetImageExtension($imagetype)
    {
       if(empty($imagetype)) return false;       
       switch($imagetype)
       {
           case 'application/doc': return '.doc';
           case 'application/docx': return '.docx';
           case 'application/pdf': return '.pdf';
           case 'application/txt': return '.txt';
           case 'image/gif': return '.gif';
           case 'image/jpeg': return '.jpg';
           case 'image/png': return '.png';
           default: return false;
       }       
    }
	$file_name=$_FILES["uploadedimage"]["name"];
    $temp_name=$_FILES["uploadedimage"]["tmp_name"];
    $imgtype=$_FILES["uploadedimage"]["type"];
    $ext= GetImageExtension($imgtype);
    $imagename=date("dmY").time().$ext;
    $target_path = "uploads/".$imagename;
	if(move_uploaded_file($temp_name, $target_path)) {	
	// end of image upload
	
	$today = date("d-m-Y");
	$t=date('h:i:s', time());
	$query="INSERT INTO communication(ComId, TaskId, SenderId, RecvId, dte, time, message, status, avatar) 
	VALUES ('$comp','$TaskId','$RecvId','$SenderId','$today','$t','$reply','0','$target_path')";
	//var_dump($query);
	//exit;
		$result=mysqli_query($conn,$query);	
		if($result){
			$update="update communication set status='1' where id='$MasterKey'";
			//var_dump($update);
			$res_update=mysqli_query($conn,$update);
			echo " <script> window.location='./welcome.php?page=reply_to_sender&f_action=007&MasterKey=".$MasterKey."' </script> ";
		}
	}
}
?>
<div class="container-fluid">
	<div id="msg"></div>
	<div class="row">
		<div class="col-md-12">	
	<?php
		if($f_action=='007'){
			echo'<h3>Message Sending Successfull!!!</h3>';
		}
	?>
		</div>
	</div>
	
</div>
