<?php include('../config/db.php') ?>
<?php
if(isset($_GET['id'])){
    //$q="SELECT * FROM offer_msts where id =".$_GET['id']; echo $q;
    //$user = $conn->query("SELECT * FROM work_order where order_no =".$_GET['order_no'] );
    //$user = $conn->query("SELECT * FROM work_order where id =".$_GET['id'] );
    $user = $conn->query("SELECT * FROM offer_msts where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}

$order_no=$meta['order_no']; //echo $order_no;
//$mid=$meta['id'];
$ltype=$_SESSION['login_type']; //echo $ltype;  
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];
?>
<table style="border:1px solid #000; width:100%">
    <tr>
    <td style="border-right:0px solid #ccc;padding: 10px 0;width:120px;text-align:center"><img src="../uploads/dysin_logo.gif" height="100px" width="110px"></td>
    <td style="border-right:0px solid #ccc;padding: 30px 0;width:30%;text-align:center;font-size:15pt;font-weight:bold">DYSIN<br> INTERNATIONAL LIMITED</td>
    <td style="font size:15pt;text-align:center">&nbsp;<b>Calibration Laboratory</b><br>&nbsp;2/K, Road-04,Plot-19, Rupnagar I/A<br>&nbsp;Mirpur, Dhaka-1216</td>
    </tr>
</table>

<table style="border-left:1px solid #000;border-right:1px solid #000;border-bottom:1px solid #000; width:100%">
    <tr>
    <td style="border-right:0px solid #ccc;width:120px;text-align:left"/>&nbsp;Date: <?php echo date("d/m/Y");?></td>
    <td style="border-right:0px solid #ccc;width:480px;text-align:center;font-size:15pt;font-weight:bold">Price offer for Calibration</td>
    <td style="font size:15pt;text-align:center">S/N: <?php echo $meta['receipt_no']?><?php echo $_GET['id'] ?>/<?php echo $meta['revision_no']?></td> 
    </tr>
</table>    