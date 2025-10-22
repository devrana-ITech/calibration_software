<?php include('config/db.php') ?>
<?php
$cc=$_POST['cc'];
$sql="SELECT distinct email FROM customer where cus_company_name  = '$cc'";
echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['email'];?>"><?php echo $cc ;?> : <?php echo $row['email'];?></option>
<?php } ?>
