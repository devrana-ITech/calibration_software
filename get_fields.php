<?php
// Include the database connection
include('config/db.php');

if (isset($_POST['element_id'])) {
    $element_id = $_POST['element_id'];

    // Query to fetch the field names for dynamic input
    $query = "SELECT field_name FROM element_details WHERE element_id = ? and entry_field='N'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $element_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Generate the dynamic form fields
    while ($row = $result->fetch_assoc()) {
        echo '<div>';
        echo '<label for="' . $row['field_name'] . '">' . $row['field_name'] . ':</label>';
        echo '<input type="text" name="' . $row['field_name'] . '" required>';
        echo '</div>';
    }

    $stmt->close();
}
?>
