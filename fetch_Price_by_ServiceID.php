<?php include('config/db.php') ?>
<?php
$service_id=$_POST['service_id'];
$sql="SELECT distinct service_charge FROM service where id  = '$service_id'";
echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <!--<option value="<?php echo $row['provided_by'];?>"><?php echo $service_id ;?> : <?php echo $row['provided_by'];?></option>-->
   <input type="number" class="form-control" name="price" id="price" value="<?php echo $row['service_charge']; ?>">
<?php } ?>
