<?php include('config/db.php') ?>
<?php
$cc=$_POST['customer_id'];
$sql="SELECT distinct industry_id FROM customer where id  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['industry_id'];?>"><?php echo $cc ;?> : <?php echo $row['industry_id'];?></option>
<?php } ?>
