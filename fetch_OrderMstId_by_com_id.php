<?php include('config/db.php') ?>
<?php
$cc=$_POST['customer_id'];
$sql="SELECT distinct order_no FROM work_order where id  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['order_no'];?>"><?php echo $cc ;?> : <?php echo $row['order_no'];?></option>
<?php } ?>
