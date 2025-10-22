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

    
    $z1_arr = $_POST['z1'];
    $r1_arr = $_POST['r1'];
    $c1_arr = $_POST['correction1'];

    $z2_arr = $_POST['z2'];
    $r2_arr = $_POST['r2'];
    $c2_arr = $_POST['correction2'];

    $z3_arr = $_POST['z3'];
    $r3_arr = $_POST['r3'];
    $c3_arr = $_POST['correction3'];
    
    $mass1 = $_POST['mass1'];
    $mass2 = $_POST['mass2'];
    $mass3 = $_POST['mass3'];

    $row_count = count($z1_arr);

    for ($i = 0; $i < $row_count; $i++) {
       
        $d1 = $z1_arr[$i];
        $d2 = $r1_arr[$i];
        $d3 = $c1_arr[$i];

        $d4 = $z2_arr[$i];
        $d5 = $r2_arr[$i];
        $d6 = $c2_arr[$i];

        $d7 = $z3_arr[$i];
        $d8 = $r3_arr[$i];
        $d9 = $c3_arr[$i];
        
        $d28 = $mass1[$i];
        $d29 = $mass2[$i];
        $d30 = $mass3[$i];

       
        $sql = "INSERT INTO raw_data_add (
                     order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d28, d29, d30, user,entry_by,resolution
                ) VALUES (
                    '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', 'Repeatability', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d8', '$d9', '$d28', '$d29', '$d30', '$user','$entry','$resolution'
                )";

        $conn->query($sql);
    }
    
     $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('All rows saved successfully!');</script>";
    $conn->close();
}
?>

<div class="container">
  <h2 class="text-center mb-4">Repeatability Calculations</h2>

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
      <table class="table table-bordered text-center align-middle" id="repeatability-table">
        <thead class="table-bordered">
          <tr>
            <th>S/L #</th>
            <th>Mass1 : in Kg</th>
            <th>Mass2 : in Kg</th>
            <th>Mass3 : in Kg</th>
            <th>Zero - z (Kg)</th>
            <th>Mass - r (Kg)</th>
            <th>Correction (r - z)</th>
            <th>Zero - z (Kg)</th>
            <th>Mass - r (Kg)</th>
            <th>Correction (r - z)</th>
            <th>Zero - z (Kg)</th>
            <th>Mass - r (Kg)</th>
            <th>Correction (r - z)</th>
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
                ];
                
                $serial = 1;
                foreach ($data as $key => $value) {
                    $extraClass = $value === 1 ? "text-master" : "";
                    echo "<tr>";
                    echo "<td class='sl'>" . $serial++ . "</td>";
                    echo "<td><input name='mass1[]' type='text' step='any' class='form-control form-control-sm $extraClass text-input-one ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='mass2[]' type='text' step='any' class='form-control form-control-sm $extraClass text-input-two ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='mass3[]' type='text' step='any' class='form-control form-control-sm $extraClass text-input-three ' data-col='{$colIndex}'></td>";
                    
                    echo "<td><input name='z1[]' type='text' step='any' class='form-control form-control-sm z1 $extraClass text-input1 ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='r1[]' type='text' step='any' class='form-control form-control-sm r1 $extraClass text-input2 ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='correction1[]' type='text' readonly class='form-control form-control-sm correction1'></td>";
                
                    echo "<td><input name='z2[]' type='text' step='any' class='form-control form-control-sm z2 $extraClass text-input3 ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='r2[]' type='text' step='any' class='form-control form-control-sm r2 $extraClass text-input4 ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='correction2[]' type='text' readonly class='form-control form-control-sm correction2'></td>";
                
                    echo "<td><input name='z3[]' type='text' step='any' class='form-control form-control-sm z3 $extraClass text-input5 ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='r3[]' type='text' step='any' class='form-control form-control-sm r3 $extraClass text-input6 ' data-col='{$colIndex}'></td>";
                    echo "<td><input name='correction3[]' type='text' readonly class='form-control form-control-sm correction3'></td>";
                    echo "</tr>";
                }
                ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
      <a href="./welcome.php?page=calibration_reading_for_row_column_repeat_edit_data&order_child_no=<?php echo $child_sql['id'] ?>" class="btn btn-success">Edit Raw Data</a>
    </div>
  </form>
</div>

<script>
  function calculateCorrection($row) {
    for (let i = 1; i <= 3; i++) {
      const z = parseFloat($row.find(`.z${i}`).val()) || 0;
      const r = parseFloat($row.find(`.r${i}`).val()) || 0;
      const correction = r - z;
      $row.find(`.correction${i}`).val(correction.toFixed(5));
    }
  }

  function updateAll() {
    $('#repeatability-table tbody tr').each(function (index) {
      $(this).find('.sl').text(index + 1);
      calculateCorrection($(this));
    });
  }

  $(document).on('input', 'input', function () {
    updateAll();
  });
  
  
   document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input-one").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input-one[data-col='${col}']`);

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
    document.querySelectorAll(".text-input-two").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input-two[data-col='${col}']`);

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
    document.querySelectorAll(".text-input-three").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input-three[data-col='${col}']`);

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


 document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".text-input6").forEach(input => {
        input.addEventListener("input", function () {
            const col = this.dataset.col;
            const value = this.value;

            const currentRow = this.closest("tr"); // current row
            const allInputs = document.querySelectorAll(`.text-input6[data-col='${col}']`);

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