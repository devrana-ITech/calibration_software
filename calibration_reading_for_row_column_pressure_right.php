          <?php
// if ($_SERVER["REQUEST_METHOD"] === "POST") {
//     $pressures = $_POST['pressure'];
//     $values = $_POST['values'];

//     $output = "<h5>Submitted Data:</h5><ul>";
//     foreach ($pressures as $index => $pressure) {
//         $output .= "<li><strong>Pressure:</strong> $pressure<ul>";
//         foreach ($values[$index] as $i => $v) {
//             $output .= "<li>Value $i: " . htmlspecialchars($v) . "</li>";
//         }
//         $output .= "</ul></li>";
//     }
//     $output .= "</ul>";

//     echo $output;
// } else {
//     echo "Invalid request";
// }
?>


<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $parameter_name = $_POST['parameter_name'];
    $position = $_POST['position'];
    $values = $_POST['values'];


} else {
    echo "Invalid request";
}
?>



<div class="container">
  <!-- <h3 class="mb-4">Dynamic Pressure Measurement Form</h3> -->

  <form autocomplete="off" id="pressureForm" method="post">
    <table class="table table-bordered text-center align-middle" id="pressureTable">
      <thead class="table-bordered">
        <tr>
          <th rowspan="3">Specific Value</th>
          <?php for ($i = 0; $i < 3; $i++): ?>
          <th colspan="4"><input type='text' name='parameter_name[]' class='form-control form-control-sm' placeholder="Parameter Name" required></th>
          <?php endfor; ?>
          
          <!--<th colspan="4"><input type='text' name='parameter_name[]' class='form-control form-control-sm' placeholder="Parameter Name" required></th>-->
          <!--<th colspan="4"><input type='text' name='parameter_name[]' class='form-control form-control-sm' placeholder="Parameter Name" required></th>-->
          <!--<th colspan="4"><input type='text' name='parameter_name[]' class='form-control form-control-sm' placeholder="Parameter Name" required></th>-->
          <!--<th rowspan="3">Action</th>-->
          
        </tr>
        <tr>
            <?php for ($i = 0; $i < 6; $i++): ?>
            <th colspan="2"><input type="text" name="position[]"  class="form-control form-control-sm" placeholder="Position Name" required></td></th>
          <?php endfor; ?>
          
          <!--<th colspan="2"><input type="text" name="position[]"  class="form-control form-control-sm" placeholder="Position Name" required></td></th>-->
          <!--<th colspan="2"><input type="text" name="position[]" class="form-control form-control-sm" placeholder="Position Name" required></td></th>-->
          <!--<th colspan="2"><input type="text" name="position[]"  class="form-control form-control-sm" placeholder="Position Name" required></td></th>-->
          <!--<th colspan="2"><input type="text" name="position[]"  class="form-control form-control-sm" placeholder="Position Name" required></td></th>-->
          <!--<th colspan="2"><input type="text" name="position[]"  class="form-control form-control-sm" placeholder="Position Name" required></td></th>-->
          <!--<th colspan="2"><input type="text" name="position[]"  class="form-control form-control-sm" placeholder="Position Name" required></td></th>-->
          
        </tr>
        <tr>
          <?php for ($i = 0; $i < 6; $i++): ?>
            <th>STD</th><th>UUC</th>
          <?php endfor; ?>
        </tr>
      </thead>
      <tbody id="tableBody">
        <!-- Initial row -->
        <tr>
          <td><input type="text" name="specified_value" class="form-control form-control-sm" required></td>
          <!-- <?php // for ($i = 0; $i < 12; $i++): ?>
            <td><input type="text" name="values[0][<?= $i ?>]" step="0.01" class="form-control form-control-sm" required></td>
          <?php // endfor; ?> -->
           <td><input type="text" name="t1" id="t1" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t2" id="t2" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t3" id="t3" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t4" id="t4" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t5" id="t5" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t6" id="t6" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t7" id="t7" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t8" id="t8" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t9" id="t9" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t10" id="t10" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t11" id="t11" class="form-control form-control-sm" required></td>
           <td><input type="text" name="t12" id="t12" class="form-control form-control-sm" required></td>
          <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
        </tr>
      </tbody>
    </table>

      <button type="button" id="addRow" class="btn btn-secondary mb-2">Add Row</button> 
    <div class="d-flex justify-content">
      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </div>
  </form>

  <div class="mt-4" id="responseArea"></div>
</div>

<script>
let rowIndex = 1;

// Add row
$('#addRow').click(function () {
  let row = `<tr>
    <td><input type="text" name="pressure[]" class="form-control form-control-sm" required></td>`;
  for (let i = 0; i < 12; i++) {
    row += `<td><input type="text" name="values[${rowIndex}][${i}]" step="0.01" class="form-control form-control-sm" required></td>`;
  }
  row += `<td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td></tr>`;
  $('#tableBody').append(row);
  rowIndex++;
});

// Remove row
$(document).on('click', '.removeRow', function () {
  $(this).closest('tr').remove();
});

// Handle form submission via AJAX
// $('#pressureForm').on('submit', function (e) {
//   e.preventDefault();
//   $.ajax({
//     url: 'process.php',
//     method: 'POST',
//     data: $(this).serialize(),
//     success: function (response) {
//       $('#responseArea').html(`<div class="alert alert-success">${response}</div>`);
//     },
//     error: function () {
//       $('#responseArea').html(`<div class="alert alert-danger">Error submitting form.</div>`);
//     }
//   });
// });
</script>