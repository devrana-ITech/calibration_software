<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Responsive Form</title>
<style>
    /* CSS for responsive table */
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
    /* CSS for responsive form */
    input[type=text] {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
    }
    input[type=submit] {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        box-sizing: border-box;
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }
    input[type=submit]:hover {
        background-color: #45a049;
    }
</style>
</head>
<body>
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

    // Create dynamic table header
    $tableHeader = "<tr><th>ID</th><th>Name</th>";
    for ($i = 1; $i <= $trials; $i++) {
        $tableHeader .= "<th style='background-color:#ffefc2'>STD $i</th>";
    }
        for ($i = $trials+1; $i <= 2*$trials; $i++) {
            $j=$i-$trials;
        $tableHeader .= "<th style='background-color:#daeff5'>UUC $j</th>";
    }
    $tableHeader .= "</tr>";

    // Display form with dynamic rows and input fields
    echo "<form action='welcome.php?page=john_save' method='post'>";
    echo "<table>";
    echo $tableHeader;

    for ($rowNum = 1; $rowNum <= $rows; $rowNum++) {
        echo "<tr>";
        echo "<td>$rowNum</td>";
        echo "<td><input type='text' name='name[]'></td>"; // Name field

        for ($trialNum = 1; $trialNum <= 2*$trials; $trialNum++) {
            echo "<td><input type='text' name='trial{$rowNum}[]'></td>"; // Trial fields
        }
        echo "</tr>";
    }

    echo "</table>";
    echo "<input type='submit' value='Save'></form>";
}

$conn->close();
?>
</body>
</html>
