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
    $resolution = $child_sql['resolution'] ?? 0;
    $location = $child_sql['location'] ?? 0;
    $relative_humidity = $child_sql['relative_humidity'] ?? 0;
    $temperature = $child_sql['temperature'] ?? 0;
    $relative_humidity_unit = $child_sql['relative_humidity_unit'] ?? 0;
    $temperature_unit = $child_sql['temperature_unit'] ?? 0;
    $uuc_unit = $child_sql['uuc_unit'] ?? 0;
    $user = $_SESSION['login_id'] ?? '';
    $entry = $_SESSION['login_id'] ?? '';
    
    
    $parameter_name_arr = $_POST['parameter_name'];
    $spec_val_arr = $_POST['spec_val'];
    $d1_arr = $_POST['cicly_one_asc_std'];
    $d2_arr = $_POST['cicly_one_asc_uuc'];
    $d3_arr = $_POST['cicly_one_des_std'];
    $d4_arr = $_POST['cicly_one_des_uuc'];
    $d5_arr = $_POST['cicly_two_asc_std'];
    $d6_arr = $_POST['cicly_two_asc_uuc'];
    $d7_arr = $_POST['cicly_two_des_std'];
    $d8_arr = $_POST['cicly_two_des_uuc'];
    $d9_arr = $_POST['mean_asc_std'];
    $d10_arr = $_POST['mean_asc_uuc'];
    $d11_arr = $_POST['mean_des_std'];
    $d12_arr = $_POST['mean_des_uuc'];

    $row_count = count($parameter_name_arr); 

    for ($i = 0; $i < $row_count; $i++) {
        $d = $parameter_name_arr[$i];
        $d1 = $spec_val_arr[$i];
        $d2 = $d1_arr[$i];
        $d3 = $d2_arr[$i];
        $d4 = $d3_arr[$i];
        $d5 = $d4_arr[$i];
        $d6 = $d5_arr[$i];
        $d7 = $d6_arr[$i];
        $d8 = $d7_arr[$i];
        $d9 = $d8_arr[$i];
        $d10 = $d9_arr[$i];
        $d11 = $d10_arr[$i];
        $d12 = $d11_arr[$i];
        $d13 = $d12_arr[$i];

        $sql = "INSERT INTO raw_data_t (
                   order_no, order_child_no,service_id,std_e_id,uuc_e_id,Company_Code,work_instruction_no,parameter_name,specified_value, t1, u1, t2, u2, t3, u3, t4, u4, t5, u5, t6, u6,user,entry_by,resolution,relative_humidity,	relative_humidity_unit,temperature,temperature_unit,unit,location
                ) VALUES (
                   '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$customer_id','$order_mst_id','Ascending', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9', '$d10', '$d11', '$d12', '$d13','$user','$entry','$resolution','$relative_humidity','$relative_humidity_unit','$temperature','$temperature_unit','$uuc_unit','$location'
                )";

        $conn->query($sql);
    }
    
    $conn->query("UPDATE work_order_chd SET approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('All rows saved successfully!');</script>";
    $conn->close();
}
?>

<div class="container">
  <form autocomplete="off" id="pressureForm" method="POST" action="">
       <input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($child_sql['id']) ? $child_sql['id'] : '' ?>">
       
       <input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($child_sql['customer_id']) ? $child_sql['customer_id'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="entry_by" value="<?php echo htmlspecialchars($_SESSION['login_id'] ?? '') ?>">
    	<input type="hidden" class="form-control" name="user" value="<?php echo htmlspecialchars($_SESSION['login_id'] ?? '') ?>">
    	
    	<input type="hidden" class="form-control" name="service_id" value="<?php echo isset($child_sql['service_id']) ? $child_sql['service_id'] : '' ?>">
    	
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
       
    <table class="table table-bordered text-center align-middle" id="pressureTable">
      <thead class="table-bordered">
        <tr>
          <th rowspan="3"></th>
          <th rowspan="3">Specific Value</th>
          <th colspan="4">Cycle-1</th>
          <th colspan="4">Cycle-2</th>
          <th colspan="4">Mean</th>
        </tr>
        <tr>
          <th colspan="2">Ascending</th>
          <th colspan="2">Descending</th>
          <th colspan="2">Ascending</th>
          <th colspan="2">Descending</th>
          <th colspan="2">Ascending</th>
          <th colspan="2">Descending</th>
        </tr>
        <tr>
          <th>STD</th><th>UUC</th>
          <th>STD</th><th>UUC</th>
          <th>STD</th><th>UUC</th>
          <th>STD</th><th>UUC</th>
          <th>STD</th><th>UUC</th>
          <th>STD</th><th>UUC</th>
        </tr>
      </thead>
      <tbody id="tableBody">
        <!-- Initial row -->
        <tr id="data_raw">
          <td><input type="hidden" name="parameter_name[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="spec_val[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_one_asc_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_one_asc_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_one_des_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_one_des_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_two_asc_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_two_asc_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_two_des_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="cicly_two_des_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
          <td><input type="text" name="mean_asc_std[]" class="form-control form-control-sm" readonly></td>
          <td><input type="text" name="mean_asc_uuc[]" class="form-control form-control-sm" readonly></td>
          <td><input type="text" name="mean_des_std[]" class="form-control form-control-sm" readonly></td>
          <td><input type="text" name="mean_des_uuc[]" class="form-control form-control-sm" readonly></td>
          <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
        </tr>
      </tbody>
    </table>

    <button type="button" id="addRow" class="btn btn-secondary mb-2">Add Row</button>
    <div class="d-flex justify-content">
      <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
    </div>
  </form>
</div>

<script>
  $(document).ready(function () {
    $('#addRow').click(function () {
      let row = `<tr>
        <td><input type="hidden" name="parameter_name[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="spec_val[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_one_asc_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_one_asc_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_one_des_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_one_des_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_two_asc_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_two_asc_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_two_des_std[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="cicly_two_des_uuc[]" class="form-control form-control-sm input_val" oninput="calculateMean(this)" required></td>
        <td><input type="text" name="mean_asc_std[]" class="form-control form-control-sm" readonly></td>
        <td><input type="text" name="mean_asc_uuc[]" class="form-control form-control-sm" readonly></td>
        <td><input type="text" name="mean_des_std[]" class="form-control form-control-sm" readonly></td>
        <td><input type="text" name="mean_des_uuc[]" class="form-control form-control-sm" readonly></td>
        <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
      </tr>`;
      $('#tableBody').append(row);
    });

    $(document).on('click', '.removeRow', function () {
      $(this).closest('tr').remove();
    });
  });
  
  function calculateMean(el) {
  const row = el.closest('tr');
  const inputs = row.querySelectorAll('.input_val');

  // Make sure we have all 8 values before calculating
  if (inputs.length >= 8) {
    const meanAscStd  = average(inputs[0].value, inputs[4].value);
    const meanAscUuc  = average(inputs[1].value, inputs[5].value);
    const meanDesStd  = average(inputs[2].value, inputs[6].value);
    const meanDesUuc  = average(inputs[3].value, inputs[7].value);

    // Now assign values to corresponding output cells (readonly)
    row.querySelector('input[name="mean_asc_std[]"]').value = meanAscStd;
    row.querySelector('input[name="mean_asc_uuc[]"]').value = meanAscUuc;
    row.querySelector('input[name="mean_des_std[]"]').value = meanDesStd;
    row.querySelector('input[name="mean_des_uuc[]"]').value = meanDesUuc;
  }
}

function average(a, b) {
  const numA = parseFloat(a) || 0;
  const numB = parseFloat(b) || 0;
  return ((numA + numB) / 2).toFixed(3);
}

</script>

