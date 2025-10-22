<!-- index.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Input Table</title>
</head>
<body>
    <form action="process.php" method="post">
        <label for="rows">Number of Rows:</label>
        <input type="number" id="rows" name="rows" required><br><br>

        <label for="trials">Number of Trials:</label>
        <input type="number" id="trials" name="trials" required><br><br>
        <hr>
        <label for="rows">Number of Rows:</label>
        <input type="number" id="rows" name="rows1" required><br><br>

        <label for="trials">Number of Trials:</label>
        <input type="number" id="trials" name="trials1" required><br><br>

        <input type="submit" value="Create Table">
    </form>
</body>
</html>
