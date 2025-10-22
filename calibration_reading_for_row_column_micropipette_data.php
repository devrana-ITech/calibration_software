<?php
session_start();
include('config/db.php');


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

    
    $d1_arr = $_POST['d1'];
    $d2_arr = $_POST['d2'];
    $d3_arr = $_POST['d3'];
    $d4_arr = $_POST['d4'];
    $d5_arr = $_POST['d5'];

    $row_count = count($d1_arr); 

    for ($i = 0; $i < $row_count; $i++) {
        $d1 = $d1_arr[$i];
        $d2 = $d2_arr[$i];
        $d3 = $d3_arr[$i];
        $d4 = $d4_arr[$i];
        $d5 = $d5_arr[$i];

        $sql = "INSERT INTO raw_data_add (
                     order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5,user,entry_by,resolution
                ) VALUES (
                    '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', 'Micropipette', '$d1', '$d2', '$d3', '$d4', '$d5', '$user','$entry','$resolution'
                )";

        $conn->query($sql);
    }
    
     $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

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
       
<h4 class="mb-3 text-center">Micropipette Data Table</h4>
  <table class="table table-bordered table-striped table-sm text-center align-middle">
    <thead class="table-dark">
      <tr>
        <th>Serial No.</th>
        <th>Specific Value</th>
        <th>Zero Reading</th>
        <th>Water Temperature</th>
        <th>Air Pressure</th>
        <th>Actual Reading</th>
      </tr>
    </thead>
    <tbody>
      <?php
     
      $data = [
        [1],
        [2],
        [3],
        [4],
        [5],
        [6],
        [7],
        [8],
        [9],
        [10],
        [11],
        [12],
        [13],
        [14],
        [15],
        [16],
        [17],
        [18],
      ];

      $serial = 1;
      
     foreach ($data as $index => $row) {
         $extraClass = $row === 1 ? "text-master" : "";
          echo "<tr>";
          echo "<td>$serial</td>";
          echo "<td><input type='text' class='form-control form-control-sm $extraClass text-input1' name='d1[]' value='{$row[1]}' data-col='{$colIndex}' required></td>";
          echo "<td><input type='text' class='form-control form-control-sm $extraClass text-input2' name='d2[]' value='{$row[2]}' data-col='{$colIndex}' required></td>";
          echo "<td><input type='text' class='form-control form-control-sm $extraClass text-input3' name='d3[]' value='{$row[3]}' data-col='{$colIndex}' required></td>";
          echo "<td><input type='text' class='form-control form-control-sm $extraClass text-input4' name='d4[]' value='{$row[4]}' data-col='{$colIndex}' required></td>";
          echo "<td><input type='text' class='form-control form-control-sm $extraClass text-input5' name='d5[]' value='{$row[5]}' data-col='{$colIndex}' required></td>";
          echo "</tr>";
          
          if ($serial % 6 == 0) {
        echo "<tr><td colspan='6'>
                <hr style='border: 2px solid #007bff; margin:8px 0;'>
              </td></tr>";
        $serial = 0; 
    }

    $serial++;
      }
      ?>
    </tbody>
  </table>
    <div class="d-flex justify-content">
     <button  type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
    </div>
  </form>
 <a href="./welcome.php?page=calibration_reading_for_row_column_micropipette_edit_data&order_child_no=<?php echo $child_sql['id'] ?>" class="btn btn-success w-100">Edit Raw Data</a>

</div>

<script>
    
    document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input1").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input1[data-col='${col}']`);

            allInputs.forEach(i => {
                const row = i.closest("tr");
                if (row.rowIndex > currentRow.rowIndex) { // only rows below
                    i.value = value;
                }
            });
        });
    });
});


 document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input2").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input2[data-col='${col}']`);

            allInputs.forEach(i => {
                const row = i.closest("tr");
                if (row.rowIndex > currentRow.rowIndex) { // only rows below
                    i.value = value;
                }
            });
        });
    });
});

 document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input3").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input3[data-col='${col}']`);

            allInputs.forEach(i => {
                const row = i.closest("tr");
                if (row.rowIndex > currentRow.rowIndex) { // only rows below
                    i.value = value;
                }
            });
        });
    });
});

 document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input4").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input4[data-col='${col}']`);

            allInputs.forEach(i => {
                const row = i.closest("tr");
                if (row.rowIndex > currentRow.rowIndex) { // only rows below
                    i.value = value;
                }
            });
        });
    });
});

 document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input5").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input5[data-col='${col}']`);

            allInputs.forEach(i => {
                const row = i.closest("tr");
                if (row.rowIndex > currentRow.rowIndex) { // only rows below
                    i.value = value;
                }
            });
        });
    });
});


    
</script>

