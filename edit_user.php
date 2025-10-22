<?php
include 'config/db.php';
//$q="SELECT * FROM users where id = ".$_GET['id']; echo $q;
$qry = $conn->query("SELECT * FROM users where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$meta[$k] = $v;
}
include 'new_user.php';
?>