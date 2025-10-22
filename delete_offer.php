<?php 
    include('config/db.php') ;
?>
<?php
	if(isset($_GET['id'])){
	$d="DELETE FROM offer_msts where id = '".$_GET['id']."'"; //echo $d;
	$res=mysqli_query($conn,$d);
	//$delete = $this->db->query("DELETE FROM users where id = '".$_GET['id']."'");
	}
	
echo"<script>window.location.href='./welcome.php?page=list_of_offer'</script>";
	
?>