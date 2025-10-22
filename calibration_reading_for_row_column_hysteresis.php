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

    $spec_val = $_POST['spec_val'] ?? '';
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

    $sql = "INSERT INTO raw_data_add (
                order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12, d13, d14,d15,d16,d17,d18,d19,d20,d21,user,entry_by,resolution
            ) VALUES (
                '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', 'Hysteresis', '$spec_val', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9', '$d10', '$d11', '$d12','$d13','$d14','$d15','$d16','$d17','$d18','$d19','$d20','$user','$entry','$resolution'
            )";

     $conn->query($sql);
    
    
    $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('Data saved successfully!');</script>";
    $conn->close();
}
?>

  <h4 class="text-center mb-2">Hysteresis Calculations</h4>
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
    
  <table class="table table-bordered text-center align-middle">
    <thead>
      <tr class="table-warning">
        <th rowspan="3">Standard Pan Load (g)</th>
        <th colspan="4">Reading - 1</th>
        <th colspan="6">Reading - 2</th>
        <th colspan="6">Reading - 3</th>
      </tr>
      <tr class="table-success">
        <th colspan="2">Zero (g)</th>
        <th colspan="2">Mass (g)</th>
        <th colspan="2">Zero (g)</th>
        <th colspan="2">Mass (g)</th>
        <th colspan="2">Zero (g)</th>
        <th colspan="2">Mass (g)</th>
      </tr>
      <tr class="table-light">
        <td>Z1</td><td>Z2</td><td>r1</td><td>r2</td>
        <td>Z1</td><td>Z2</td><td>r1</td><td>r2</td>
        <td>Z1</td><td>Z2</td><td>r1</td><td>r2</td>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><input name="spec_val" type="text" class="form-control form-control-sm text-end" ></td>

        <!-- Reading 1 -->
        <td><input name="d1" type="text" step="0.00001" class="form-control form-control-sm text-end" id="z1_1" oninput="calculate()"></td>
        <td><input name="d2" type="text" step="0.00001" class="form-control form-control-sm text-end" id="z2_1" oninput="calculate()"></td>
        <td><input name="d3" type="text" step="0.00001" class="form-control form-control-sm text-end" id="r1_1" oninput="calculate()"></td>
        <td><input name="d4" type="text" step="0.00001" class="form-control form-control-sm text-end" id="r2_1" oninput="calculate()"></td>

        <!-- Reading 2 -->
        <td><input name="d5" type="text" step="0.00001" class="form-control form-control-sm text-end" id="z1_2" oninput="calculate()"></td>
        <td><input name="d6" type="text" step="0.00001" class="form-control form-control-sm text-end" id="z2_2" oninput="calculate()"></td>
        <td><input name="d7" type="text" step="0.00001" class="form-control form-control-sm text-end" id="r1_2" oninput="calculate()"></td>
        <td><input name="d8" type="text" step="0.00001" class="form-control form-control-sm text-end" id="r2_2" oninput="calculate()"></td>

        <!-- Reading 3 -->
        <td><input name="d9" type="text" step="0.00001" class="form-control form-control-sm text-end" id="z1_3" oninput="calculate()"></td>
        <td><input name="d10" type="text" step="0.00001" class="form-control form-control-sm text-end" id="z2_3" oninput="calculate()"></td>
        <td><input name="d11" type="text" step="0.00001" class="form-control form-control-sm text-end" id="r1_3" oninput="calculate()"></td>
        <td><input name="d12" type="text" step="0.00001" class="form-control form-control-sm text-end" id="r2_3" oninput="calculate()"></td>
      </tr>

      <!-- dz and dr Row -->
      <tr class="table-secondary">
        <td colspan="2">dz = z1 - z2</td>
        <td colspan="2"><input name="d13" type="text" class="form-control form-control-sm text-center" id="dz1" readonly></td>
        <td colspan="2"><input name="d14" type="text" class="form-control form-control-sm text-center" id="dr1" readonly></td>
        <td colspan="2"><input name="d15" type="text" class="form-control form-control-sm text-center" id="dz2" readonly></td>
        <td colspan="2"><input name="d16" type="text" class="form-control form-control-sm text-center" id="dr2" readonly></td>
        <td colspan="2"><input name="d17" type="text" class="form-control form-control-sm text-center" id="dz3" readonly></td>
        <td colspan="2"><input name="d18" type="text" class="form-control form-control-sm text-center" id="dr3" readonly></td>
      </tr>

      <!-- Averages -->
      <tr class="table-success fw-bold">
        <td colspan="7">Zero Hysteresis Error Za = (dz1 + dz2 + dz3) / 3 (g)</td>
        <td colspan="7">Mass Hysteresis Error Ra = (dr1 + dr2 + dr3) / 3 (g)</td>
      </tr>
      <tr class="table-success">
        <td colspan="7"><input name="d19" type="text" class="form-control form-control-sm text-center" id="za" readonly></td>
        <td colspan="7"><input name="d20" type="text" class="form-control form-control-sm text-center" id="ra" readonly></td>
      </tr>
    </tbody>
  </table>
    <div class="d-flex gap-2 mt-3">
      <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
      <a href="./welcome.php?page=calibration_reading_for_row_column_hysteresis_edit_data&order_child_no=<?php echo $child_sql['id'] ?>" class="btn btn-success">Edit Raw Data</a>
    </div>
    </form>
  <!-- JavaScript -->
  <script>
    function calculate() {
      function val(id) {
        return parseFloat(document.getElementById(id).value) || 0;
      }

      // Calculate dz
      let dz1 = val('z1_1') - val('z2_1');
      let dz2 = val('z1_2') - val('z2_2');
      let dz3 = val('z1_3') - val('z2_3');

      // Calculate dr
      let dr1 = val('r1_1') - val('r2_1');
      let dr2 = val('r1_2') - val('r2_2');
      let dr3 = val('r1_3') - val('r2_3');

      // Output individual dz/dr
      document.getElementById('dz1').value = dz1.toFixed(5);
      document.getElementById('dz2').value = dz2.toFixed(5);
      document.getElementById('dz3').value = dz3.toFixed(5);

      document.getElementById('dr1').value = dr1.toFixed(5);
      document.getElementById('dr2').value = dr2.toFixed(5);
      document.getElementById('dr3').value = dr3.toFixed(5);

      // Output averages
      let za = (dz1 + dz2 + dz3) / 3;
      let ra = (dr1 + dr2 + dr3) / 3;

      document.getElementById('za').value = za.toFixed(5);
      document.getElementById('ra').value = ra.toFixed(5);
    }
  </script>