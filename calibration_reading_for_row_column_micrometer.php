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
    
    
    $parameter_name_arr = $_POST['parameter_name'];
    $spec_val_arr = $_POST['spec_val'];
    $d2_arr = $_POST['trail_1'];
    
    $row_count = count($parameter_name_arr); 

    for ($i = 0; $i < $row_count; $i++) {
        $d = $parameter_name_arr[$i];
        $d1 = $spec_val_arr[$i];
        $d2 = $d2_arr[$i];
        $sql = "INSERT INTO raw_data_add (
                    order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, user,entry_by,resolution
                ) VALUES (
                   '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', '$d', '$d1', '$d2', '$user','$entry','$resolution'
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
       
    <table class="table table-bordered text-center align-middle" id="pressureTable">
      <thead class="table-bordered">
        <tr>
          <th>Parameter Text</th>
          <th>Nominal Value</th>
          <th>Trail-1</th>
        </tr>
      </thead>
      <tbody id="tableBody">
        <tr id="data_raw">
          <td><input type="text" name="parameter_name[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="spec_val[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="trail_1[]" class="form-control form-control-sm input_val"  required></td>
          <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
        </tr>
      </tbody>
    </table>

    <button type="button" id="addRow" class="btn btn-success mb-2">Add Row</button>
    <div class="d-flex justify-content">
      <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
    </div>
  </form>
</div>

<script>
  $(document).ready(function () {
    $('#addRow').click(function () {
      let row = `<tr>
        <td><input type="text" name="parameter_name[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="spec_val[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="trail_1[]" class="form-control form-control-sm input_val"  required></td>
          <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
      </tr>`;
      $('#tableBody').append(row);
    });

    $(document).on('click', '.removeRow', function () {
      $(this).closest('tr').remove();
    });
  });
  
</script>

