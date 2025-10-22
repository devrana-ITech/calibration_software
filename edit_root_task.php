<?php
include 'config/db_connect.php';
$qry = $conn->query("SELECT * FROM task where id = ".$_GET['id'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
//include 'new_project.php';
include'new_first_task.php';
?>