<?php
// Include the TCPDF library
require_once('jkentry/tcpdf/tcpdf.php');

// Create a custom class extending TCPDF to define header and footer
class MYPDF extends TCPDF {
    // Custom Header
    public function Header() {
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'My Custom Header', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Custom Footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// Create a new PDF document using the custom MYPDF class
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Author Name');
$pdf->SetTitle('TCPDF Report');
$pdf->SetSubject('Report with Header and Footer');

// Set default header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Add a page
$pdf->AddPage();

// Set content font
$pdf->SetFont('helvetica', '', 12);

// Capture PHP file content (use ob_start to buffer the output)
ob_start();
include('create_order_master_details_offer_group_print.php?id=25&cid=4'); // Your PHP file that you want to embed in the PDF
$content = ob_get_clean();

// Print PHP content into the PDF
$pdf->writeHTML($content, true, false, true, false, '');

// Output the PDF
$pdf->Output('output.pdf', 'I');
?>
