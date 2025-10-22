<?php
session_start();
include('config/db.php');

// Store woc_id in session
if (isset($_GET['woc_id'])) {
    $_SESSION['woc_id'] = $_GET['woc_id'];
}
$order_child_no = $_SESSION['woc_id'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $order_child_no = $_SESSION['woc_id'] ?? '';

    
    $text = $_POST['text'];
    $value = $_POST['value'];
    
    $row_count = count($text);
    
    for($i= 0; $i < $row_count; $i++){
        
        
    $d1 = $text[$i];
    $d2 = $value[$i];
   
        $sql = "INSERT INTO raw_data_add (
                    order_child_no, title_of_reading, d1, d2
                ) VALUES (
                    '$order_child_no', 'Vernier Text', '$d1', '$d2'
                )";

        $conn->query($sql);
    }

    echo "<script>alert('All rows saved successfully!');</script>";
    $conn->close();
}
?>

<div class="container">

  <form autocomplete="off" method="POST" action="">
<input type="hidden" class="form-control" name="order_child_no" value="<?php echo htmlspecialchars($_SESSION['woc_id'] ?? '') ?>">
    <div class="table-responsive">
      <table class="table table-bordered text-center align-middle" id="repeatability-table">
        <thead class="table-bordered">
          <tr>
            <th >Parameter Text</th>
            <th >Observed Value</th>
            <th >Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input name="text[]" type="text"  class="form-control form-control-sm "></td>
            <td><input name="value[]" type="number"  class="form-control form-control-sm "></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-btn">Remove</button></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button type="button" class="btn btn-success" id="addRowBtn">+ Add Row</button>
      <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </div>
  </form>
</div>

<script>
  $('#addRowBtn').click(function () {
    const rowCount = $('#repeatability-table tbody tr').length + 1;
    const newRow = `
      <tr>
        <td><input name="text[]" type="text"  class="form-control form-control-sm"></td>
        <td><input name="value[]" type="text"  class="form-control form-control-sm"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-btn">Remove</button></td>
      </tr>
    `;
    $('#repeatability-table tbody').append(newRow);
    updateAll();
  });

  $(document).on('click', '.remove-btn', function () {
    $(this).closest('tr').remove();
    updateAll();
  });

  $(document).ready(updateAll);
</script>