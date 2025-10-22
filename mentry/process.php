<?php
$servername = "localhost";
$username = "tgn24_tucyl";
$password = "{a7Sx.#Mr2%*";
$dbname = "tgn24_tucyl";
$tableName = "steps_entry";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rows = $_POST['rows'];
    $trials = $_POST['trials'];
    
    $rows1 = $_POST['rows1'];
    $trials1 = $_POST['trials1'];

    // Create dynamic table header
    $tableHeader = "<tr><th>ID</th><th>Name</th>";
    for ($i = 1; $i <= $trials; $i++) {
        $tableHeader .= "<th>Trial $i</th>";
    }
    $tableHeader .= "</tr>";

    // Display form with dynamic rows and input fields
    echo "<form action='save.php' method='post'>";
    echo "<table border='1'>$tableHeader";

    for ($rowNum = 1; $rowNum <= $rows; $rowNum++) {
        echo "<tr>";
        echo "<td>$rowNum</td>";
        echo "<td><input type='text' name='name[]'></td>"; // Name field

        for ($trialNum = 1; $trialNum <= $trials; $trialNum++) {
            echo "<td><input type='text' name='trial{$rowNum}[]'></td>"; // Trial fields
        }
        echo "</tr>";
    }

    echo "</table>";
    
    // Create dynamic table header
    $tableHeader1 = "<tr><th>ID</th><th>Name</th>";
    for ($i1 = 1; $i1 <= $trials1; $i1++) {
        $tableHeader1 .= "<th>Trial $i1</th>";
    }
    $tableHeader1 .= "</tr>";

    // Display form with dynamic rows and input fields
   
    echo "<table border='1'>$tableHeader1";

    for ($rowNum1 = 1; $rowNum1 <= $rows1; $rowNum1++) {
        echo "<tr>";
        echo "<td>$rowNum1</td>";
        echo "<td><input type='text' name='name1[]'></td>"; // Name field

        for ($trialNum1 = 1; $trialNum1 <= $trials1; $trialNum1++) {
            echo "<td><input type='text' name='trial{$rowNum1}[]'></td>"; // Trial fields
        }
        echo "</tr>";
    }

    echo "</table>";
    echo "<input type='submit' value='Save'></form>";
}

$conn->close();
?>
