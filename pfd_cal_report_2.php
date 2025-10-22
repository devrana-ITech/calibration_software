<?php
// Include the main TCPDF library (search for installation path).
require_once('/jkentry/tcpdf/tcpdf.php');
include 'config/db.php';

// Retrieve company_code and order_child_no from URL parameters
$company_code = isset($_GET['company_code']) ? intval($_GET['company_code']) : 100;
$order_child_nos = isset($_GET['order_child_nos']) ? explode(',', $_GET['order_child_nos']) : [51, 52]; // Example: 51,52

// Fetch company details from the database
$query_company = "SELECT `Company_Name`, `Company_Address` FROM `company_msts` WHERE `Company_Code` = $company_code";
$result_company = $conn->query($query_company);

if ($result_company && $result_company->num_rows > 0) {
    $company = $result_company->fetch_assoc();
    $company_name = $company['Company_Name'];
    $company_address = $company['Company_Address'];
} else {
    $company_name = "Turret Global Company";
    $company_address = "Unknown Address";
}

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {
    public $header_logo = '';
    public $header_name = '';
    public $header_address = '';

    public function Header() {
        // Logo
        $this->Image($this->header_logo, 10, 10, 30);
        // Company Name
        $this->SetFont('helvetica', 'B', 20);
        $this->Cell(0, 15, $this->header_name, 0, true, 'C', 0, '', 0, false, 'M', 'M');
        // Company Address
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, $this->header_address, 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(5);
    }

    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'House 2, Road 7/A, Sector 5, Uttara, Dhaka - 1230, Bangladesh', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().' of '.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
    }

    public function CustomWatermark($imgfile) {
        // Get the current page break margin
        $bMargin = $this->getBreakMargin();
        // Get current auto-page-break mode
        $auto_page_break = $this->AutoPageBreak;
        // Disable auto-page-break
        $this->SetAutoPageBreak(false, 0);
        // Set the starting point for the page content
        $this->setPageMark();
        // Watermark image
        $this->Image($imgfile, 50, 100, 100, '', '', '', '', false, 300, '', false, false, 0);
        // Restore auto-page-break status
        $this->SetAutoPageBreak($auto_page_break, $bMargin);
    }
}

// Create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Customer Data');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Set header data
$pdf->header_logo = 'uploads/dysin_logo.jpg';
$pdf->header_name = $company_name;
$pdf->header_address = $company_address;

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

// Add watermark
$pdf->CustomWatermark('uploads/dysin_logo.jpg');

// Set font
$pdf->SetFont('helvetica', '', 12);

// Master section
$customer_name = "Rezaul Karim";
$customer_address = "Uttara, Dhaka-1230";
$current_date = date('Y-m-d');

$html_master = '<table cellspacing="0" cellpadding="1" border="0">
    <tr>
        <td><b>Customer Name:</b> '.$customer_name.'</td>
        <td align="right"><b>Date:</b> '.$current_date.'</td>
    </tr>
    <tr>
        <td><b>Address:</b> '.$customer_address.'</td>
    </tr>
</table><br><br>';

$pdf->writeHTMLCell(0, 0, '', '', $html_master, 0, 1, 0, true, '', true);

// Loop through each order_child_no and generate a table for each
foreach ($order_child_nos as $order_child_no) {
    $order_child_no = intval($order_child_no);

    // Table section
    $query = "
        SELECT 
            format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.`resolution`,'.',-1))) as std_value, 
            format(vrdt.avg_uuc, length(substring_index(vrdt.`resolution`,'.',-1))) as uuc_value, 
            format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.`resolution`,'.',-1)))), length(substring_index(eeu.`resolution`,'.',-1))) as error, 
            eeu.`exp_uncert`
        FROM 
            `error_exp_uncert` eeu, view_raw_data_t vrdt
        WHERE 
            eeu.`order_child_no`=vrdt.order_child_no AND
            eeu.std_e_id = vrdt.std_e_id AND
            eeu.id=vrdt.id AND
            eeu.specified_value = vrdt.spec_Value AND
            eeu.`order_child_no`=$order_child_no
        ORDER BY vrdt.id;
    ";

    $result = $conn->query($query);

    $html_table = '<h3>Data for Order Child No: '.$order_child_no.'</h3>';
    $html_table .= '<table border="1" cellpadding="4">
        <thead>
            <tr>
                <th>STD Value</th>
                <th>UUC Value</th>
                <th>Error</th>
                <th>Expected Uncertainty</th>
            </tr>
        </thead>
        <tbody>';

    while ($row = $result->fetch_assoc()) {
        $html_table .= '<tr>
            <td>'.$row['std_value'].'</td>
            <td>'.$row['uuc_value'].'</td>
            <td>'.$row['error'].'</td>
            <td>'.$row['exp_uncert'].'</td>
        </tr>';
    }

    $html_table .= '</tbody></table><br><br>';

    // Print text using writeHTMLCell()
    $pdf->writeHTMLCell(0, 0, '', '', $html_table, 0, 1, 0, true, '', true);
}

// Close and output PDF document
$pdf->Output('customer_data2.pdf', 'I');
?>
