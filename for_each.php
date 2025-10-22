
<?php 
include('config/db.php') ;

$user = $conn->query("SELECT * FROM customer where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
    }
?>