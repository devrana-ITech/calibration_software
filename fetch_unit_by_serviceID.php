<?php include('config/db.php') ?>
<?php
$cc=$_POST['service_id'];
$sql="SELECT id,eq_unit_name from eq_unit 
	where service_id = '$cc'  
    order by id ASC";

//$sql="SELECT e.id, e.eq_name, se.equipment_id from equipment e, `service_equipment` se   
	//where e.eq_type='Standard' and 
    //e.eq_id=se.equipment_id AND
    //se.service_id = '$cc'  
    //order by id DESC";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['eq_unit_name'];?>"><?php echo $row['id'] ;?> : <?php echo $row['eq_unit_name'];?></option>
<?php } ?>