<?php include('config/db.php') ?>
<?php
$eq_uuc=$_POST['eq_uuc'];
$sql="SELECT qty FROM offer_chd where id  = '$eq_uuc'";
echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['qty'];?>"><?php echo $row['qty']; ?></option>
<?php } ?>
