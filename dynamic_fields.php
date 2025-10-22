<?php
include('config/db.php') ;
$work_sheet_id = isset($_POST['work_sheet_id']) ? intval($_POST['work_sheet_id']) : 0;
//$work_sheet_id = isset($_GET['work_sheet_id']) ? intval($_GET['work_sheet_id']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $element_id = $_POST['element_id'];
    $fields = array_filter($_POST, function ($key) {
        return $key !== 'element_id';
    }, ARRAY_FILTER_USE_KEY);
    $field_names = implode(", ", array_keys($fields)); 
    $placeholders = implode(", ", array_fill(0, count($fields), '?')); 
    $field_names .= ", element_id";
    $placeholders .= ", ?";

    
    $query = "INSERT INTO dynamic_data ($field_names) VALUES ($placeholders)";
    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        // Debugging if the prepare statement fails
        die("Error preparing statement: " . $conn->error);
    }

    // Add element_id to the bound values
    $values = array_values($fields);
    $values[] = $element_id; // Bind element_id last

    // Bind the values dynamically
    $types = str_repeat("s", count($fields)) . "i"; // Assuming all fields are strings, and element_id is an integer

    // Bind parameters to the prepared statement
    $bind = $stmt->bind_param($types, ...$values);
    if ($bind === false) {
        // Debugging if the bind_param fails
        die("Error binding parameters: " . $stmt->error);
    }

    // Execute the query
    if ($stmt->execute()) {
        //echo 1;
        // Success message
        //echo "<script>
                //alert('Data inserted successfully!');
                //window.location.href = window.location.href; // Refresh the page                </script>";
        //exit; // Prevent further execution
    } else {
        // Debugging if the execute statement fails
        die("Error executing query: " . $stmt->error);
    }

    $stmt->close();
}
?>
<?php
// Include the database connection
$element_id = $_GET['element_id'];;
if (isset($_GET['element_id'])) {
    $element_id = $_GET['element_id'];

    // Query to fetch the field names for dynamic input
    $query = "SELECT field_name FROM element_details WHERE element_id = ? AND entry_field='Y'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $element_id);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>
    <form id="dynamicForm" method="post" action="">
    <input type="hidden" name="element_id" value="<?= $_GET['element_id'] ?>">
    <div class="col-lg-12">
        <div class="card">
    	    <div class="row" style="99%">
            <?php
            // Generate the dynamic form fields
            while ($row = $result->fetch_assoc()) {
                echo '<div class="col-md-3">';
                echo '&nbsp;<label for="' . $row['field_name'] . '">' . $row['field_name'] . ':</label>';
                echo '<input class="form-control form-control-sm" type="text" name="' . $row['field_name'] . '" required>';
                echo '<div style="height:10px"></div>';
                echo '</div>';
            }
            ?>
            
                <div class="col-md-12">
                    <button type="submit" class="btn btn-flat  bg-gradient-primary mx-2" style="width:98.4%; border-radius:4px">Submit</button>
                </div>
                <div style="height:10px"></div>
            </div>
        </div>
    </div>
    </form>
    <?php
    $stmt->close();
}
?>
<!--
<script>
	$('#dynamicForm').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_dynamic_fiels_data_john.php',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved',"success");
					setTimeout(function(){
						location.reload()
						//history.back()
						//location.href = 'welcome.php?page=calibration_reading_after_save&id=<?php echo $_GET['id']?>&cusID=<?php echo $_GET['cusID']?>&service_id=<?php echo $_GET['service_id']?>&cname=<?php echo $_GET['cname']?>'
					})
				}
			}
		})
	})
</script>
-->