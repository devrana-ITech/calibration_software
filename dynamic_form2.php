<?php
// Include the database connection
include('config/db.php');

// Get work_sheet_id from the URL (GET parameter)
$work_sheet_id = isset($_GET['work_sheet_id']) ? intval($_GET['work_sheet_id']) : 0;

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

    // Prepare the insert query for `dynamic_data`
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
        // Success message
        echo "<script>
                alert('Data inserted successfully!');
                window.location.href = './welcome.php?page=dynamic_form2'; // Refresh the page
              </script>";
        exit; // Prevent further execution
    } else {
        // Debugging if the execute statement fails
        die("Error executing query: " . $stmt->error);
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Input Form</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Inline CSS for styling -->
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        /* Container for the form */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Grid layout for dynamic fields */
        .dynamic-fields-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); /* Responsive grid */
            gap: 15px;
            margin-top: 20px;
        }

        /* Styling individual input fields */
        .dynamic-fields-container input[type="text"],
        .dynamic-fields-container select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        /* Responsive design for smaller screens */
        @media (max-width: 768px) {
            .dynamic-fields-container {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }
        }

        @media (max-width: 480px) {
            .dynamic-fields-container {
                grid-template-columns: 1fr; /* Single column on small screens */
            }
        }

        /* Submit button styling */
        button[type="submit"] {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button[type="submit"]:hover {
            background-color: #218838;
        }

    </style>
</head>
<body>
    <div class="form-container">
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
            <div id="dynamicFields" class="dynamic-fields-container"></div>

            <!-- Submit button -->
            <button type="submit">Submit</button>
        </form>
    </div>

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
