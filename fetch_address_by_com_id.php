<?php include('config/db.php') ?>
<?php
$cc=$_POST['customer_id'];
$sql="SELECT distinct address FROM customer where cus_company_name  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['address'];?>"><?php echo $row['address'];?></option>
<?php } ?>
