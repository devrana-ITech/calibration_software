<?php include('config/db.php') ?>
<?php
$eq_uuc=$_POST['eq_uuc'];
$sql="select oc.offer_id, oc.id, oc.eq_uuc, oc.n_service_id, se.service_name, oc.qty 
from break_group_offer_child oc, service se
where se.id=oc.n_service_id and oc.id  = '$eq_uuc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['n_service_id'];?>"><?php echo $row['n_service_id']; ?> : <?php echo $row['service_name']; ?></option>
<?php } ?>
