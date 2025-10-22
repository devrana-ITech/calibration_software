<?php
// Include the database connection
include('config/db.php');

// Get the work_sheet_id from the URL
$work_sheet_id = isset($_GET['work_sheet_id']) ? $_GET['work_sheet_id'] : 0;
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
    <!-- Dropdown to select element -->
    <form id="dynamicForm" method="post" action="insert_data.php">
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
