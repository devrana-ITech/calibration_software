<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    // Loop through all rows of data
    foreach ($_POST['id'] as $index => $id) {
        $d1  = $_POST['standard'][$index] ?? '';
        $d2  = $_POST['center'][$index] ?? '';
        $d3  = $_POST['front'][$index] ?? '';
        $d4  = $_POST['back'][$index] ?? '';
        $d5  = $_POST['left'][$index] ?? '';
        $d6  = $_POST['right'][$index] ?? '';
        $d7  = $_POST['diff_center'][$index] ?? '';
        $d8  = $_POST['diff_front'][$index] ?? '';
        $d9  = $_POST['diff_back'][$index] ?? '';
        $d10 = $_POST['diff_left'][$index] ?? '';
        $d11 = $_POST['diff_right'][$index] ?? '';
        $d12 = $_POST['max_diff'][$index] ?? '';

        $sql = "UPDATE raw_data_add 
                SET d1='$d1', d2='$d2', d3='$d3', d4='$d4', d5='$d5', d6='$d6',
                    d7='$d7', d8='$d8', d9='$d9', d10='$d10', d11='$d11', d12='$d12'
                WHERE id='$id'";
        $conn->query($sql);
    }

    echo "<div class='alert alert-success text-center'>Data updated successfully!</div>";

    $order_child_no = (int)$_POST['order_child_no'][0];
} else {
    $order_child_no = $_GET['order_child_no'] ?? 0;
}

$query = "SELECT id, order_child_no, title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12
          FROM raw_data_add 
          WHERE order_child_no='$order_child_no' AND title_of_reading='Off Center'
          ORDER BY id";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Off Center Loading Calculations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
  <h2 class="text-center bg-warning p-3 mb-4 rounded">Off Center Loading Calculations</h2>

  <form method="POST" autocomplete="off" oninput="calculateDifferences()">
    <div class="table-responsive">
      <table class="table table-bordered text-center align-middle bg-white">
        <thead class="table-light">
          <tr>
            <th class="table-success">Standard pan load (g)</th>
            <th class="table-warning">Center (g)</th>
            <th class="table-success">Front (g)</th>
            <th class="table-warning">Back (g)</th>
            <th class="table-success">Left (g)</th>
            <th class="table-warning">Right (g)</th>
            <th class="table-success">Maximum difference (g)</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  echo "<tr class='data-row'>";
                  echo "<input type='hidden' name='id[]' value='{$row['id']}'>";
                  echo "<input type='hidden' name='order_child_no[]' value='{$row['order_child_no']}'>";
                  echo "<input type='hidden' name='title_of_reading[]' value='{$row['title_of_reading']}'>";

                  echo "<td><input type='text' name='standard[]' class='form-control form-control-sm text-center standard' value='{$row['d1']}'></td>";
                  echo "<td><input type='text' name='center[]' class='form-control form-control-sm text-center center' value='{$row['d2']}'></td>";
                  echo "<td><input type='text' name='front[]' class='form-control form-control-sm text-center front' value='{$row['d3']}'></td>";
                  echo "<td><input type='text' name='back[]' class='form-control form-control-sm text-center back' value='{$row['d4']}'></td>";
                  echo "<td><input type='text' name='left[]' class='form-control form-control-sm text-center left' value='{$row['d5']}'></td>";
                  echo "<td><input type='text' name='right[]' class='form-control form-control-sm text-center right' value='{$row['d6']}'></td>";
                  echo "<td><input type='text' name='max_diff[]' class='form-control form-control-sm text-center max_diff' value='{$row['d12']}' readonly></td>";
                  echo "</tr>";

                  echo "<tr class='table-secondary'>";
                  echo "<td><strong>Difference from center</strong></td>";
                  echo "<td><input type='text' name='diff_center[]' class='form-control form-control-sm text-center diff_center' value='{$row['d7']}' readonly></td>";
                  echo "<td><input type='text' name='diff_front[]' class='form-control form-control-sm text-center diff_front' value='{$row['d8']}' readonly></td>";
                  echo "<td><input type='text' name='diff_back[]' class='form-control form-control-sm text-center diff_back' value='{$row['d9']}' readonly></td>";
                  echo "<td><input type='text' name='diff_left[]' class='form-control form-control-sm text-center diff_left' value='{$row['d10']}' readonly></td>";
                  echo "<td><input type='text' name='diff_right[]' class='form-control form-control-sm text-center diff_right' value='{$row['d11']}' readonly></td>";
                  echo "<td></td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='7' class='text-center text-danger'>No data found</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-center">
      <button type="submit" name="submit" class="btn btn-primary px-5">Save Changes</button>
    </div>
  </form>
</div>

<script>
function calculateDifferences() {
  document.querySelectorAll("tr.data-row").forEach(row => {
    const center = parseFloat(row.querySelector(".center")?.value) || 0;
    const front = parseFloat(row.querySelector(".front")?.value) || 0;
    const back = parseFloat(row.querySelector(".back")?.value) || 0;
    const left = parseFloat(row.querySelector(".left")?.value) || 0;
    const right = parseFloat(row.querySelector(".right")?.value) || 0;

    const diff_front = Math.abs(center - front).toFixed(5);
    const diff_back = Math.abs(center - back).toFixed(5);
    const diff_left = Math.abs(center - left).toFixed(5);
    const diff_right = Math.abs(center - right).toFixed(5);
    const diff_center = "0.00000";

    const nextRow = row.nextElementSibling;
    if (nextRow && nextRow.classList.contains("table-secondary")) {
      nextRow.querySelector(".diff_center").value = diff_center;
      nextRow.querySelector(".diff_front").value = diff_front;
      nextRow.querySelector(".diff_back").value = diff_back;
      nextRow.querySelector(".diff_left").value = diff_left;
      nextRow.querySelector(".diff_right").value = diff_right;
    }

    const maxDiff = Math.max(diff_front, diff_back, diff_left, diff_right);
    row.querySelector(".max_diff").value = parseFloat(maxDiff).toFixed(5);
  });
}
</script>

</body>
</html>
