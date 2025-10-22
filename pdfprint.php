<?php
require('fpdf.php');

// Create a new PDF instance
class PDF extends FPDF
{
    // Header
    function Header()
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Sample PDF Document', 0, 1, 'C');
        $this->Ln(5);
    }

    // Footer
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

// Create PDF document
$pdf = new PDF();
$pdf->AddPage();

// Add content

// Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Sales Report', 0, 1, 'C');
$pdf->Ln(10);

// Table with sample data
$header = array('Invoice Number', 'Date', 'Amount');
$data = array(
    array('INV001', '2024-05-01', '$500'),
    array('INV002', '2024-05-03', '$750'),
    array('INV003', '2024-05-05', '$620')
);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 220, 255);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(0);
$pdf->SetLineWidth(0.2);

// Header
$w = array(50, 40, 40);
for ($i = 0; $i < count($header); $i++) {
    $pdf->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
}
$pdf->Ln();

// Data
$pdf->SetFont('Arial', '', 12);
foreach ($data as $row) {
    for ($i = 0; $i < count($row); $i++) {
        $pdf->Cell($w[$i], 7, $row[$i], 1, 0, 'C');
    }
    $pdf->Ln();
}

$pdf->Ln(10);

// Add a link
$pdf->SetFont('Arial', 'U', 12);
$pdf->SetTextColor(0, 0, 255);
$pdf->Write(10, 'Click here to visit Google', 'https://www.google.com');

// Output the PDF
$pdf->Output('sample.pdf', 'D'); // 'D' to force download, use 'I' to display in browser
?>
