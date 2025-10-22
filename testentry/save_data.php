<?php
// Establish database connection
$servername = "localhost";
$username = "tgn24_tucyl";
$password = "{a7Sx.#Mr2%*";
$dbname = "tgn24_tucyl";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rows = $_POST['rows'];
    $trials = $_POST['trials'];

    // Generate the form dynamically
    echo '<form method="post" action="save_to_db.php">';
    echo '<table border="1">';
    echo '<tr><th>ID</th><th>Name</th>';
    for ($i = 1; $i <= $trials; $i++) {
        echo '<th>Trial ' . sprintf('%02d', $i) . '</th>';
    }
    echo '</tr>';
    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';
        echo '<td>' . $row . '</td>';
        echo '<td><input type="text" name="name[]" required></td>';
        for ($col = 1; $col <= $trials; $col++) {
            echo '<td><input type="text" name="trial[' . $row . '][]" required></td>';
        }
        echo '</tr>';
    }
    echo '</table>';
    echo '<input type="submit" value="Save">';
    echo '</form>';
}

$conn->close();
?>
