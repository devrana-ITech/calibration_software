<?php
// Include the TCPDF library
require_once('tcpdf/tcpdf.php');

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('PDF Report');
$pdf->SetSubject('Generating PDF Report');
$pdf->SetKeywords('PDF, report, data, example');

// Set default header data
$pdf->SetHeaderData('', 0, 'PDF Report', '');

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Fetch data from MySQL
// Example code - Replace with your actual database connection and query

$servername = "localhost";
$username = "tgn24_tucyl";
$password = "{a7Sx.#Mr2%*";
$dbname = "tgn24_tucyl";
$tableName = "steps_entry";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM steps_entry";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        // Output data in the PDF
        $pdf->Write(0, 'Name: ' . $row['name'] . "\n");
        $pdf->Write(0, 'Trial1 ' . $row['trial1'] . "\n");
        // Add more fields as needed
    }
} else {
    $pdf->Write(0, 'No data found');
}

$conn->close();

// Add logo image from database
// Example code - Replace with your actual image retrieval code
$image_data = file_get_contents('/Dysin-Logo.png');
$pdf->Image('@' . $image_data, 15, 15, 30);

// Set footer content
$pdf->setFooterCallback(function($pdf) {
    $page_number = $pdf->getAliasNumPage();
    $total_pages = $pdf->getAliasNbPages();
    $pdf->SetY(-15);
    $pdf->SetFont('helvetica', 'I', 8);
    $pdf->Cell(0, 10, 'Page ' . $page_number . ' of ' . $total_pages, 0, false, 'C', 0, '', 0, false, 'T', 'M');
});

// Close and output PDF
$pdf->Output('example.pdf', 'D');
?>
