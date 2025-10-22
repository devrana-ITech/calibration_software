<?php include('config/db.php') ?>
<?php
$cc=$_POST['provided_by'];
$sql="SELECT distinct mobile FROM customer where cus_company_code  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['mobile'];?>"><?php echo $cc ;?> : <?php echo $row['mobile'];?></option>
<?php } ?>
