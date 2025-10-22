<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $ids = $_POST['id'];
    $order_child_nos = $_POST['order_child_no']; 
    $d1_arr = $_POST['d1'];
    $d2_arr = $_POST['d2'];
    $d3_arr = $_POST['d3'];
    $d4_arr = $_POST['d4'];
    $d5_arr = $_POST['d5'];

    $row_count = count($ids);

    for ($i = 0; $i < $row_count; $i++) {
        $id = (int)$ids[$i];
        $d1 = $conn->real_escape_string($d1_arr[$i]);
        $d2 = $conn->real_escape_string($d2_arr[$i]);
        $d3 = $conn->real_escape_string($d3_arr[$i]);
        $d4 = $conn->real_escape_string($d4_arr[$i]);
        $d5 = $conn->real_escape_string($d5_arr[$i]);

        $sql = "UPDATE raw_data_add 
                SET d1='$d1', d2='$d2', d3='$d3', d4='$d4', d5='$d5'
                WHERE id='$id'";
        $conn->query($sql);
    }

    echo "<div class='alert alert-success text-center'>Data updated successfully!</div>";

    
    $order_child_no = (int)$order_child_nos[0];
} else {
    
    $order_child_no = $_GET['order_child_no'] ?? 0;
}

$query = "SELECT id, order_child_no, d1, d2, d3, d4, d5 
          FROM raw_data_add 
          WHERE order_child_no='$order_child_no' 
          ORDER BY id ASC LIMIT 18";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Micropipette Data</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <form autocomplete="off" id="pressureForm" method="POST" action="">
      
    <h2 class="mb-3 text-center" style="text-align: center; color:green;">Update Data Table</h2>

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
        $serial = 1;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>$serial</td>";
                echo "<input type='hidden' name='id[]' value='{$row['id']}'>";
                echo "<input type='hidden' name='order_child_no[]' value='{$row['order_child_no']}'>";
                echo "<td><input type='text' class='form-control form-control-sm' name='d1[]' value='{$row['d1']}'></td>";
                echo "<td><input type='text' class='form-control form-control-sm' name='d2[]' value='{$row['d2']}'></td>";
                echo "<td><input type='text' class='form-control form-control-sm' name='d3[]' value='{$row['d3']}'></td>";
                echo "<td><input type='text' class='form-control form-control-sm' name='d4[]' value='{$row['d4']}'></td>";
                echo "<td><input type='text' class='form-control form-control-sm' name='d5[]' value='{$row['d5']}'></td>";
                echo "</tr>";

                if ($serial % 6 == 0) {
                    echo "<tr><td colspan='6'>
                            <hr style='border: 2px solid #007bff; margin:8px 0;'>
                          </td></tr>";
                }
                $serial++;
            }
        } else {
            echo "<tr><td colspan='6'>No data found</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <div class="d-flex justify-content-center">
      <button type="submit" name="submit" class="btn btn-primary w-100">Save Changes</button>
    </div>
  </form>
</div>
</body>
</html>
