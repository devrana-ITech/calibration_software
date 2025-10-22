<?php 
include('../config/db.php');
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
$update="update communication set status='1' where id='$MasterKey'";
$res_update=mysqli_query($conn,$update);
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
			$avatar=$row_1['avatar'];
		}
?>
<?php
	$sql="select concat(firstname,' ',lastname) as name from users where id='$RecvId'";
	$user_result=mysqli_query($conn,$sql);
	while($user_row=mysqli_fetch_array($user_result)){
		$receiver=$user_row[0];
	}
	$sql_1="select concat(firstname,' ',lastname) as name_1 from users where id='$SenderId'";
	$user_result_1=mysqli_query($conn,$sql_1);
	while($user_row_1=mysqli_fetch_array($user_result_1)){
		$sender=$user_row_1[0];
	}
?>
<div class="container-fluid">
	<div id="msg"></div>
	
	<div class="row">
		<div class="col-md-12">	
		Receiver: <?php echo $receiver; ?><br>
		<small>Sender: <?php echo $sender; ?></small><br>
		<small>Date: <?php echo $dte; ?></small><hr>
		Message:<hr>
		<?php echo $message; ?>
		<hr>
		<?php 
			if($avatar==''){ 
		?>
			<img src="<?php	echo $baseref; ?>demo_tucon/uploads/common.png" style="height:50%; width:60%; border-radius:0% 0%">
		<?php
			}else{
		?>
			<img src="<?php	echo $baseref; ?>demo_tucon/uploads/<?php echo $avatar; ?>" style="height:50%; width:60%; border-radius:0% 0%">
		<?php } ?>
		
		<hr>
		<a href="./welcome.php?page=reply_sender&replyto=<?php echo $SenderId; ?>&MasterKey=<?php echo $id; ?>&f_action=&TaskId=<?php echo $TaskId; ?>">Reply</a>
		<!--<a href="./welcome.php?page=reply_to_sender&replyto=<?php echo $SenderId; ?>&MasterKey=<?php echo $id; ?>&f_action=&TaskId=<?php echo $TaskId; ?>">Reply</a>-->
		</div>
	</div>
</div>
