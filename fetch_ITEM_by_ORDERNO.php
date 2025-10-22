<?php include('config/db.php') ?>
<?php
$eq_uuc=$_POST['order_no'];
//$sql="SELECT distinct service_id FROM view_raw_data_t vt where uuc_e_id  = '$eq_uuc'";
$sql="SELECT DISTINCT uuc_e_id, eq_name 
        FROM view_raw_data_t vt, equipment e
        WHERE 
        vt.uuc_e_id=e.id AND
        vt.order_no='$eq_uuc'";
echo $sql;
$result = mysqli_query($conn,$sql);
?>
    <option></option>
<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['uuc_e_id'];?>"><?php echo $row['uuc_e_id']; ?> : <?php echo $row['eq_name']; ?></option>
<?php } ?>
