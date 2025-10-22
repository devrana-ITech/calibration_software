<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $ids = $_POST['id'];
    $order_child_nos = $_POST['order_child_no']; 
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

    $row_count = count($ids);

    for ($i = 0; $i < $row_count; $i++) {
        $id = $ids[$i];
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

        $sql = "UPDATE raw_data_add 
                SET d1='$d1', d2='$d2', d3='$d3', d4='$d4', d5='$d5', d6='$d6', d7='$d7', d8='$d8', d9='$d9', d28='$d28', d29='$d29', d30='$d30'
                WHERE id='$id'";
                
        $conn->query($sql);
    }

    echo "<div class='alert alert-success text-center'>Data updated successfully!</div>";

    
    $order_child_no = (int)$order_child_nos[0];
} else {
    
    $order_child_no = $_GET['order_child_no'] ?? 0;
}

$query = "SELECT id, order_child_no, title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d28, d29, d30
          FROM raw_data_add 
          WHERE order_child_no='$order_child_no' and title_of_reading = 'Repeatability'
          ORDER BY id";
$result = $conn->query($query);
?>

<div class="container">
  <h2 class="text-center mb-4">Update Repeatability Raw Data</h2>

  <form autocomplete="off" method="POST" action="">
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
                
                $serial = 1;
                 if ($result->num_rows > 0) {
                 while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td class='sl'>" . $serial++ . "</td>";
                    echo "<input type='hidden' name='id[]' value='{$row['id']}'>";
                    echo "<input type='hidden' name='order_child_no[]' value='{$row['order_child_no']}'>";
                    echo "<input type='hidden' name='title_of_reading[]' value='{$row['title_of_reading']}'>";
                    
                    echo "<td><input name='mass1[]' type='text' step='any' class='form-control form-control-sm $extraClass text-input-one ' data-col='{$colIndex}' value='{$row['d28']}'></td>";
                    echo "<td><input name='mass2[]' type='text' step='any' class='form-control form-control-sm $extraClass text-input-two ' data-col='{$colIndex}' value='{$row['d29']}'></td>";
                    echo "<td><input name='mass3[]' type='text' step='any' class='form-control form-control-sm $extraClass text-input-three ' data-col='{$colIndex}' value='{$row['d30']}'></td>";
                    
                    echo "<td><input name='z1[]' type='text' step='any' class='form-control form-control-sm z1 text-input1' data-col='{$colIndex}' value='{$row['d1']}'></td>";
                    echo "<td><input name='r1[]' type='text' step='any' class='form-control form-control-sm r1 text-input2' data-col='{$colIndex}' value='{$row['d2']}'></td>";
                    echo "<td><input name='correction1[]' type='text' readonly class='form-control form-control-sm correction1' value='{$row['d3']}'></td>";
                
                    echo "<td><input name='z2[]' type='text' step='any' class='form-control form-control-sm z2 text-input3' data-col='{$colIndex}' value='{$row['d4']}'></td>";
                    echo "<td><input name='r2[]' type='text' step='any' class='form-control form-control-sm r2 text-input4' data-col='{$colIndex}' value='{$row['d5']}'></td>";
                    echo "<td><input name='correction2[]' type='text' readonly class='form-control form-control-sm correction2' value='{$row['d6']}'></td>";
                
                    echo "<td><input name='z3[]' type='text' step='any' class='form-control form-control-sm z3 text-input5' data-col='{$colIndex}' value='{$row['d7']}'></td>";
                    echo "<td><input name='r3[]' type='text' step='any' class='form-control form-control-sm r3 text-input6' data-col='{$colIndex}' value='{$row['d8']}'></td>";
                    echo "<td><input name='correction3[]' type='text' readonly class='form-control form-control-sm correction3' value='{$row['d9']}'></td>";
                    echo "</tr>";
                }
                }else {
            echo "<tr><td colspan='6'>No data found</td></tr>";
        }
                ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-center">
      <button type="submit" name="submit" class="btn btn-primary w-100">Save Changes</button>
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
