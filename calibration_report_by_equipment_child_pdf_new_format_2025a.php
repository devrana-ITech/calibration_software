<?php
require_once('jkentry/tcpdf/tcpdf.php');
include 'config/db.php';

// Get company_code and order_child_no from URL
$company_code = isset($_GET['company_code']) ? intval($_GET['company_code']) : 100;
$order_child_no = isset($_GET['order_child_no']) ? intval($_GET['order_child_no']) : 51;
$user_id = isset($_GET['uid']) ? intval($_GET['uid']) : 500;
$com=$company_code;
// Fetch company details from database
$company_query = "SELECT `Company_Name`, `Company_Address` FROM `company_msts` WHERE `Company_Code` = $company_code";
$company_result = $conn->query($company_query);
$company = $company_result->fetch_assoc();
$company_name = $company['Company_Name'];
$company_address = $company['Company_Address'];
$yearin=date("Y");
$today=date("d-m-Y");

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {
    public $company_name;
    public $company_address;
    public $header_table_html = '';
    public $footer_signature_html = '';
    public $last_footer_signature_html = '';
    public $isFinished = false;

    public function __construct($company_name, $company_address) {
        parent::__construct();
        $this->company_name = $company_name;
        $this->company_address = $company_address;
    }

    // Page header
    public function Header() {
        $image_file = 'uploads/print_logo.jpg';
        $logoPath = 'uploads/dysin_logo.jpg';
        $IsoPath = 'uploads/ISO.jpg';
        
        $this->Image($logoPath,110, 8, 20, '', 'JPG', 'true', 'T', false, 300, '', false, false, 0, false, false, false);
        $this->Image($IsoPath,16, 8, 30, '', 'JPG', 'true', 'T', false, 300, '', false, false, 0, false, false, false);
        
        $this->SetXY(72, 20);
        $this->SetFont('helvetica',  'B', 14);  
        $this->Cell(13, 27, 'Calibration Certificate', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        
        // Something Change by (Rana) (Add "DYSIN International Ltd.")
        
        $this->SetXY(4.5, 10);
        $this->SetFont('helvetica',  'B', 14); 
        $this->Cell(322, 9, 'DYSIN International Ltd.', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  'B', 11); 
        $this->Cell(296, 9, 'Calibration Laboratory', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  '', 9);
        $this->Cell(315, 9,'Skylark Point (11th Floor), 24/A Bijoynagar,', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  '', 9);
        $this->Cell(317, 9,'175 S.S Nazrul Islam Saranee, Dhaka-1000,', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  '', 9);
        $this->Cell(273, 9,'Bangladesh.', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        
        
        // Add vertical line in header after bab, headline, logo
        
         $this->SetLineWidth(0.3);
         //$this->Ln(1);
         $this->Line(50.7, 5, 50.7, 33.5);
         $this->Line(105, 5, 105, 33.5);
         $this->Line(135.7, 5, 135.7, 33.5);
        
        // Add horizontal line after header
        $this->SetLineWidth(0.3);
        $this->Ln(1);
        $this->Line(11, $this->GetY(), 200, $this->GetY());
        $this->Ln(-5); //john hide it 14/10/2025
        
        // Draw border around the entire page
        $this->Rect(11, 5, 189, 287);
        
        // Output the repeating header table on all pages except first
        if (!empty($this->header_table_html) && $this->getPage() > 1) {
            $this->SetFont('helvetica',  '', 10);
            $this->Setx(12);
            $this->Ln(5);
            $this->writeHTML($this->header_table_html, true, false, true, false, '');
            
           // $this->Ln(10);
           
        }
    }
    
    
    
    // Page footer
    public function Footer() {
        $this->SetFont('helvetica',  '', 10);
        // Output the footer signature on all pages except the Last one
        if (!empty($this->last_footer_signature_html) && $this->isFinished)   {
            //$this->SetY($this->GetY());
            $this->writeHTML($this->last_footer_signature_html, true, false, true, false, '');
        }
        // Output the footer signature on the Last one
         else    {
            $this->SetY(-70);
            $this->writeHTML($this->footer_signature_html, true, false, true, false, '');
        }

        
        
        // Original footer content
        $this->SetY(-15);
        $this->Line(11, $this->GetY(), 200, $this->GetY());
        $this->SetFont('helvetica',  '', 9);
        $this->Cell(0, 8, 'Phone # 880-2-4831 6260, 831 2049, FAX: 880-2-9348682, Email: calibration@dysin.com, www.dysin.com', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->SetY(-10);
        $this->SetFont('helvetica',  'B', 9);
        //$this->Cell(0, 8, 'Laboratory: 2/K, Road-04, Plot-19, Rupnagar I/A, Mirpur, Dhaka-1216.', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->SetFont('helvetica',  'B', 9);
       // $this->Cell(15, 8, 'Page '.$this->getAliasNumPage().' of '.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
    }
    
    // Add watermark
    public function AddWatermark() {
        $this->SetAlpha(0.1);
        $logoPath = 'uploads/dysin_logo.jpg';
        $image_file = 'uploads/dysin_logo.jpg';
        $this->Image($logoPath, 50, 100, 100, '', 'JPG', 'true', '', false, 300, '', false, false, 0, false, false, false);
        $this->SetAlpha(1);
    }
}

// Create new PDF document
$pdf = new MYPDF($company_name, $company_address);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Turret Global');
$pdf->SetTitle('Customer Data');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(10, 33.5, 9);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(70);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 70);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Master section
$customer_name0 = "Rezaul Karim";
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
$today = date('d-m-Y');

//Fetching data for Header Text and Footer Text
$query_msts = "SELECT *, concat( DATE_FORMAT(`issue_date`, '%Y'), '/', DATE_FORMAT(`issue_date`, '%m'), '/', `offer_id`,'/', `revision_no`) as sn from offer_msts where id= '$order_child_no'";
$result_msts=mysqli_query($conn,$query_msts);
while($row_msts=mysqli_fetch_array($result_msts)){
    $offer_headline=$row_msts['offer_headline'];
    $offer_header=$row_msts['offer_header'];
    $offer_footer=$row_msts['offer_footer'];
    $receipt_no=$row_msts['receipt_no'];
    $sn=$row_msts['sn'];
    $offer_id1=$row_msts['offer_id'];
}

// Table section
$qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_1'";
$result1=mysqli_query($conn,$qry1);
while($row_1=mysqli_fetch_array($result1)){
    $text=$row_1['text'];
}

//company address
$cname="SELECT cu.cus_company_name,cu.address,cu.poc from customer cu, offer_msts om where  om.customer_id=cu.cus_company_code  and om.id='".$_GET['work_order_id']."'";
$cname_res=mysqli_query($conn,$cname);
while($cname_row=mysqli_fetch_array($cname_res)){
    $com_name=$cname_row['cus_company_name'];
    $com_address=$cname_row['address'];
    $poc=$cname_row['poc'];
}

//form order_child
$d="SELECT *, CONCAT(LEFT(receipt_no, 11), SUBSTRING_INDEX(receipt_no, '/', -1)) AS rcptno from work_order_chd woc, equipment e 
where 
woc.eq_uuc=e.id AND
woc.customer_id='".$_GET['cusID']."' AND woc.id='".$_GET['id']."'";
$resd=mysqli_query($conn,$d);
while($d_r=mysqli_fetch_array($resd)){
    $issue_date=$d_r['issue_date'];
    $due_date=$d_r['due_date'];
    $reviewed_by=$d_r['reviewed_by']; 
    $approved_by=$d_r['approved_by'];
    $signature=$d_r['signature'];
    $woid=$d_r['id'];
    $receipt_no1=$d_r['receipt_no'];
    $receipt_no=$d_r['rcptno'];
    $certificate=$d_r['certificate'];
    $unit=$d_r['unit'];
    $issue_date=$d_r['issue_date'];
    $due_date=$d_r['due_date'];
    $received_date=$d_r['received_date'];
    $validity_days=$d_r['validity_days'];
    $order_recv=$d_r['order_recv'];
    $calibration_date=$d_r['calibration_date'];
    $location=$d_r['location'];
    $contidion_on_rept=$d_r['contidion_on_rept'];
    $eq_name=$d_r['eq_name'];
    $serial=$d_r['eq_serial'];
    $model=$d_r['eq_model'];
    $identification=$d_r['eq_itentification_no'];
    $manufacturer=$d_r['eq_manufacturer'];
    $range=$d_r['eq_range'];
    $woin=$d_r['work_instruction_no'];
    $resolution=$d_r['eq_resolution'];
    
    $relative_humidity=$d_r['relative_humidity'];
    $temparature=$d_r['temperature'];
    $temperature_unit=$d_r['temperature_unit'];
    $relative_humidity_unit=$d_r['relative_humidity_unit'];
    $calibrator_id=$d_r['calibrated_by'];
    $assigner_id=$d_r['assign_to'];
    $reviewer_id=$d_r['reviewed_by'];
    $approver_id=$d_r['approved_by'];
    
    $eq_unit=$d_r['eq_unit'];
} 

$orgDate = $issue_date;  
$newDate = date("j-M-Y", strtotime($orgDate)); 

$orgDate1 = $due_date;
$orgDateR = date("j-M-Y", strtotime($orgDate1)); 

$orgDate2 = $calibration_date;  
$newDate2 = date("j-M-Y", strtotime($orgDate2));  

$orgDate3 = $received_date;  
$newDate3 = date("j-M-Y", strtotime($orgDate3)); 

// Create the repeating header table HTML
$header_table_html = '<table border="1" cellspacing="0" cellpadding="0" >
            <tr>
                <td style="width:66%;text-align:left">&nbsp;Form # WF/QAP/07/DR/RR/01/02</td>
                <td style="width:34%;text-align:left; float:right;">&nbsp;Page '.$pdf->getAliasNumPage().' of '.$pdf->getAliasNbPages().'</td>
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Certificate No </td>
                <td style="width:29%;text-align:left">&nbsp;'.$certificate.'</td>
                <td style="width:16%;text-align:left">&nbsp;Date of Issue</td>
                <td style="width:34%;text-align:left">&nbsp;'.$newDate.'</td>
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Date of Calibration </td>
                <td style="width:29%;text-align:left">&nbsp;'.$newDate2.'</td>
                <td style="width:16%;text-align:left">&nbsp;Reco Due Date</td>
                <td style="width:34%;text-align:left">&nbsp;'.$orgDateR.'</td>
            </tr>
            
        </table>';

// Set the header table HTML to the PDF object for repeating on all pages
$pdf->header_table_html = $header_table_html;

// Create the footer signature HTML
$baseref = ''; // Define baseref variable

$footer_signature_html = '<table style="border: 0px solid black; padding: 10px;"> 
            <tr><td width="33%" align="left"> &nbsp;Calibrated by <br>';
    $sql_2="select name,signature,designation from users where 	id='".$assigner_id."' order by id DESC";
    $result_2=mysqli_query($conn,$sql_2);
    while($rows=mysqli_fetch_array($result_2)){
        $n2=$rows['name'];
        $s2=$rows['signature'];
        $d2=$rows['designation'];
    }
$footer_signature_html .='&nbsp;<img src="'.$baseref.'uploads/'.$s2.'" height="100" width="150"><br>'.$n2.'<br>'.$d2.'</td>
        <td valign="top" width="33%">Reviewed by <br>'; 
    $sql_3="select name,signature,designation 
        from users 
        WHERE 	
        id= '".$reviewer_id."' ";
    $result_3=mysqli_query($conn,$sql_3);
    while($rows3=mysqli_fetch_array($result_3)){
        $n3=$rows3['name'];
        $s3=$rows3['signature'];
        $d3=$rows3['designation'];
    }
$footer_signature_html .='&nbsp;<img src="'.$baseref.'uploads/'.$s3.'" height="100" width="150"><br>'.$n3.'<br>'.$d3.'</td>
        <td valign="top" width="33%" align="left" >Approved by <br>';
    $sql_4="select name,signature,designation 
        from users 
        WHERE 	
        id= '".$approver_id."' ";
    $result_4=mysqli_query($conn,$sql_4);
    while($rows4=mysqli_fetch_array($result_4)){
        $n4=$rows4['name'];
        $s4=$rows4['signature'];
        $d4=$rows4['designation'];
    }
$footer_signature_html .='&nbsp;<img src="'.$baseref.'uploads/'.$s4.'" height="100" width="150"><br>'.$n4.'<br>'.$d4.'</td>
    </tr>
    
    
    <tr>
        <td colspan="3" style="border:0px solid #ccc;">&nbsp;';
    $sql_3="select * from company_msts where Company_Code='100'";
    $result_3=mysqli_query($conn,$sql_3);
    while($row_3=mysqli_fetch_array($result_3)){
        $phone=$row_3['Company_Phone'];
        $email=$row_3['Company_Email'];
        $fax=$row_3['Company_Fax'];
        $url=$row_3['url'];
    }
$footer_signature_html .='</tr>
    

</table>';


// Set the footer signature HTML to the PDF object for repeating on all pages
$pdf->footer_signature_html = $footer_signature_html;



// Create the Last footer signature HTML
$baseref = ''; // Define baseref variable

$last_footer_signature_html = '<table style="border: 0px solid black; padding: 10px;"> 
            <tr><td width="33%" align="left"> &nbsp;Calibrated by <br>';
    $sql_2="select name,signature,designation from users where 	id='".$assigner_id."' order by id DESC";
    $result_2=mysqli_query($conn,$sql_2);
    while($rows=mysqli_fetch_array($result_2)){
        $n2=$rows['name'];
        $s2=$rows['signature'];
        $d2=$rows['designation'];
    }
$last_footer_signature_html .='&nbsp;<img src="'.$baseref.'uploads/'.$s2.'" height="60px" width="100px"><br>'.$n2.'<br>'.$d2.'</td>
        <td valign="top" width="33%">Reviewed by <br>'; 
    $sql_3="select name,signature,designation 
        from users 
        WHERE 	
        id= '".$reviewer_id."' ";
    $result_3=mysqli_query($conn,$sql_3);
    while($rows3=mysqli_fetch_array($result_3)){
        $n3=$rows3['name'];
        $s3=$rows3['signature'];
        $d3=$rows3['designation'];
    }
$last_footer_signature_html .='&nbsp;<img src="'.$baseref.'uploads/'.$s3.'" height="60px" width="100px"><br>'.$n3.'<br>'.$d3.'</td>
        <td valign="top" width="33%" align="left" >Approved by <br>';
    $sql_4="select name,signature,designation 
        from users 
        WHERE 	
        id= '".$approver_id."' ";
    $result_4=mysqli_query($conn,$sql_4);
    while($rows4=mysqli_fetch_array($result_4)){
        $n4=$rows4['name'];
        $s4=$rows4['signature'];
        $d4=$rows4['designation'];
    }
$last_footer_signature_html .='&nbsp;<img src="'.$baseref.'uploads/'.$s4.'" height="60px" width="100px"><br>'.$n4.'<br>'.$d4.'</td>
    </tr>
    
    <tr>
        <td colspan="3" style="border:0px solid #ccc; padding: 10px;">&nbsp;';
    $sql_3="select * from company_msts where Company_Code='100'";
    $result_3=mysqli_query($conn,$sql_3);
    while($row_3=mysqli_fetch_array($result_3)){
        $phone=$row_3['Company_Phone'];
        $email=$row_3['Company_Email'];
        $fax=$row_3['Company_Fax'];
        $url=$row_3['url'];
    }
$last_footer_signature_html .='</tr>
    
    <tr>
    <td colspan="3" style="padding-left:20px; padding-top:5px; padding-bottom:5px;">
        &nbsp;Any complain about calibration will not be acceptable after one month from date of issuing of said certificate
    </td>
</tr>
<tr>
    <td colspan="3" style="padding:10px 10px 5px 20px;">
        &nbsp;The certificate shall not be reproduced except in full without the approval of Dysin International Ltd. Calibrated
    </td>
</tr>
<tr>
    <td colspan="3" style="padding:5px 10px 10px 20px;">
        &nbsp;laboratory
    </td>
</tr>
   
    
    <tr>
        <td width="33%">&nbsp;</td>
        <td width="34%" style="text-align: center"><b>----End of Calibration Certificate----</b></td>
        <td width="33%">&nbsp;</td>
    </tr>
</table>';



// Set the footer signature HTML to the PDF object for repeating on all pages

$pdf->last_footer_signature_html = $last_footer_signature_html;

// Start building the main content HTML
$html = '';

// Output header table on first page
$html .= $header_table_html;

// Add space after header table
//$html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';

//Details of Test Instrument Information
$html .= '<table border="1">
            
            <tr>
                <td style="width:50%;text-align:left" colspan="2">&nbsp;Customer Name and Address</td>
                <td style="width:16%;text-align:left">&nbsp;Receipt No.</td>
                <td style="width:34%;text-align:left">&nbsp;'.$receipt_no.'</td>
            </tr>
            <tr>
                <td style="width:50%; text-align:left" colspan="2">&nbsp;<b>'.$com_name.'</b><br>&nbsp;'.$com_address.'</td>
                <td width="50%" colspan="2" align="left" cellpadding="0" cellspacing="0"><table cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width:100%;">
                        <tr>
                            <td width="32%" style="border-right:1px solid #000;border-bottom: 1px solid #000;">&nbsp;Date of Receipt</td>
                            <td width="68%" style="border-bottom: 1px solid #000;">&nbsp;'.$newDate3.'</td>
                        </tr>
                        <tr>
                            <td width="32%" style="border-right:1px solid #000;border-bottom: 1px solid #000;">&nbsp;Condition of Recp.</td>
                            <td width="68%" style="border-bottom: 1px solid #000;">&nbsp;'.$contidion_on_rept.'</td>
                        </tr>
                        <tr>
                            <td width="32%" style="border-right:1px solid #000;border-bottom: 0px solid #000;">&nbsp;Location</td>
                            <td width="68%" style="border-bottom: 1px solid #000;">&nbsp;'.$location.'</td>
                        </tr>
                    </table></td>
            </tr>
            
            <tr>
                <td style="width:100%;text-align:center" colspan="4"><b>Details of Test Instrument</b></td>
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Instrument Name</td>
                <td style="width:29%;text-align:left">&nbsp;'.$eq_name.'</td>
                <td style="width:16%;text-align:left">&nbsp;Serial No</td>
                <td style="width:34%;text-align:left">&nbsp;'.$serial.'</td>
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Model No.</td>
                <td style="width:29%;text-align:left">&nbsp;'.$model.'</td>
                <td style="width:16%;text-align:left">&nbsp;Identification No.</td>
                <td style="width:34%;text-align:left">&nbsp;'.$identification.'</td> 
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Manufacturer</td>
                <td style="width:29%;text-align:left">&nbsp;'.$manufacturer.'</td>
                <td style="width:16%;text-align:left">&nbsp;Range</td>
                <td style="width:34%;text-align:left">&nbsp;'.$range.'</td> 
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Work Instruction No.</td>
                <td style="width:29%;text-align:left">&nbsp;'.$model.'</td>
                <td style="width:25%;text-align:left">&nbsp;Resolution in '.$eq_unit.'</td> 
                <td style="width:25%;text-align:left">&nbsp;'.$resolution.'</td> 
                
            </tr>
        </table>';
// End of Details of Test Instrument Info
//$html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';

// Environmental Info
 $html .= '<table border="1">
            <tr>
                <td style="width:100%;text-align:center" colspan="4"><b>Environmental Details</b></td>
            </tr>
            <tr>
                <td style="width:21%;text-align:left">&nbsp;Relative Humidity</td>
                <td style="width:29%;text-align:left">&nbsp;'.$relative_humidity.' '.$relative_humidity_unit.'</td>
                <td style="width:16%;text-align:left">&nbsp;Temparature</td>
                <td style="width:34%;text-align:left">&nbsp;'.$temparature.' '.$temperature_unit.'</td>
            </tr>
        </table>';
//End of Environmental info

//$html .='<h6 style="font-size:5vw">&nbsp;</h6>';

// Standard Equipment Info
$html .= '<table border="1" height="150px">
                <tr>
                <td style="width:100%;text-align:center" colspan="5"><b>Details of Standard / Reference Instrument</b></td>
            </tr>
            <thead>
            <tr>
				<th class="text-center" style="width:18%;text-align:center">Standard Instrument</th>
				<th class="text-center" style="width:15%;text-align:center">ID/Serial</th>
				<th class="text-center" style="width:23%;text-align:center">Certificate Number</th>
				<th class="text-center" style="width:12%;text-align:center">Re. D. Date</th>
				<th class="text-center" style="width:32%;text-align:center">Traceability</th>
			</tr>
			</thead>';
    $qry = $conn->query("SELECT scm.id, scm.eq_id, scm.standard_used_details, eq.eq_itentification_no as support_instrument_serial,eq.eq_serial, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration,eq.eq_name, scm.standard_traceability 
            FROM 
            	`master_reference_data` mrd,  (SELECT * FROM std_cal_msts WHERE id IN ( SELECT MAX(id) FROM std_cal_msts GROUP BY eq_id )) scm, equipment eq,  work_order_chd woc
            WHERE 
            	mrd.mr_eq_id=scm.eq_id AND
                eq.id=scm.eq_id AND
               
                mrd.order_no = woc.order_mst_id AND
                mrd.order_child_no = woc.id and
            	mrd.`order_no`='".$_GET['work_order_id']."' 
            	AND uuc_e_id='".$_GET['uuc']."'  order by mrd.`order_child_no`, mrd.`id` asc ");
    
    while($row1= $qry->fetch_assoc()){
       $certificate2=$row1['certificate_no'];
       $standardEq=$row1['eq_name'];
       $support_instrument_serial=$row1['support_instrument_serial'];
       $eq_serial=$row1['eq_serial'];
       $orgDate3 = $row1['RecommendedDateforNextCalibration'];  
       $newDate3 = date("d-m-Y", strtotime($orgDate3)); 
       $traceability = $row1['standard_traceability']; 
       $rd = $newDate3;  
       $RecoDate = date("j-M-Y", strtotime($rd));  
       
       if (!empty($support_instrument_serial) && !empty($eq_serial)) {
            $combined_serial = $support_instrument_serial . ' / ' . $eq_serial;
            } elseif (!empty($support_instrument_serial)) {
                $combined_serial = $support_instrument_serial;
            } elseif (!empty($eq_serial)) {
                $combined_serial = $eq_serial;
            } else {
                $combined_serial = null;
            }
      
$html .= '<tbody>
<tr>
	<td style="width:18%;text-align:center;vertical-align:middle;">'.$standardEq.'</td>
	<td style="width:15%;text-align:center;vertical-align:middle;">'.$combined_serial.'</td>
	<td style="width:23%;text-align:center;vertical-align:middle;">'.$certificate2.'</td>
	<td style="width:12%;text-align:center;vertical-align:middle;">'.$RecoDate.'</td>
	<td style="width:32%;text-align:center;vertical-align:middle;">'.$traceability.'</td>
</tr>
</tbody>';
}
$html .= '</table>';

//End of Standard Equipment info
//$html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';

//FETCHING DATA

//service query for test by Masud//
$sn = $conn->query("SELECT woc.id as wid, se.id,se.service_name,woc.service_id 
FROM work_order_chd woc , service se 
WHERE woc.service_id=se.id AND woc.order_mst_id ='".$_GET['work_order_id']."' AND 
woc.eq_uuc='".$_GET['uuc']."'" );

foreach( $sn as $meta ){
$parameter=$meta['service_name'];
$sid=$meta['service_id'];
$wid=$meta['wid']; 

$p='report_structures/'.$sid.'.php';

$pdf->SetMargins(11, 46.7, 9);
include($p);

//$html .='<table><tr><td style="height:5px">&nbsp;</td></tr></table>';
}

$html .='<h6 style="font-size:1vw">&nbsp;</h6>';
$html .='<h6 style="font-size:1vw">&nbsp;</h6>';
//Remarks

$html .='<table style="width:100%; font-weight:normal;" cellspacing="0" cellpadding="0">
<tbody>
    <tr><td>&nbsp;<b>Remarks :</b> </td></tr>
    <tr><td>&nbsp;&nbsp;&nbsp;i) The Expanded uncertainty is calculated at a 95% confidence level with coverage factor k=2 </td></tr>
       <tr><td>&nbsp;&nbsp;&nbsp;ii) Calibration result only applicable for the submitted item</td></tr>
    <tr><td>&nbsp;&nbsp;&nbsp;iii) Calibration points are taken as per customer request  </td></tr>
    <tr><td>&nbsp;&nbsp;&nbsp;iv) The Certificate is issued subject as per customer request</td></tr>
 </tbody>
</table>';

// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// Set the custom flag to true after all content is added
$pdf->isFinished = true;

// john output file naming 
$output_filename=$com_name.' '.$offer_id1.''.'.pdf'; 

// Close and output PDF document
$pdf->Output($output_filename, 'I');
?>