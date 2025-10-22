<?php
// Establish database connection (same code as save_data.php)

// Establish database connection
$servername = "localhost";
$username = "tgn24_tucyl";
$password = "{a7Sx.#Mr2%*";
$dbname = "tgn24_tucyl";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $trials = $_POST['trial'];

    // Insert data into database
    $sql = "INSERT INTO steps_entry (name, trial1, trial2, trial3, trial4, trial5, trial6, trial7, trial8, trial9, trial10) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    foreach ($name as $key => $value) {
        $trial_data = array_merge(array($value), $trials[$key]); // Combine name and trial data
        $stmt->bind_param("sssssssssss", ...$trial_data);
        $stmt->execute();
    }

    echo "John Says Data saved successfully!";
}

$conn->close();
?>
