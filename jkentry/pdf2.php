<?php
// Include TCPDF library
require_once('tcpdf/tcpdf.php');

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information and properties
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('PDF Report');
$pdf->SetSubject('Generating PDF Report with TCPDF');
$pdf->SetKeywords('PDF, report, TCPDF, PHP, MySQL');

// Set default header data
$pdf->SetHeaderData('', 0, 'Report Header', '');

// Set default header font
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Set font
$pdf->SetFont('helvetica', '', 10);

// Add a page
$pdf->AddPage();

// Fetch data from MySQL (Assuming you have already fetched data into $rows array)
// Example data for demonstration
$rows = array(
    array('Name' => 'John Doe', 'Age' => 30),
    array('Name' => 'Jane Smith', 'Age' => 25),
    // Add more rows as needed
);

// Output data in a table
$html = '<h1>Report Data</h1>';
$html .= '<table border="1">';
$html .= '<tr><th>Name</th><th>Age</th></tr>';
foreach ($rows as $row) {
    $html .= '<tr><td>'.$row['Name'].'</td><td>'.$row['Age'].'</td></tr>';
}
$html .= '</table>';

// Output logo image from database (Replace $logoData with actual logo data)
$logoData = 'Dysin-Logo.png'; // Fetch logo data from your database
$pdf->Image('@'.$logoData, 15, 10, 30, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

// Write HTML content to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Set footer content
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->setFooterData(array(0,64,0), array(0,64,128));

// Add a page number
$pdf->AliasNbPages();
$pdf->Cell(0, 10, 'Page '.$pdf->getAliasNumPage().' of '.$pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');

// Close and output PDF
$pdf->Output('report.pdf', 'D'); // 'D' sends the PDF file inline to the browser

// Exit script
exit;
?>
