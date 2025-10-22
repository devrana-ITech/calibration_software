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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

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

    
    $d1 = $_POST['standard'] ?? '';
    $d2 = $_POST['center'] ?? '';
    $d3 = $_POST['front'] ?? '';
    $d4 = $_POST['back'] ?? '';
    $d5 = $_POST['left'] ?? '';
    $d6 = $_POST['right'] ?? '';
    $d7 = $_POST['diff_center'] ?? '';
    $d8 = $_POST['diff_front'] ?? '';
    $d9 = $_POST['diff_back'] ?? '';
    $d10 = $_POST['diff_left'] ?? '';
    $d11 = $_POST['diff_right'] ?? '';
    $d12 = $_POST['max_diff'] ?? '';

    $sql = "INSERT INTO raw_data_add (
                 order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12,user,entry_by,resolution
            ) VALUES (
                '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', 'Off Center', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9', '$d10', '$d11', '$d12','$user','$entry','$resolution'
            )";

  
          $conn->query($sql);
    
    
    $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('Data saved successfully!');</script>";
    $conn->close();
}
?>

<div class="container">
  <h2 class="text-center bg-warning p-3 mb-4">Off Center Loading Calculations</h2>

  <form autocomplete="off" method="POST" oninput="calculateDifferences()">
      
      
      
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
 
      
 
    <div class="table-responsive">
      <table class="table table-bordered text-center align-middle bg-white">
        <thead class="table-light">
          <tr>
            <th class="table-success">Standard pan load in g</th>
            <th class="table-warning">Center (g)</th>
            <th class="table-success">Front (g)</th>
            <th class="table-warning">Back (g)</th>
            <th class="table-success">Left (g)</th>
            <th class="table-warning">Right (g)</th>
            <th class="table-success">Maximum difference (g)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="text" name="standard" id="standard" class="form-control form-control-sm text-center"></td>
            <td><input type="text" name="center" id="center" class="form-control form-control-sm text-center"></td>
            <td><input type="text" name="front" id="front" class="form-control form-control-sm text-center"></td>
            <td><input type="text" name="back" id="back" class="form-control form-control-sm text-center"></td>
            <td><input type="text" name="left" id="left" class="form-control form-control-sm text-center"></td>
            <td><input type="text" name="right" id="right" class="form-control form-control-sm text-center"></td>
            <td><input type="text" name="max_diff" id="max_diff" class="form-control form-control-sm text-center" readonly></td>
          </tr>
          <tr class="table-secondary">
            <td><strong>Difference from center</strong></td>
            <td><input type="text" name="diff_center" id="diff_center" class="form-control form-control-sm text-center" readonly></td>
            <td><input type="text" name="diff_front" id="diff_front" class="form-control form-control-sm text-center" readonly></td>
            <td><input type="text" name="diff_back" id="diff_back" class="form-control form-control-sm text-center" readonly></td>
            <td><input type="text" name="diff_left" id="diff_left" class="form-control form-control-sm text-center" readonly></td>
            <td><input type="text" name="diff_right" id="diff_right" class="form-control form-control-sm text-center" readonly></td>
            <td></td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="text-center mt-4">
      <input type="submit" value="Save Data" class="btn btn-primary px-3 py-2">
       <a href="./welcome.php?page=calibration_reading_for_row_column_balance_edit_data&order_child_no=<?php echo $child_sql['id'] ?>" class="btn btn-success">Edit Raw Data</a>
    </div>
  </form>
</div>

<script>
function calculateDifferences() {
  let center = parseFloat(document.getElementById("center").value) || 0;
  let front = parseFloat(document.getElementById("front").value) || 0;
  let back = parseFloat(document.getElementById("back").value) || 0;
  let left = parseFloat(document.getElementById("left").value) || 0;
  let right = parseFloat(document.getElementById("right").value) || 0;

  let diff_front = Math.abs(center - front).toFixed(5);
  let diff_back = Math.abs(center - back).toFixed(5);
  let diff_left = Math.abs(center - left).toFixed(5);
  let diff_right = Math.abs(center - right).toFixed(5);
  let diff_center = "0.00000";

  document.getElementById("diff_center").value = diff_center;
  document.getElementById("diff_front").value = diff_front;
  document.getElementById("diff_back").value = diff_back;
  document.getElementById("diff_left").value = diff_left;
  document.getElementById("diff_right").value = diff_right;

  let maxDiff = Math.max(diff_front, diff_back, diff_left, diff_right);
  document.getElementById("max_diff").value = parseFloat(maxDiff).toFixed(5);
}
</script>
