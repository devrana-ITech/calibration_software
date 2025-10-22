<?php
require_once(__DIR__ . '/tcpdf/tcpdf.php');  // Correct path to TCPDF

// Create new PDF document
$pdf = new TCPDF();

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('John Doe');
$pdf->SetTitle('TCPDF Example');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Add a page
$pdf->AddPage();

// Include header
include('header.php');

// Array of IDs (simulate database results or similar)
$ids = [1, 2, 3]; // You can replace this with your dynamic data, e.g., $row['id']

// Dynamically include content files using a foreach loop
foreach ($ids as $id) {
    // Construct the file name based on the current ID
    $fileName = "content_$id.php";
    
    // Check if the file exists before including to avoid errors
    if (file_exists($fileName)) {
        include($fileName);
    } else {
        // Optionally handle the case where the file does not exist
        echo "File $fileName does not exist.";
    }
}

// Include footer
include('footer.php');

// Output the PDF document
$pdf->Output('example.pdf', 'I');
?>
