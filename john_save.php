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
    // Assuming the form was submitted with correct structure
    $names = $_POST['name'];
    $numTrials = count($_POST['trial1']); // Get the number of trials per row

    // Loop through each row and insert data into the database
    foreach ($names as $key => $name) {
        $sql = "INSERT INTO $tableName (name";
        $values = "('$name'";

        // Add trial values to SQL query
        for ($i = 1; $i <= $numTrials; $i++) {
            $trialValue = $_POST["trial" . ($key + 1)][$i - 1]; // Adjust key index
            $sql .= ", trial$i";
            $values .= ", '$trialValue'";
        }

        $sql .= ") VALUES $values)";
        
        // Execute the query
        if ($conn->query($sql) !== TRUE) {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    echo "Data inserted successfully!";
    
    // Define the URL to John's page
        $johnPageUrl = 'welcome.php?page=john_bd';
        $johnIndexPageUrl = 'welcome.php?page=john_index';

    // Create a link to John's page
       echo '<P>';
       echo '<a href="' . $johnPageUrl . '">Visit John\'s Bangladesh Map Page</a>';
       echo '<br><br>';
       echo '<a href="' . $johnIndexPageUrl . '">Visit back to John\'s Index Page</a>';
       echo'</P>';
    
} else {
    echo "Invalid request!";
}

$conn->close();
?>
