<?php include('config/db.php') ?>
<?php
$cc=$_POST['element_id'];
$sql="SELECT distinct content_type FROM element_master where element_id  = '$cc'";
//echo $sql;
$result = mysqli_query($conn,$sql);
?>

<?php
    while($row = mysqli_fetch_array($result)) {
?>
    <option value="<?php echo $row['content_type'];?>"><?php echo $row['content_type'];?></option>
<?php } ?>
