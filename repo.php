<?php
require('fpdf186/fpdf.php');

// Database connection (assuming you use MySQL)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "salespdf";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create a new PDF instance
class PDF extends FPDF
{
    // Header
    function Header()
    {
        // Logo and Address
        $this->Image('logo.png', 10, 10, 30);
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, 'Your Company Name', 0, 1, 'R');
        $this->Cell(0, 10, '123 Street, City, Country', 0, 1, 'R');
        $this->Ln(10);
    }

    // Footer
    function Footer()
    {
        // Page numbers
        $this->SetY(-15);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . ' of {nb}', 0, 0, 'C');
    }
}

// Create PDF document
$pdf = new PDF();
$pdf->AliasNbPages();

// Add a page
$pdf->AddPage();

// Part 2: Date-wise Recap
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Date-wise Recap', 0, 1);

// Fetch data from database (example query)
$sql = "SELECT date, SUM(amount) AS total_amount FROM sales GROUP BY date";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(0, 10, $row['date'] . ' - $' . $row['total_amount'], 0, 1);
    }
}

// Part 3: Details by Invoice
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Details by Invoice', 0, 1);

// Fetch detailed invoice data (example query)
$sql = "SELECT invoice_number, item_name, quantity, price FROM invoices";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data as a table
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(30, 10, 'Invoice #', 1, 0, 'C');
    $pdf->Cell(70, 10, 'Item', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Quantity', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Price', 1, 1, 'C');

    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(30, 10, $row['invoice_number'], 1, 0, 'C');
        $pdf->Cell(70, 10, $row['item_name'], 1, 0);
        $pdf->Cell(30, 10, $row['quantity'], 1, 0, 'C');
        $pdf->Cell(30, 10, '$' . $row['price'], 1, 1, 'C');
    }
}

// Output the PDF
$pdf->Output();

// Close the database connection
$conn->close();
?>
