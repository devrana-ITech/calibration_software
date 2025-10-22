<?php include('config/db.php') ?>
<?php
$cc=$_POST['eq_uuc'];
$sql="SELECT distinct eq_resolution FROM equipment where id  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['eq_resolution'];?>"><?php echo $row['eq_resolution'];?></option>
<?php } ?>
