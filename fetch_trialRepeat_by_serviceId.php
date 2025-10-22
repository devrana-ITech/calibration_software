<?php include('config/db.php') ?>
<?php
$service_id=$_POST['service_id'];
$sql="SELECT distinct trial_repeat FROM work_order_chd where service_id  = '$service_id'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['trial_repeat'];?>"><?php echo $service_id ;?> : <?php echo $row['trial_repeat'];?></option>
<?php } ?>
