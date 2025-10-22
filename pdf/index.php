<?php include('config/db.php') ?>
<?php
require_once('tcpdf/tcpdf.php');
// Connect to MySQL
/*
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "database";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
*/
// SQL query to fetch data from your table
$sql = "SELECT * FROM designation";
$result = $conn->query($sql);

// Create new PDF instance
$pdf = new TCPDF();

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Company Code');
$pdf->SetTitle('Designation');
$pdf->SetSubject('IP');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 12);

// Iterate through MySQL results and add them to the PDF
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $pdf->Cell(0, 10, $row['column1'] . ' - ' . $row['column2'], 0, true);
        // Add more cells or formatting as needed
    }
} else {
    $pdf->Cell(0, 10, 'No results found', 0, true);
}

// Close MySQL connection
$conn->close();

// Close and output PDF
$pdf->Output('example.pdf', 'D');
?>
