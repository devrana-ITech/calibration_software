<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    foreach ($_POST['id'] as $index => $id) {
        $spec_val = $_POST['spec_val'][$index] ?? '';
        $d1 = $_POST['d1'][$index] ?? '';
        $d2 = $_POST['d2'][$index] ?? '';
        $d3 = $_POST['d3'][$index] ?? '';
        $d4 = $_POST['d4'][$index] ?? '';
        $d5 = $_POST['d5'][$index] ?? '';
        $d6 = $_POST['d6'][$index] ?? '';
        $d7 = $_POST['d7'][$index] ?? '';
        $d8 = $_POST['d8'][$index] ?? '';
        $d9 = $_POST['d9'][$index] ?? '';
        $d10 = $_POST['d10'][$index] ?? '';
        $d11 = $_POST['d11'][$index] ?? '';
        $d12 = $_POST['d12'][$index] ?? '';
        $d13 = $_POST['d13'][$index] ?? '';
        $d14 = $_POST['d14'][$index] ?? '';
        $d15 = $_POST['d15'][$index] ?? '';
        $d16 = $_POST['d16'][$index] ?? '';
        $d17 = $_POST['d17'][$index] ?? '';
        $d18 = $_POST['d18'][$index] ?? '';
        $d19 = $_POST['d19'][$index] ?? '';
        $d20 = $_POST['d20'][$index] ?? '';

        $sql = "UPDATE raw_data_add 
                SET d1='$spec_val', d2='$d1', d3='$d2', d4='$d3', d5='$d4', d6='$d5', 
                    d7='$d6', d8='$d7', d9='$d8', d10='$d9', d11='$d10', d12='$d11', 
                    d13='$d12', d14='$d13', d15='$d14', d16='$d15', d17='$d16', 
                    d18='$d17', d19='$d18', d20='$d19', d21='$d20'
                WHERE id='$id'";
        $conn->query($sql);
    }

    echo "<div class='alert alert-success text-center'>Data updated successfully!</div>";
    $order_child_no = (int)$_POST['order_child_no'][0];
} else {
    $order_child_no = $_GET['order_child_no'] ?? 0;
}

$query = "SELECT * FROM raw_data_add 
          WHERE order_child_no='$order_child_no' AND title_of_reading='Hysteresis'
          ORDER BY id";
$result = $conn->query($query);
?>

<h4 class="text-center mb-2">Hysteresis Update Raw Data</h4>

<form autocomplete="off" method="POST">
    <table class="table table-bordered text-center align-middle">
        <thead>
            <tr class="table-warning">
                <th rowspan="3">Standard Pan Load (g)</th>
                <th colspan="4">Reading - 1</th>
                <th colspan="4">Reading - 2</th>
                <th colspan="4">Reading - 3</th>
            </tr>
            <tr class="table-success">
                <th colspan="2">Zero (g)</th>
                <th colspan="2">Mass (g)</th>
                <th colspan="2">Zero (g)</th>
                <th colspan="2">Mass (g)</th>
                <th colspan="2">Zero (g)</th>
                <th colspan="2">Mass (g)</th>
            </tr>
            <tr class="table-light">
                <td>Z1</td><td>Z2</td><td>r1</td><td>r2</td>
                <td>Z1</td><td>Z2</td><td>r1</td><td>r2</td>
                <td>Z1</td><td>Z2</td><td>r1</td><td>r2</td>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            $i = 0;
            while ($row = $result->fetch_assoc()) {
                $i++;
                echo "<tr>";
                echo "<input type='hidden' name='id[]' value='{$row['id']}'>";
                echo "<input type='hidden' name='order_child_no[]' value='{$row['order_child_no']}'>";
                echo "<input type='hidden' name='title_of_reading[]' value='{$row['title_of_reading']}'>";
                echo "<td><input name='spec_val[]' type='text' class='form-control form-control-sm text-end' value='{$row['d1']}'></td>";

                for ($j = 2; $j <= 13; $j++) {
                    echo "<td><input name='d" . ($j - 1) . "[]' type='text' step='any' class='form-control form-control-sm text-end' id='d{$j}_{$i}' oninput='calculate($i)' value='{$row["d$j"]}'></td>";
                }

                echo "</tr>";

                echo "<tr class='table-secondary'>";
                echo "<td colspan='2'>dz = z1 - z2</td>";
                echo "<td colspan='2'><input name='d13[]' type='text' class='form-control form-control-sm text-center' id='dz1_$i' value='{$row['d14']}' readonly></td>";
                echo "<td colspan='2'><input name='d14[]' type='text' class='form-control form-control-sm text-center' id='dr1_$i' value='{$row['d15']}' readonly></td>";
                echo "<td colspan='2'><input name='d15[]' type='text' class='form-control form-control-sm text-center' id='dz2_$i' value='{$row['d16']}' readonly></td>";
                echo "<td colspan='2'><input name='d16[]' type='text' class='form-control form-control-sm text-center' id='dr2_$i' value='{$row['d17']}' readonly></td>";
                echo "<td colspan='2'><input name='d17[]' type='text' class='form-control form-control-sm text-center' id='dz3_$i' value='{$row['d18']}' readonly></td>";
                echo "<td colspan='2'><input name='d18[]' type='text' class='form-control form-control-sm text-center' id='dr3_$i' value='{$row['d19']}' readonly></td>";
                echo "</tr>";

                echo "<tr class='table-success fw-bold'>";
                echo "<td colspan='7'>Zero Hysteresis Error Za = (dz1 + dz2 + dz3) / 3 (g)</td>";
                echo "<td colspan='7'>Mass Hysteresis Error Ra = (dr1 + dr2 + dr3) / 3 (g)</td>";
                echo "</tr>";

                echo "<tr class='table-success'>";
                echo "<td colspan='7'><input name='d19[]' type='text' class='form-control form-control-sm text-center' id='za_$i' value='{$row['d20']}' readonly></td>";
                echo "<td colspan='7'><input name='d20[]' type='text' class='form-control form-control-sm text-center' id='ra_$i' value='{$row['d21']}' readonly></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='13' class='text-danger text-center'>No data found</td></tr>";
        }
        ?>
        </tbody>
    </table>
    <div class="d-flex gap-2 mt-3">
        <button type="submit" name="submit" class="btn btn-primary w-100">Save Changes</button>
    </div>
</form>

<script>
function calculate(i) {
    const val = id => parseFloat(document.getElementById(id + "_" + i)?.value) || 0;

    // dz calculations
    let dz1 = val('d2') - val('d3');
    let dz2 = val('d6') - val('d7');
    let dz3 = val('d10') - val('d11');

    // dr calculations
    let dr1 = val('d4') - val('d5');
    let dr2 = val('d8') - val('d9');
    let dr3 = val('d12') - val('d13');

    document.getElementById('dz1_' + i).value = dz1.toFixed(5);
    document.getElementById('dz2_' + i).value = dz2.toFixed(5);
    document.getElementById('dz3_' + i).value = dz3.toFixed(5);
    document.getElementById('dr1_' + i).value = dr1.toFixed(5);
    document.getElementById('dr2_' + i).value = dr2.toFixed(5);
    document.getElementById('dr3_' + i).value = dr3.toFixed(5);

    let za = (dz1 + dz2 + dz3) / 3;
    let ra = (dr1 + dr2 + dr3) / 3;

    document.getElementById('za_' + i).value = za.toFixed(5);
    document.getElementById('ra_' + i).value = ra.toFixed(5);
}
</script>
