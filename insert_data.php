<?php
// Include the database connection
include('config/db.php');

// Initialize a variable to hold the success message
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the selected element_id
    $element_id = $_POST['element_id'];

    // Get all form fields and their values (excluding the element_id)
    $fields = array_filter($_POST, function ($key) {
        return $key !== 'element_id';
    }, ARRAY_FILTER_USE_KEY);

    // Prepare the dynamic insert query
    $field_names = implode(", ", array_keys($fields)); // Generate field names for the query
    $placeholders = implode(", ", array_fill(0, count($fields), '?')); // Generate placeholders for binding

    // Add element_id to the insert query
    $field_names .= ", element_id";
    $placeholders .= ", ?";

    // Insert data into the `dynamic_data` table
    $query = "INSERT INTO dynamic_data ($field_names) VALUES ($placeholders)";
    $stmt = $conn->prepare($query);

    // Add element_id to the bound values
    $values = array_values($fields);
    $values[] = $element_id; // Bind element_id last

    // Bind the values dynamically
    $types = str_repeat("s", count($fields)) . "i"; // Assuming all fields are strings, and element_id is an integer
    $stmt->bind_param($types, ...$values);

    // Execute the query
    if ($stmt->execute()) {
        // Set success message
        $successMessage = "Data inserted successfully!";
    } else {
        $successMessage = "Error inserting data: " . $stmt->error;
    }

    $stmt->close();

    // Use JavaScript to display the alert and refresh the page
    echo "<script>
            alert('$successMessage');
            window.location.href = window.location.href; // Refresh the page
          </script>";
    exit; // Prevent further execution
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Input Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <form id="dynamicForm" method="post" action="">
        <label for="element">Select Element:</label>
        <select id="element" name="element_id" required>
            <option value="">Select an Element</option>
            <?php
            // Fetch elements for the dropdown from element_master
            $query = "SELECT element_id, element FROM element_master WHERE work_sheet_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $work_sheet_id);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['element_id'] . "'>" . $row['element'] . "</option>";
            }

            $stmt->close();
            ?>
        </select>

        <!-- Dynamic fields will be loaded here -->
        <div id="dynamicFields"></div>

        <!-- Submit button -->
        <button type="submit">Submit</button>
    </form>

    <script>
        $(document).ready(function () {
            // Fetch dynamic fields when an element is selected
            $('#element').change(function () {
                var element_id = $(this).val();
                if (element_id !== '') {
                    $.ajax({
                        url: 'get_fields.php',
                        type: 'POST',
                        data: { element_id: element_id },
                        success: function (response) {
                            $('#dynamicFields').html(response);
                        }
                    });
                } else {
                    $('#dynamicFields').html('');
                }
            });
        });
    </script>
</body>
</html>
