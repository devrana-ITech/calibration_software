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
    $placeholders = implode(", ", array_fill(0, count($fields), 'a')); 
    $field_names .= ", element_id";
    $placeholders .= ", ?";

    
    $query = "INSERT INTO dynamic_data ($field_names) VALUES ($placeholders)"; echo $query;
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
        echo 1;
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