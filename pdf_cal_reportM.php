<?php
require_once('jkentry/tcpdf/tcpdf.php');
include 'config/db.php';



// Get company_code and order_child_no from URL
$company_code = isset($_GET['company_code']) ? intval($_GET['company_code']) : 100;
$order_child_no = isset($_GET['order_child_no']) ? intval($_GET['order_child_no']) : 51;

// Fetch company details from database
$company_query = "SELECT `Company_Name`, `Company_Address` FROM `company_msts` WHERE `Company_Code` = $company_code";
$company_result = $conn->query($company_query);
$company = $company_result->fetch_assoc();
$company_name = $company['Company_Name'];
$company_address = $company['Company_Address'];

//Masud

 $u="SELECT * FROM raw_data_t where order_child_no ='".$_GET['order_child_no']."'"; //echo $u;
if(isset($_GET['order_child_no'])){
   
    $user = $conn->query("SELECT * FROM raw_data_t where order_child_no ='".$_GET['order_child_no']."'"); 
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
//$hh="SELECT eq_name,eq_serial FROM equipment where id='".$meta['std_e_id']."'"; echo $hh;
 $testMachine = $conn->query("SELECT * FROM equipment where id='".$meta['std_e_id']."'");
    foreach($testMachine->fetch_array() as $l =>$m){
	$leta[$l] = $m;
    }
$uuc = $conn->query("SELECT * FROM equipment where id='".$meta['uuc_e_id']."'");
    foreach($uuc->fetch_array() as $n =>$o){
	$neta[$n] = $o;
    }

$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
//End

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {
    public $company_name;
    public $company_address;

    public function __construct($company_name, $company_address) {
        parent::__construct();
        $this->company_name = $company_name;
        $this->company_address = $company_address;
    }

    // Page header
    public function Header() {
        $image_file = 'uploads/dysin_logo.jpg';
        $logoPath = 'uploads/dysin_logo.jpg';
        $this->Image($logoPath, 10, 10, 20, '', 'JPG', 'true', 'T', false, 300, '', false, false, 0, false, false, false);
        $this->SetFont('helvetica', 'B', 20);
        $this->Cell(0, 15, $this->company_name, 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, $this->company_address, 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(5);
    }

    // Page footer
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'House 2, Road 7/A, Sector 5, Uttara, Dhaka - 1230, Bangladesh', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().' of '.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
    }

    // Add watermark
    public function AddWatermark() {
        $this->SetAlpha(0.1);
        $logoPath = 'uploads/dysin_logo.jpg';
        $image_file = 'uploads/dysin_logo.jpg';
        $this->Image($logoPath, 50, 50, 100, '', 'JPG', 'true', '', false, 300, '', false, false, 0, false, false, false);
        $this->SetAlpha(1);
    }
}

// Create new PDF document
$pdf = new MYPDF($company_name, $company_address);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Customer Data');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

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
$pdf->AddWatermark();

// Set font
$pdf->SetFont('helvetica', '', 12);

// Master section
$customer_name = "Rezaul Karim";
$customer_address = "Uttara, Dhaka-1230";
$current_date = date('Y-m-d');

$html = '<table cellspacing="0" cellpadding="1" border="0">
    <tr>
        <td><b>Customer Name:</b> '.$customer_name.'</td>
        <td align="right"><b>Date:</b> '.$current_date.'</td>
    </tr>
    <tr>
        <td><b>Address:</b> '.$customer_address.'</td>
    </tr>
</table><br><br>';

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
        eeu.`order_child_no`=$order_child_no AND
        eeu.std_e_id = vrdt.std_e_id AND
        eeu.id=vrdt.id AND
        eeu.specified_value = vrdt.spec_Value AND
        eeu.`order_child_no`=$order_child_no
    ORDER BY vrdt.id;
";

$result = $conn->query($query);

$html .= '<table border="1" cellpadding="4">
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
    $html .= '<tr>
        <td>'.$row['std_value'].'</td>
        <td>'.$row['uuc_value'].'</td>
        <td>'.$row['error'].'</td>
        <td>'.$row['exp_uncert'].'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// Close and output PDF document
$pdf->Output('customer_data.pdf', 'I');

?>
