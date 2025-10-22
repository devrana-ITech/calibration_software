<?php
require_once('tcpdf/tcpdf.php');

// Extend TCPDF with custom header and footer
class CustomPDF extends TCPDF {
    // Header
    public function Header() {
        // Set font
        $this->SetFont('helvetica', 'B', 12);

        // Title
        $this->Cell(0, 10, 'Report Title', 0, false, 'C', 0, '', 0, false, 'M', 'M');

        // Logo image
        $image_file = 'Dysin-Logo.png'; // Path to your logo image
        $this->Image($image_file, 10, 5, 30, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

        // Line break
        $this->Ln(20);
    }

    // Footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);

        // Set font
        $this->SetFont('helvetica', 'I', 8);

        // Page number
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// Create new PDF document
$pdf = new CustomPDF();

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Sample PDF Report');
$pdf->SetSubject('Generating PDF in PHP');
$pdf->SetKeywords('PDF, TCPDF, PHP, Report');

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Sample table data (replace with your MySQL table data)
$data = array(
    array('Column 1 Data', 'Column 2 Data', 'Column 3 Data'),
    array('Data 1', 'Data 2', 'Data 3'),
    // Add more rows as needed
);

// Table header
$header = array('Header 1', 'Header 2', 'Header 3');

// Print table
$pdf->Ln();
$pdf->FancyTable($header, $data);

// Output PDF to browser
$pdf->Output('sample_report.pdf', 'I'); // I: send the file inline to the browser

?>
