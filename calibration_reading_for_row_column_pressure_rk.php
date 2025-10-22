<?php
include('config/db.php');

$eq_idj = isset($_POST['cid']) ? $_POST['cid'] : '';

$woc_sql = $conn->query("SELECT * FROM work_order_chd WHERE id = '$id'");

if ($woc_sql) {
    foreach ($woc_sql->fetch_array() as $p => $q) {
        $child_sql[$p] = $q;
    }
} else {
    die("Error fetching data: " . $conn->error);
}

$std_e_id=$eq_standard;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    
    $order_child_no = $child_sql['id'] ?? 0;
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

    $row_count = count($spec_val_arr); 

    for ($i = 0; $i < $row_count; $i++) {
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
                    order_child_no,specified_value, t1, u1, t2, u2, t3, u3, t4, u4, t5, u5, t6, u6, std_e_id
                ) VALUES (
                   '$order_child_no', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9', '$d10', '$d11', '$d12', '$d13','$eq_standard' 
                )";

        $conn->query($sql);
    }

    echo "<script>alert('All rows saved successfully!');</script>";
    $conn->close();
}
?>

<div class="container">
  <form autocomplete="off" id="pressureForm" method="POST" action="">
       <input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($child_sql['id']) ? $child_sql['id'] : '' ?>">
    <table class="table table-bordered text-center align-middle" id="pressureTable">
      <thead class="table-bordered">
        <tr>
          <th rowspan="3">john Specific Value</th>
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
        <tr>
          <td><input type="text" name="spec_val[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_one_asc_std[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_one_asc_uuc[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_one_des_std[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_one_des_uuc[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_two_asc_std[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_two_asc_uuc[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_two_des_std[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="cicly_two_des_uuc[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="mean_asc_std[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="mean_asc_uuc[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="mean_des_std[]" class="form-control form-control-sm" required></td>
          <td><input type="text" name="mean_des_uuc[]" class="form-control form-control-sm" required></td>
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
        <td><input type="text" name="spec_val[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_one_asc_std[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_one_asc_uuc[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_one_des_std[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_one_des_uuc[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_two_asc_std[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_two_asc_uuc[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_two_des_std[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="cicly_two_des_uuc[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="mean_asc_std[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="mean_asc_uuc[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="mean_des_std[]" class="form-control form-control-sm" required></td>
        <td><input type="text" name="mean_des_uuc[]" class="form-control form-control-sm" required></td>
        <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
      </tr>`;
      $('#tableBody').append(row);
    });

    $(document).on('click', '.removeRow', function () {
      $(this).closest('tr').remove();
    });
  });
</script>

