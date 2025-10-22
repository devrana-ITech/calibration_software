<?php include('config/db.php') ?>
<?php
$eq_uuc=$_POST['cc'];
//$sql="SELECT distinct service_id FROM view_raw_data_t vt where uuc_e_id  = '$eq_uuc'";
$sql="SELECT DISTINCT service_id, service_name 
        FROM view_raw_data_t vt, service s
        WHERE 
        vt.service_id=s.id AND
        vt.uuc_e_id  = '$eq_uuc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['service_id'];?>"><?php echo $row['service_id']; ?> : <?php echo $row['service_name']; ?></option>
<?php } ?>
