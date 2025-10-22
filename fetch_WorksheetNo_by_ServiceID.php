<?php include('config/db.php') ?>
<?php
$service_id=$_POST['sid'];
$sql="SELECT distinct worksheet_ref FROM service where id  = '$service_id'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option></option>
    <option value="<?php echo $row['worksheet_ref'];?>"><?php echo $service_id ;?> : <?php echo $row['worksheet_ref'];?></option>
<?php } ?>
