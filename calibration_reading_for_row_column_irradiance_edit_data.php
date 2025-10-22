<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    foreach ($_POST['id'] as $index => $id) {
        for ($i = 1; $i <= 21; $i++) {
            ${"d$i"} = $_POST["d$i"][$index] ?? '';
        }

        $sql = "UPDATE raw_data_add 
                SET d1='$d1', d2='$d2', d3='$d3', d4='$d4', d5='$d5', d6='$d6', 
                    d7='$d7', d8='$d8', d9='$d9', d10='$d10', d11='$d11', d12='$d12', 
                    d13='$d13', d14='$d14', d15='$d15', d16='$d16', d17='$d17', 
                    d18='$d18', d19='$d19', d20='$d20', d21='$d21'
                WHERE id='$id'";
        $conn->query($sql);
    }

    echo "<div class='alert alert-success text-center'>Data updated successfully!</div>";
    $order_child_no = (int)$_POST['order_child_no'][0];
} else {
    $order_child_no = $_GET['order_child_no'] ?? 0;
}

$query = "SELECT * FROM raw_data_add 
          WHERE order_child_no='$order_child_no' AND title_of_reading='Irradiance'
          ORDER BY id";
$result = $conn->query($query);
?>

<h4 class="text-center">Calibration Results</h4>
<h6 class="text-center">Irradiance (W/m² at 420nm)</h6>

<form autocomplete="off" method="POST" action="">
<table class="table table-bordered ">
    <thead class="table-dark">
        <tr>
            <th colspan="2">Master CR20/420 Serial Number:</th>
            <th>25-07207-14-UC20/420 (#1)</th>
            <th>10-0393-1-420 (#2)</th>
            <th>10-0391-1-420 (#3)</th>
            <th>Average</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if($result->num_rows > 0){
        $rowIndex = 0;
        while($row = $result->fetch_assoc()){
            echo "<input type='hidden' name='id[]' value='{$row['id']}'>";
            echo "<input type='hidden' name='order_child_no[]' value='{$row['order_child_no']}'>";
            echo "<input type='hidden' name='title_of_reading[]' value='{$row['title_of_reading']}'>";

            $rowIndex++;
            ?>

            <tr>
                <td colspan="2">Zero</td>
                <td><input type="number" step="any" name="d1[]" class="form-control form-control-sm zero" data-row="<?= $rowIndex ?>" value="<?= $row['d1'] ?>"></td>
                <td><input type="number" step="any" name="d2[]" class="form-control form-control-sm zero" data-row="<?= $rowIndex ?>" value="<?= $row['d2'] ?>"></td>
                <td><input type="number" step="any" name="d3[]" class="form-control form-control-sm zero" data-row="<?= $rowIndex ?>" value="<?= $row['d3'] ?>"></td>
                <td><input type="text" step="any" name="d4[]" class="form-control form-control-sm highlight avgZero" data-row="<?= $rowIndex ?>" value="<?= $row['d4'] ?>" readonly></td>
            </tr>

            <tr>
                <td colspan="2">SPAN, Full Range</td>
                <td><input type="number" step="any" name="d5[]" class="form-control form-control-sm spanFull" data-row="<?= $rowIndex ?>" value="<?= $row['d5'] ?>"></td>
                <td><input type="number" step="any" name="d6[]" class="form-control form-control-sm spanFull" data-row="<?= $rowIndex ?>" value="<?= $row['d6'] ?>"></td>
                <td><input type="number" step="any" name="d7[]" class="form-control form-control-sm spanFull" data-row="<?= $rowIndex ?>" value="<?= $row['d7'] ?>"></td>
                <td><input type="text" step="any" name="d8[]" class="form-control form-control-sm highlight avgSpanFull" data-row="<?= $rowIndex ?>" value="<?= $row['d8'] ?>" readonly></td>
            </tr>

            <tr>
                <td colspan="2">SPAN, Mid Range</td>
                <td><input type="number" step="any" name="d9[]" class="form-control form-control-sm spanMid" data-row="<?= $rowIndex ?>" value="<?= $row['d9'] ?>"></td>
                <td><input type="number" step="any" name="d10[]" class="form-control form-control-sm spanMid" data-row="<?= $rowIndex ?>" value="<?= $row['d10'] ?>"></td>
                <td><input type="number" step="any" name="d11[]" class="form-control form-control-sm spanMid" data-row="<?= $rowIndex ?>" value="<?= $row['d11'] ?>"></td>
                <td><input type="text" step="any" name="d12[]" class="form-control form-control-sm highlight avgSpanMid" data-row="<?= $rowIndex ?>" value="<?= $row['d12'] ?>" readonly></td>
            </tr>

            <tr>
                <td colspan="5">As Received - Zero</td>
                <td><input type="number" step="any" name="d13[]" class="form-control form-control-sm asReceivedZero" data-row="<?= $rowIndex ?>" value="<?= $row['d13'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">As Received - SPAN, Full Range (A)</td>
                <td><input type="number" step="any" name="d14[]" class="form-control form-control-sm asReceivedSpan" data-row="<?= $rowIndex ?>" value="<?= $row['d14'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">After Cleaning - Zero</td>
                <td><input type="number" step="any" name="d15[]" class="form-control form-control-sm afterCleanZero" data-row="<?= $rowIndex ?>" value="<?= $row['d15'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">After Cleaning - SPAN, Full Range (B)</td>
                <td><input type="number" step="any" name="d16[]" class="form-control form-control-sm afterCleanSpan" data-row="<?= $rowIndex ?>" value="<?= $row['d16'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">After Calibration - Zero</td>
                <td><input type="number" step="any" name="d17[]" class="form-control form-control-sm afterCalZero" data-row="<?= $rowIndex ?>" value="<?= $row['d17'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">After Calibration - SPAN, Full Range (C)</td>
                <td><input type="number" step="any" name="d18[]" class="form-control form-control-sm afterCalSpan" data-row="<?= $rowIndex ?>" value="<?= $row['d18'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">After Calibration - Mid Range</td>
                <td><input type="number" step="any" name="d19[]" class="form-control form-control-sm afterCalMid" data-row="<?= $rowIndex ?>" value="<?= $row['d19'] ?>"></td>
            </tr>

            <tr>
                <td colspan="5">% Change after cleaning - SPAN, Full Range (B - A)</td>
                <td><input type="text" step="any" name="d20[]" class="form-control form-control-sm highlight percentChangeCleaning" data-row="<?= $rowIndex ?>" value="<?= $row['d20'] ?>" readonly></td>
            </tr>

            <tr>
                <td colspan="5">% Change after cleaning and calibration - SPAN, Full Range (C - A)</td>
                <td><input type="text" step="any" name="d21[]" class="form-control form-control-sm highlight percentChangeCal" data-row="<?= $rowIndex ?>" value="<?= $row['d21'] ?>" readonly></td>
            </tr>

            <?php
        }
    }
    ?>
    </tbody>
</table>

<div class="d-flex gap-2 mt-3">
    <button type="submit" name="submit" class="btn btn-primary w-100">Save Changes</button>
</div>
</form>

<script>
function calcRow(row) {
    const getVal = (cls) => [...document.querySelectorAll(`.${cls}[data-row='${row}']`)].map(i=>parseFloat(i.value)||0);

    // Averages
    const zeroAvg = getVal('zero').reduce((a,b)=>a+b,0)/3;
    const spanFullAvg = getVal('spanFull').reduce((a,b)=>a+b,0)/3;
    const spanMidAvg = getVal('spanMid').reduce((a,b)=>a+b,0)/3;

    document.querySelector(`.avgZero[data-row='${row}']`).value = zeroAvg.toFixed(2);
    document.querySelector(`.avgSpanFull[data-row='${row}']`).value = spanFullAvg.toFixed(2);
    document.querySelector(`.avgSpanMid[data-row='${row}']`).value = spanMidAvg.toFixed(2);

    // % Change
    const A = getVal('asReceivedSpan')[0];
    const B = getVal('afterCleanSpan')[0];
    const C = getVal('afterCalSpan')[0];

    document.querySelector(`.percentChangeCleaning[data-row='${row}']`).value = ((B-A)/A*100).toFixed(2);
    document.querySelector(`.percentChangeCal[data-row='${row}']`).value = ((C-A)/A*100).toFixed(2);
}

// Listen for all inputs
document.querySelectorAll("input").forEach(inp => {
    inp.addEventListener("input", ()=> {
        const row = inp.dataset.row;
        calcRow(row);
    });
});

// Initial calculation
<?php for($i=1; $i<=$result->num_rows; $i++) { echo "calcRow($i);"; } ?>
</script>
