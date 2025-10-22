<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $ids = $_POST['id'];
    $order_child_nos = $_POST['order_child_no']; 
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

    $row_count = count($ids);

    for ($i = 0; $i < $row_count; $i++) {
        $id = $ids[$i];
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


        $sql = "UPDATE raw_data_add 
                SET d1='$d1', d2='$d2', d3='$d3', d4='$d4', d5='$d5', d6='$d6', d7='$d7', d8='$d8', d9='$d9', d10='$d10'
                WHERE id='$id'";
                
        $conn->query($sql);
    }

    echo "<div class='alert alert-success text-center'>Data updated successfully!</div>";

    
    $order_child_no = (int)$order_child_nos[0];
} else {
    
    $order_child_no = $_GET['order_child_no'] ?? 0;
}

$query = "SELECT id, order_child_no, title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d10
          FROM raw_data_add 
          WHERE order_child_no='$order_child_no' and title_of_reading = 'Linearity'
          ORDER BY id";
$result = $conn->query($query);
?>


<div class="container">
    <h2 class="text-center mb-4">Linearity raw data update</h2>

    <form autocomplete="off" method="POST" action="">
 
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
              
        <?php 
            $serial = 1;
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $serial++ . '</td>';
                    echo '<td><input type="hidden" name="text[]" class="form-control form-control-sm"></td>';
            
                    echo '<input type="hidden" name="id[]" value="' . htmlspecialchars($row['id']) . '">';
                    echo '<input type="hidden" name="order_child_no[]" value="' . htmlspecialchars($row['order_child_no']) . '">';
                    echo '<input type="hidden" name="title_of_reading[]" value="' . htmlspecialchars($row['title_of_reading']) . '">';
            
                    echo '<td><input type="text" name="spl[]" class="form-control form-control-sm" step="any" oninput="calculate(this)" value="' . htmlspecialchars($row['d1']) . '"></td>';
                    echo '<td><input type="text" name="Mi[]" class="form-control form-control-sm" step="any" oninput="calculate(this)" value="' . htmlspecialchars($row['d2']) . '"></td>';
                    echo '<td><input type="text" name="z1[]" class="form-control form-control-sm" step="any" oninput="calculate(this)" value="' . htmlspecialchars($row['d3']) . '"></td>';
                    echo '<td><input type="text" name="z2[]" class="form-control form-control-sm" step="any" oninput="calculate(this)" value="' . htmlspecialchars($row['d4']) . '"></td>';
                    echo '<td><input type="text" name="r1[]" class="form-control form-control-sm" step="any" oninput="calculate(this)" value="' . htmlspecialchars($row['d5']) . '"></td>';
                    echo '<td><input type="text" name="r2[]" class="form-control form-control-sm" step="any" oninput="calculate(this)" value="' . htmlspecialchars($row['d6']) . '"></td>';
                    echo '<td><input type="text" name="zi[]" class="form-control form-control-sm" value="' . htmlspecialchars($row['d7']) . '" readonly></td>';
                    echo '<td><input type="text" name="mi[]" class="form-control form-control-sm" value="' . htmlspecialchars($row['d8']) . '" readonly></td>';
                    echo '<td><input type="text" name="di[]" class="form-control form-control-sm" value="' . htmlspecialchars($row['d9']) . '" readonly></td>';
                    echo '<td><input type="text" name="Ci[]" class="form-control form-control-sm" value="' . htmlspecialchars($row['d10']) . '" readonly></td>';
                    echo '</tr>';
                }
            } else {
                echo "<tr><td colspan='12' class='text-center text-danger'>No data found</td></tr>";
            }
        ?>


          </tbody>
        </table>
      </div>

      <div class="d-flex gap-2 mt-3">
        <button type="submit" name="submit" class="btn btn-primary">Save Change</button>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <script>
function calculate(input) {
  const row = input.closest("tr");
  const inputs = row.querySelectorAll("input");

  // Adjusted index offsets due to hidden inputs
  const spl = parseFloat(inputs[4].value) || 0;
  const Mi  = parseFloat(inputs[5].value) || 0;
  const z1  = parseFloat(inputs[6].value) || 0;
  const z2  = parseFloat(inputs[7].value) || 0;
  const r1  = parseFloat(inputs[8].value) || 0;
  const r2  = parseFloat(inputs[9].value) || 0;

  const zi = (z1 + z2) / 2;
  const mi = (r1 + r2) / 2;
  const di = mi - zi;
  const Ci = di - Mi;

  inputs[10].value = zi.toFixed(6);
  inputs[11].value = mi.toFixed(6);
  inputs[12].value = di.toFixed(6);
  inputs[13].value = Ci.toFixed(6);
}
</script>


