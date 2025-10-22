<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Form</title>
</head>
<body>
    <h2>Dynamic Form</h2>
    <form method="post" action="save_data.php">
        <label for="rows">Rows:</label>
        <input type="number" id="rows" name="rows" required><br><br>
        <label for="trials">Trials:</label>
        <input type="number" id="trials" name="trials" required><br><br>
        <input type="submit" value="Create Form">
    </form>
</body>
</html>
