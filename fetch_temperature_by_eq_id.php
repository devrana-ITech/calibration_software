<?php include('config/db.php') ?>
<?php
$cc=$_POST['eq_id'];
$sql="SELECT distinct eq_temparature FROM equipment where eq_id  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['eq_temparature'];?>"><?php echo $cc ;?> : <?php echo $row['eq_temparature'];?></option>
<?php } ?>
