<?php include('config/db.php') ?>
<?php
$eq_uuc=$_POST['eq_uuc'];
$sql="SELECT id FROM equipment where id  = '$eq_uuc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['id'];?>"><?php echo $row['id']; ?></option>
<?php } ?>
