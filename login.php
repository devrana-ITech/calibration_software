<?php
session_start();
include_once("config/db.php");
if(isset($_POST['login_button'])) {
	$user_email = trim($_POST['user_email']);
	$user_password = trim($_POST['password']);
	$sql = "SELECT * FROM users WHERE email='$user_email' and password = '".md5($user_password)."'";
	//var_dump($sql);
	$resultset  = mysqli_query($conn, $sql) or die("database error:". mysqli_error($conn));
	$row        = mysqli_fetch_assoc($resultset);	
		
	//if($row['password']==$user_password){	
	if($row){
	//if($row['".md5($password)."']==$user_password){	
		echo "<font color='green'>Login Success</font>";
		$_SESSION['user_session'] = $row['id'];
		$_SESSION['login_id'] = $row['id'];
		$_SESSION['role_id']=$row['role_id'];
		$_SESSION['login_firstname']=$row['name'];
		//$_SESSION['login_lastname'] =$row['lastname' ];
		$_SESSION['company_session'] = $row['Company_Code'];
		$_SESSION['avatar'] = $row['avatar'];
		echo"<script>window.location.href='./welcome.php?page=home'</script>";
		//header("Location: ./welcome.php?page=inbox");
	} else {				
		echo "email or password does not exist."; // wrong details 
	}		
}
?>