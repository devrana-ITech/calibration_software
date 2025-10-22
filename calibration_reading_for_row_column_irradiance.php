<?php
session_start();
include('config/db.php');

$lid=$_SESSION['login_id']; 

$id = $_GET['id'] ?? 0;

$woc_sql = $conn->query("SELECT * FROM work_order_chd WHERE id = '$id'");
if ($woc_sql) {
    foreach ($woc_sql->fetch_array() as $p => $q) {
        $child_sql[$p] = $q;
    }
} else {
    die("Error fetching data: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    $order_child_no = $child_sql['id'] ?? 0;
    $customer_id = $child_sql['customer_id'] ?? 0;
    $service_id = $child_sql['service_id'] ?? 0;
    $eq_uuc = $child_sql['eq_uuc'] ?? 0;
    $eq_standard = $child_sql['eq_standard'] ?? 0;
    $order_mst_id = $child_sql['order_mst_id'] ?? 0;
    $worksheet_ref = $child_sql['worksheet_ref'] ?? 0;
    $resolution = $child_sql['resolution'] ?? 0;
    $location = $child_sql['location'] ?? 0;
    $relative_humidity = $child_sql['relative_humidity'] ?? 0;
    $temperature = $child_sql['temperature'] ?? 0;
    $relative_humidity_unit = $child_sql['relative_humidity_unit'] ?? 0;
    $temperature_unit = $child_sql['temperature_unit'] ?? 0;
    $uuc_unit = $child_sql['uuc_unit'] ?? 0;
    $user = $_SESSION['login_id'] ?? '';
    $entry = $_SESSION['login_id'] ?? '';

    $d1 = $_POST['d1'] ?? '';
    $d2 = $_POST['d2'] ?? '';
    $d3 = $_POST['d3'] ?? '';
    $d4 = $_POST['d4'] ?? '';
    $d5 = $_POST['d5'] ?? '';
    $d6 = $_POST['d6'] ?? '';
    $d7 = $_POST['d7'] ?? '';
    $d8 = $_POST['d8'] ?? '';
    $d9 = $_POST['d9'] ?? '';
    $d10 = $_POST['d10'] ?? '';
    $d11 = $_POST['d11'] ?? '';
    $d12 = $_POST['d12'] ?? '';
    $d13 = $_POST['d13'] ?? '';
    $d14 = $_POST['d14'] ?? '';
    $d15 = $_POST['d15'] ?? '';
    $d16 = $_POST['d16'] ?? '';
    $d17 = $_POST['d17'] ?? '';
    $d18 = $_POST['d18'] ?? '';
    $d19 = $_POST['d19'] ?? '';
    $d20 = $_POST['d20'] ?? '';
    $d21 = $_POST['d21'] ?? '';

    $sql = "INSERT INTO raw_data_add (
               order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12, d13, d14,d15,d16,d17,d18,d19,d20,d21,user,entry_by,resolution
            ) VALUES (
                '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', 'Irradiance', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9', '$d10', '$d11', '$d12','$d13','$d14','$d15','$d16','$d17','$d18','$d19','$d20','$d21','$user','$entry','$resolution'
            )";

    $conn->query($sql);

    $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('Data saved successfully!');</script>";
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Calibration Results</title>
  <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">-->
  <!--<style>-->
  <!--  .calibration-table {-->
  <!--    border: 1px solid white;-->
  <!--    text-align: left;-->
  <!--    font-size: 14px;-->
  <!--  }-->
  <!--  .calibration-table th, .calibration-table td {-->
  <!--    border: 1px solid white;-->
  <!--    padding: 5px;-->
  <!--  }-->
  <!--  .highlight {-->
  <!--    background-color: #ffe5d0;-->
  <!--  }-->
  <!--</style>-->
</head>
<body class="container my-5">
  <h4 class="text-center">Calibration Results</h4>
  <h6 class="text-center">Irradiance (W/m² at 420nm)</h6>

 <form autocomplete="off" method="POST" action="">
 
 
        <input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($child_sql['id']) ? $child_sql['id'] : '' ?>">
       
       <input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($child_sql['customer_id']) ? $child_sql['customer_id'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="entry_by" value="<?php echo htmlspecialchars($_SESSION['login_id'] ?? '') ?>">
    	<input type="hidden" class="form-control" name="user" value="<?php echo htmlspecialchars($_SESSION['login_id'] ?? '') ?>">
    	
    	<input type="hidden" class="form-control" name="service_id" value="<?php echo isset($child_sql['service_id']) ? $child_sql['service_id'] : '' ?>">
    	<input type="hidden" class="form-control" name="worksheet_ref" value="<?php echo isset($child_sql['worksheet_ref']) ? $child_sql['worksheet_ref'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="value" value="0.00">
    	<input type="hidden" class="form-control" name="uuc_e_id" value="<?php echo isset($child_sql['eq_uuc']) ? $child_sql['eq_uuc'] : '' ?>">
    	<input type="hidden" class="form-control" name="std_e_id" value="<?php echo isset($child_sql['eq_standard']) ? $child_sql['eq_standard'] : '' ?>">
    	<input type="hidden" class="form-control" name="order_no" value="<?php echo isset($child_sql['order_mst_id']) ? $child_sql['order_mst_id'] : '' ?>">
    	<input type="hidden" class="form-control" name="resolution" value="<?php echo isset($child_sql['resolution']) ? $child_sql['resolution'] : '' ?>">
    	<input type="hidden" class="form-control" name="location" value="<?php echo isset($child_sql['location']) ? $child_sql['location']: '' ?>">
    	<input type="hidden" class="form-control" name="relative_humidity" value="<?php echo isset($child_sql['relative_humidity']) ? $child_sql['relative_humidity']: '' ?>">
    	<input type="hidden" class="form-control" name="temperature" value="<?php echo isset($child_sql['temperature']) ? $child_sql['temperature']: '' ?>">
    	<input type="hidden" class="form-control" name="relative_humidity_unit" value="<?php echo isset($child_sql['relative_humidity_unit']) ? $child_sql['relative_humidity_unit']: '' ?>">
    	<input type="hidden" class="form-control" name="temperature_unit" value="<?php echo isset($child_sql['temperature_unit']) ? $child_sql['temperature_unit']: '' ?>">
    	<input type="hidden" class="form-control" name="uuc_unit" value="<?php echo isset($child_sql['uuc_unit']) ? $child_sql['uuc_unit']: '' ?>">
    	<input type="hidden" class="form-control" name="approved_status" value="Open">
    	<input type="hidden" name="order_id" value="<?php echo $_GET['order_id']?>">
        <input type="hidden" name="uuc" value="<?php echo $_GET['uuc']?>">
        <input type="hidden" name="cid" value="<?php echo $_GET['cid']?>">
        <input type="hidden" name="woc_id" value="<?php echo $_GET['woc_id']?>"> 
 

  <table class="table calibration-table">
    <thead>
      <tr>
        <th colspan="2">Master CR20/420 Serial Number:</th>
        <th>25-07207-14-UC20/420 (#1)</th>
        <th>10-0393-1-420 (#2)</th>
        <th>10-0391-1-420 (#3)</th>
        <th>Average</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td colspan="2">Zero</td>
        <td><input type="number" step="any" name="d1" class="form-control form-control-sm" id="zero1" value="0.00"></td>
        <td><input type="number" step="any" name="d2" class="form-control form-control-sm" id="zero2" value="0.00"></td>
        <td><input type="number" step="any" name="d3" class="form-control form-control-sm" id="zero3" value="0.00"></td>
        <td ><input type="text"  step="any" name="d4" class="form-control form-control-sm highlight" id="avgZero" readonly></td>
      </tr>
      <tr>
        <td colspan="2">SPAN, Full Range</td>
        <td><input type="number" step="any" name="d5" class="form-control form-control-sm" id="spanFull1" value="1.10"></td>
        <td><input type="number" step="any" name="d6" class="form-control form-control-sm" id="spanFull2" value="1.10"></td>
        <td><input type="number" step="any" name="d7" class="form-control form-control-sm" id="spanFull3" value="1.10"></td>
        <td ><input type="text" step="any" name="d8" class="form-control form-control-sm highlight" id="avgSpanFull" readonly></td>
      </tr>
      <tr>
        <td colspan="2">SPAN, Mid Range</td>
        <td><input type="number" step="any" name="d9" class="form-control form-control-sm" id="spanMid1" value="0.55"></td>
        <td><input type="number" step="any" name="d10" class="form-control form-control-sm" id="spanMid2" value="0.56"></td>
        <td><input type="number" step="any" name="d11" class="form-control form-control-sm" id="spanMid3" value="0.55"></td>
        <td ><input type="text" step="any" name="d12" class="form-control form-control-sm highlight" id="avgSpanMid" readonly></td>
      </tr>
    <tr>
        <td colspan="3">UNIT UNDER TEST DATA  - Zero</td>
        <td id="asReceivedZero">Serial Number:</td>
        <td id="asReceivedZero">14-1747-1-420</td>
        <td id="asReceivedZero"></td>
      </tr>
      <tr>
        <td colspan="5">As Received - Zero</td>
        <td id="asReceivedZero"><input name="d13" step="any" type="number" class="form-control form-control-sm" value="0.00"></td>
      </tr>
      <tr>
        <td colspan="5">As Received - SPAN, Full Range (A)</td>
        <td><input type="number" name="d14" step="any" step="any" class="form-control form-control-sm" id="asReceivedSpan" value="1.12"></td>
      </tr>
      <tr>
        <td colspan="5">After Cleaning - Zero</td>
        <td><input type="number" name="d15" step="any" class="form-control form-control-sm" id="afterCleanZero" value="0.00"></td>
      </tr>
      <tr>
        <td colspan="5">After Cleaning - SPAN, Full Range (B)</td>
        <td><input type="number" name="d16" step="any" class="form-control form-control-sm" id="afterCleanSpan" value="1.10"></td>
      </tr>
      <tr>
        <td colspan="5">After Calibration - Zero</td>
        <td><input type="number" name="d17" step="any" class="form-control form-control-sm" id="afterCalZero" value="0.00"></td>
      </tr>
      <tr>
        <td colspan="5">After Calibration - SPAN, Full Range (C)</td>
        <td><input type="number" name="d18" step="any" class="form-control form-control-sm" id="afterCalSpan" value="1.10"></td>
      </tr>
      <tr>
        <td colspan="5">After Calibration - Mid Range</td>
        <td><input type="number" name="d19" step="any" class="form-control form-control-sm" id="afterCalMid" value="0.55"></td>
      </tr>
      <tr>
        <td colspan="5">% Change after cleaning - SPAN, Full Range (B - A)</td>
        <td ><input type="text" name="d20" step="any" class="form-control form-control-sm highlight" id="percentChangeCleaning" readonly></td>
      </tr>
      <tr>
        <td colspan="5">% Change after cleaning and calibration - SPAN, Full Range (C - A)</td>
        <td ><input type="text" name="d21" step="any" class="form-control form-control-sm highlight" id="percentChangeCal" readonly></td>
      </tr>
    </tbody>
  </table>
  
   <div class="d-flex gap-2 mt-3">
        <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
      </div>
</form>
 <a href="./welcome.php?page=calibration_reading_for_row_column_irradiance_edit_data&order_child_no=<?php echo $child_sql['id'] ?>" class="btn btn-success">Edit Raw Data</a>
  <script>
    function calcAverages() {
      // reference data averages
      let zeroVals = [parseFloat(document.getElementById('zero1').value)||0, parseFloat(document.getElementById('zero2').value)||0, parseFloat(document.getElementById('zero3').value)||0];
      let spanFullVals = [parseFloat(document.getElementById('spanFull1').value)||0, parseFloat(document.getElementById('spanFull2').value)||0, parseFloat(document.getElementById('spanFull3').value)||0];
      let spanMidVals = [parseFloat(document.getElementById('spanMid1').value)||0, parseFloat(document.getElementById('spanMid2').value)||0, parseFloat(document.getElementById('spanMid3').value)||0];

      document.getElementById('avgZero').value = (zeroVals.reduce((a,b)=>a+b,0)/3).toFixed(2);
      document.getElementById('avgSpanFull').value = (spanFullVals.reduce((a,b)=>a+b,0)/3).toFixed(2);
      document.getElementById('avgSpanMid').value = (spanMidVals.reduce((a,b)=>a+b,0)/3).toFixed(2);

      // % change calculations
      let A = parseFloat(document.getElementById('asReceivedSpan').value)||0;
      let B = parseFloat(document.getElementById('afterCleanSpan').value)||0;
      let C = parseFloat(document.getElementById('afterCalSpan').value)||0;

      let percentChangeB = ((B - A) / A) * 100;
      let percentChangeC = ((C - A) / A) * 100;

      document.getElementById('percentChangeCleaning').value = percentChangeB.toFixed(2);
      document.getElementById('percentChangeCal').value = percentChangeC.toFixed(2);
    }

    // recalc on input change
    document.querySelectorAll("input").forEach(inp => {
      inp.addEventListener("input", calcAverages);
    });

    // initial calculation
    calcAverages();
  </script>
  </body>
</html>
