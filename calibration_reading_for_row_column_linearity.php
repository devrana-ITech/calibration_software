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
    
    $spl_arr = $_POST['spl'];
    $Mi_arr = $_POST['Mi'];
    $z1_arr = $_POST['z1'];
    $z2_arr = $_POST['z2'];
    $r1_arr = $_POST['r1'];
    $r2_arr = $_POST['r2'];

    $zi_arr = $_POST['zi'];
    $mi_arr = $_POST['mi'];
    $di_arr = $_POST['di'];
    $Ci_arr = $_POST['Ci'];

    $row_count = count($spl_arr);

    for ($i = 0; $i < $row_count; $i++) {
        
        $d1 = $spl_arr[$i];
        $d2 = $Mi_arr[$i];
        $d3 = $z1_arr[$i];
        $d4 = $z2_arr[$i];
        $d5 = $r1_arr[$i];
        $d6 = $r2_arr[$i];

        $d7 = $zi_arr[$i];
        $d8 = $mi_arr[$i];
        $d9 = $di_arr[$i];
        $d10 = $Ci_arr[$i];

        $sql = "INSERT INTO raw_data_add (
                    order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9,d10,user,entry_by,resolution
                ) VALUES (
                    '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref','Linearity', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9','$d10','$user','$entry','$resolution'
                )";

        $conn->query($sql);
    }
    
    $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('Data saved successfully!');</script>";
    $conn->close();
}

?>

  <div class="container">
    <h2 class="text-center mb-4">Linearity Calculations</h2>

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
 
 
 
 
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center" id="linearityTable">
          <thead class="table-bordered">
            <tr>
              <th rowspan="2">S/L #</th>
              <th rowspan="2"></th>
              <th rowspan="2">Std pan load (g)</th>
              <th rowspan="2">Conven. value Mi (g)</th>
              <th colspan="4">Balance Reading (Kg)</th>
              <th colspan="2">Mean (Kg)</th>
              <th>Difference di = mi - zi (Kg)</th>
              <th>Correction Ci = Mi - di (Kg)</th>
              <th rowspan="2">Action</th>
            </tr>
            <tr>
              <th>Zero (z1)</th>
              <th>Down (z2)</th>
              <th>Up (r1)</th>
              <th>Down (r2)</th>
              <th>Zero (zi)</th>
              <th>Mass (mi)</th>
              <th>di</th>
              <th>Ci</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td><input type="hidden" name="text[]" class="form-control form-control-sm"></td>
              <td><input type="text" name="spl[]" class="form-control form-control-sm" step="0.00001" oninput="calculate(this)"></td>
              <td><input type="text" name="Mi[]" class="form-control form-control-sm" step="0.000001" oninput="calculate(this)"></td>
              <td><input type="text" name="z1[]" class="form-control form-control-sm" step="0.00001" oninput="calculate(this)"></td>
              <td><input type="text" name="z2[]" class="form-control form-control-sm" step="0.00001" oninput="calculate(this)"></td>
              <td><input type="text" name="r1[]" class="form-control form-control-sm" step="0.000001" oninput="calculate(this)"></td>
              <td><input type="text" name="r2[]" class="form-control form-control-sm" step="0.000001" oninput="calculate(this)"></td>
              <td><input type="text" name="zi[]" class="form-control form-control-sm" readonly></td>
              <td><input type="text" name="mi[]" class="form-control form-control-sm" readonly></td>
              <td><input type="text" name="di[]" class="form-control form-control-sm" readonly></td>
              <td><input type="text" name="Ci[]" class="form-control form-control-sm" readonly></td>
              <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow()">🗑️</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex gap-2 mt-3">
        <button type="button" class="btn btn-success" onclick="addRow()">➕ Add Row</button>
        <button type="submit" name="submit" class="btn btn-primary">💾 Submit</button>
        <a href="./welcome.php?page=calibration_reading_for_row_column_linearity_edit_data&order_child_no=<?php echo $child_sql['id'] ?>" class="btn btn-success">Edit Raw Data</a>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
   function calculate(input) {
  const row = input.closest("tr");
  const inputs = row.querySelectorAll("input");

  const spl = parseFloat(inputs[1].value) || 0;
  const Mi = parseFloat(inputs[2].value) || 0;
  const z1 = parseFloat(inputs[3].value) || 0;
  const z2 = parseFloat(inputs[4].value) || 0;
  const r1 = parseFloat(inputs[5].value) || 0;
  const r2 = parseFloat(inputs[6].value) || 0;

  const zi = (z1 + z2) / 2;
  const mi = (r1 + r2) / 2;
  const di = mi - zi;
  const Ci = di - Mi;

  inputs[7].value = zi.toFixed(6);
  inputs[8].value = mi.toFixed(6);
  inputs[9].value = di.toFixed(6);
  inputs[10].value = Ci.toFixed(6);
}


    function addRow() {
      const table = document.getElementById("linearityTable").getElementsByTagName("tbody")[0];
      const rowCount = table.rows.length;
      const row = table.rows[0].cloneNode(true);

      row.cells[0].innerText = rowCount + 1;

      const inputs = row.querySelectorAll("input");
      for (let i = 0; i < inputs.length; i++) {
        inputs[i].value = "";
        if (i < 7) {
          inputs[i].removeAttribute("readonly");
          inputs[i].setAttribute("oninput", "calculate(this)");
        } else {
          inputs[i].setAttribute("readonly", true);
        }
      }

      table.appendChild(row);
    }

    function removeRow() {
      const table = document.getElementById("linearityTable").getElementsByTagName("tbody")[0];
      if (table.rows.length > 1) {
        table.deleteRow(table.rows.length - 1);
      }
    }
  </script>

<!--</body>-->
<!--</html>-->
