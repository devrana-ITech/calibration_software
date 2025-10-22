<?php include('config/db.php') ?>
<?php
$wf_id=$_POST['wf'];
$sql="SELECT distinct element FROM element_master where work_sheet_id  = '$wf_id'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['element'] ?>"><?php echo $wf_id ?> : <?php echo $row['element'] ?></option>
<?php } ?>