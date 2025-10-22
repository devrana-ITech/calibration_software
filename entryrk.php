<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Input Table</title>
</head>
<body>
    <form method="post" action="process.php">
        <label for="rows">Enter number of rows:</label>
        <input type="number" id="rows" name="rows">
        <label for="trials">Enter number of trials:</label>
        <input type="number" id="trials" name="trials">
        <input type="submit" value="Generate Table">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numRows = $_POST['rows'];
        $numTrials = $_POST['trials'];
        
        echo "<form method='post' action='save_data.php'>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th>";
        
        // Create table headers for trials
        for ($i = 1; $i <= $numTrials; $i++) {
            echo "<th>Trial " . sprintf('%02d', $i) . "</th>";
        }
        echo "</tr>";
        
        // Create input fields for each row and trial
        for ($j = 1; $j <= $numRows; $j++) {
            echo "<tr>";
            echo "<td>$j</td>";
            echo "<td><input type='text' name='name[]'></td>";
            for ($k = 1; $k <= $numTrials; $k++) {
                echo "<td><input type='text' name='trial[$j][]'></td>";
            }
            echo "</tr>";
        }
        
        echo "</table>";
        echo "<input type='submit' value='Save'>";
        echo "</form>";
    }
    ?>

</body>
</html>
