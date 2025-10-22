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
        $this->SetFont('freeserif',  'B', 20);  
        $this->Cell(0, 15, $this->company_name, 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('freeserif',  '', 20);
        $this->Cell(0, 10, $this->company_address, 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(5);
    }

    // Page footer
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('freeserif',  'I', 8);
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
$pdf->SetFont('freeserif', '', 11);

// Master section

//john test fetching data start

$query1 = "select wo.*, woc.*, c.* from work_order_chd woc, work_order wo, customer c 
    where woc.customer_id=c.cus_company_code and woc.order_mst_id= wo.order_no and 
    wo.customer_id = c.cus_company_code and woc.`id`=$order_child_no";

$result1 = $conn->query($query1);
$result_data = $result1->fetch_assoc();

//john test fetching data end



$customer_name = $result_data['cus_company_name'];
$customer_add = $result_data['address'];
$certificate = $result_data['certificate'];
$issue_date = $result_data['issue_date'];
$receipt_no = $result_data['receipt_no'];
$due_date = $result_data['due_date'];
$contidion_on_rept = $result_data['contidion_on_rept'];
$issue_date = $result_data['issue_date'];


$customer_address = "Uttara, Dhaka-1230";
$current_date = date('Y-m-d');

$html = '<table cellspacing="0" cellpadding="1" border="0">
    <br><br>
    <tr>
        <td><b>Certificate No :</b> '.$certificate.'</td>
        <td align="right"><b>Date of Issue :</b> '.$issue_date.'</td>
    </tr>
    <tr>
        <td><b>Date of Calibration :</b> '.$certificate.'</td>
        <td align="right"><b>Reco Due Date :</b> '.$due_date.'</td>
    </tr>
    <tr>
        <td><b>Customer Name & Address :</b></td>
        <td align="right"><b>Receipt No :</b> '.$receipt_no.'</td>
    </tr>
    <tr>
        <td>'.$customer_name.'</td>
        <td align="right"><b>Date of Receipt:</b> '.$current_date.'</td>
    </tr>
    <tr>
        <td>'.$customer_add.'</td>
        <td align="right"><b>Condition of Receipt:</b> '.$contidion_on_rept.'</td>    
    </tr>
    <tr>
        <td></td>
        <td align="right"><b>Location :</b> '.$current_date.'</td> 
    </tr>
    <hr>

    <tr>
        <td><b>Details of Test Instrument</b></td>
     
    </tr>
    
    <hr>
    <tr>
        <td><b>Instrument Name :</b> '.$certificate.'</td>
        <td align="right"><b>Serial no :</b> '.$issue_date.'</td>
    </tr>
    <tr>
        <td><b>Model No :</b> '.$certificate.'</td>
        <td align="right"><b>Identification No :</b> '.$issue_date.'</td>
    </tr>

    <tr>
        <td><b>Manufacturer :</b> '.$certificate.'</td>
        <td align="right"><b>Range:</b> '.$current_date.'</td>
    </tr>
    
    <tr>
        <td><b>Work Instruction :</b> '.$certificate.'</td>
        <td align="right"><b>Resolution :</b> '.$current_date.'</td>    
    </tr>
    
    <tr>
        <td><b>Environmental Details :</b> '.$certificate.'</td>
        <td align="right"><b>Relative Humidity :</b> '.$issue_date.'</td>    
    </tr>
    <tr>
        <td></td>    
    </tr>
    <hr>
    <tr>
        <td><b>Traceability Statement</b></td>
        
    </tr>
     <hr>
    <tr>
        <td><b>Date of Calibration :</b> '.$certificate.'</td>
        <td align="right"><b>Reco Due Date :</b> '.$issue_date.'</td>
    </tr>
    <tr>
        <td><b>Customer Name & Address :</b></td>
        <td align="right"><b>Receipt No :</b> '.$issue_date.'</td>
    </tr>

    <tr>
        <td>'.$customer_name.'</td>
        <td align="right"><b>Date of Receipt:</b> '.$current_date.'</td>
    </tr>
    
    <tr>
        <td>'.$customer_add.'</td>
        <td align="right"><b>Condition of Receipt:</b> '.$current_date.'</td>    
    </tr>
    
    <tr>
        <td></td>
        <td align="right"><b>Location :</b> '.$issue_date.'</td>    
    </tr> 
    
        <tr>
            <td></td>    
        </tr>
            <hr>
        <tr>
            <td><b>Calibration Result john</b></td>
        </tr>   
        <tr>
            <td></td>    
        </tr>
</table><br><br>';

// Masud bhai September 18, 2024

// table for traceability


/*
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


    
    

//<!-- traceabilioty -->

		  $html .= '<table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">';
		  $html .= '<tr style="border:1px solid #ccc; width:800px">';
		  $html .= '<th class="text-center">Traceability Statement john john </th>';
		  $html .= '</tr>';
		
			$sid="select distinct service_id from work_order_chd where 	order_mst_id=20 and eq_uuc= 828 order by id"; 
			$sid_res=mysqli_query($conn,$sid);
			while($sid_r=mysqli_fetch_array($sid_res))
				{
				    $service_id=$sid_r['service_id'];  //echo $service_id;echo'<br>';
				    
				    $qry=$conn->query("SELECT scm.standard_traceability 
				    FROM std_cal_msts scm, work_order_chd woc 
				    where scm.eq_id = woc.eq_standard AND woc.order_mst_id='".$_GET['work_order_id']."' AND
				    woc.eq_uuc='".$_GET['uuc']."' AND scm.delete_cd = 'Y' AND
				    woc.service_id='".$service_id."' order by scm.id DESC");
				    while($r= $qry->fetch_assoc()){
				
				$html .= '<tr>';
					$html .= '<td class="text-left" style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;">';

					 echo $r['standard_traceability'];
				$html .= '</td>';
				$html .= '</tr>';
				}
				}
			$html .= '</table>';
			
			$html .= '<br>';
			$html .='<table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">';
				$html .='<tr>';
					$html .='<th class="text-center" style="border-right:1px solid #ccc;">Standard Instrument</th>';
					$html .='<th class="text-center" style="border:1px solid #ccc;">ID/Serial</th>';
					$html .='<th class="text-center" style="border:1px solid #ccc;">Certificate Number</th>';
					$html .='<th class="text-center" style="border:1px solid #ccc;">Reco. Due Date</th>';
				$html .='</tr>';
				
				    $sid1="select distinct service_id from work_order_chd where 	order_mst_id='".$_GET['work_order_id']."'";
    				$sid1_res=mysqli_query($conn,$sid1);
    				while($sid1_r=mysqli_fetch_array($sid1_res)){
    				    $service_id1=$sid1_r['service_id'];
				    $qry = $conn->query("SELECT scm.id, scm.eq_id, scm.standard_used_details, scm.support_instrument_serial, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration,eq.eq_name 
				    FROM std_cal_msts scm, work_order_chd woc, equipment eq
				    where scm.eq_id = woc.eq_standard AND
				    scm.eq_id=eq.id AND
				    woc.order_mst_id='".$_GET['work_order_id']."' AND
				    woc.eq_uuc='".$_GET['uuc']."' AND scm.delete_cd = 'Y' AND
				    woc.service_id='".$service_id1."' order by scm.id DESC"); 
				    
				    while($row1= $qry->fetch_assoc()){
				       $certificate2=$row1['certificate_no'];
				
				$html .='<tr>';
					$html .='<td style="border:1px solid #ccc;text-align:left"> echo "&nbsp;"; echo $row1["eq_name"]; </td>';
					$html .='<td style="border:1px solid #ccc;text-align:center"> echo $row1["support_instrument_serial"]; </td>';
					$html .='<td style="border:1px solid #ccc;text-align:center">  echo $certificate2; </td>';
					$html .='<td style="border:1px solid #ccc;text-align:center">';
                    $orgDate3 = $row1['RecommendedDateforNextCalibration'];  
                    $newDate3 = date("d-m-Y", strtotime($orgDate3));
					echo $newDate3; 
					$html .='</td>';
				$html .='</tr>';
				}} 
			$html .='</table>';
			$html .='<table style="height:5px"></table>';
	//result 		
			//service query for test by Masud//
		    $sn = $conn->query("SELECT woc.id, se.id,se.service_name,woc.service_id 
		    FROM work_order_chd woc , service se 
		    WHERE woc.service_id=se.id AND woc.order_mst_id ='".$_GET['work_order_id']."' AND 
		    woc.eq_uuc='".$_GET['uuc']."'" );
            
        	foreach( $sn as $meta ){
        	$parameter=$meta['service_name'];
		    $sid=$meta['service_id'];
		
			$p='report_structures/'.$sid.'.php'; //echo $p;
			include($p);
		
			$html .='<table style="height:5px"></table>';
			} 
//end of result
*/


    
    
    
    


// Table section
// Table section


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
