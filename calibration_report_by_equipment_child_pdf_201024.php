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

    public function __construct($company_name, $company_address) {
        parent::__construct();
        $this->company_name = $company_name;
        $this->company_address = $company_address;
    }

             // Page header
            public function Header() {
                $image_file = 'uploads/print_logo.jpg';
                $logoPath = 'uploads/print_logo.jpg';
                
                // $this->SetY(50);
                $this->Image($logoPath,23, 6, 80, '', 'JPG', 'true', 'T', false, 300, '', false, false, 0, false, false, false);
                
                
                $this->SetXY(110, 10);
                $this->SetFont('helvetica',  'B', 11);  
                $this->Cell(90, 10, 'Calibration Laboratory', 0, true, 'C', 0, '', 0, false, 'M', 'M');
                $this->SetFont('helvetica',  'B', 9);
                $this->Cell(280, 8,'Skylark Point (11th Floor), 24/A Bijoynagar,', 0, true, 'C', 0, '', 0, false, 'M', 'M');
                $this->SetFont('helvetica',  'B', 9);
                $this->Cell(280, 8,'175 S.S Nazrul Islam Saranee, Dhaka-1000,', 0, true, 'C', 0, '', 0, false, 'M', 'M');
                $this->SetFont('helvetica',  'B', 9);
                $this->Cell(285, 8,'Bangladesh.', 0, true, 'C', 0, '', 0, false, 'M', 'M');
                //$this->Ln(5);
                
                // Add horizontal line after header
                // Set the line thickness (e.g., 0.5mm)
                $this->SetLineWidth(0.3);
        
                // Draw the line with the specified thickness
               
                $this->Ln(3);
                $this->Line(0, $this->GetY(), 210, $this->GetY());
                $this->Ln(5);
                
                // John to Draw the rectangle (border) around the header
               // $this->Rect(8, 2, 190, 28);
            
                // example  $this->Rect($headerX, $headerY, $headerWidth, $headerHeight);
                
                
                
            }
        
            // Page footer
            public function Footer() {
                $this->SetY(-15);
                 // Add horizontal line after header
                
                $this->Line(0, $this->GetY(), 210, $this->GetY());
                
                $this->SetFont('helvetica',  '', 8);
                $this->Cell(0, 8, 'Tel: +880 9638990088, 8316729, 9335060 Fax: 880-2-9348682, 8361364 E-Mail: calibration@dysin.com', 0, false, 'C', 0, '', 0, false, 'T', 'M');
                $this->SetY(-10);
                $this->SetFont('helvetica',  'B', 8);
                $this->Cell(0, 8, 'Laboratory: 2/K, Road-04, Plot-19, Rupnagar I/A, Mirpur, Dhaka-1216.', 0, false, 'C', 0, '', 0, false, 'T', 'M');
                //$this->SetY(-15);
                $this->SetFont('helvetica',  'B', 8);
                $this->Cell(15, 8, 'Page '.$this->getAliasNumPage().' of '.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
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
        //$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT); // this was the original line where all the figure are default.
        
        // Set top margin to leave space for the header
        $pdf->SetMargins(PDF_MARGIN_LEFT, 31, PDF_MARGIN_RIGHT); // Left(example 10), Top (example 32), Right margins (example 10) (adjust top as needed)
        
        
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        
        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        
        // Set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        // Add a page
        $pdf->AddPage();
        //$pdf->AddWatermark();
        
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

    // Date title and ref no section <td align="right" valign="bottom"><b>S/N: '.$receipt_no.''.$order_child_no.'/'.$revision_no.'</b></td>
    
    $html .= '<table cellspacing="0" cellpadding="0" border="0" width="88%">
        <tr>
            <td width="30%" align="left" valign="bottom"><b>Date : '.$today.'</b></td>';
            if($offer_headline){
            $html .= '<td width="50%" align="center"  style="font-weight:bold;font-size:12pt;" >'.$offer_headline.'</td>';
            }else{
            $html .= '<td width="50%" align="center"  style="font-weight:bold;font-size:12pt;" >Price offer for Calibration</td>';
            }
            $html .= '<td align="right" valign="bottom"><b>S/N: '.$sn.'</b></td>
        </tr>
    </table>
    <hr><h6 style="font-size:1vw">&nbsp;</h6>';
    
    // space generator JOHN  <p style="font-size:2px">&nbsp;</p>
    // space generator JOHN option 2  <h6 style="font-size:1vw">&nbsp;</h6>
    
    // End of Date title and ref no section
    
    
    // Table section
    
    $qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_1'";
        $result1=mysqli_query($conn,$qry1);
        while($row_1=mysqli_fetch_array($result1)){
            $text=$row_1['text'];
        }
    
        

    
                            
    $query = "  SELECT oc.`id`, oc.`eq_uuc`, eg.group_name as product_name, oc.`service_id`,oc.`currency`, oc.unit_tax,oc.remarks,
                (SELECT GROUP_CONCAT(A.service_name ORDER BY FIND_IN_SET(A.id, B.service_id)) AS names 
                FROM offer_chd B JOIN service A ON FIND_IN_SET(A.id, B.service_id) where B.id=oc.id GROUP by B.id ) as service_name,
                concat(oc.`currency`,' ', oc.`unit_price`) as Unit_price,oc.`qty`, concat(oc.`currency`,' ', 
                (oc.`unit_price`*oc.`qty`)) as amount FROM `offer_chd` oc, equipment_group eg 
                where oc.eq_uuc = eg.id AND oc.`main_offer_id`=$order_child_no order by oc.`id` ASC;";
    
    $result = $conn->query($query);

    
    //company address
    $cname="SELECT cu.cus_company_name,cu.address,cu.poc from customer cu, offer_msts om where  om.customer_id=cu.cus_company_code  and om.id=$order_child_no "; //echo $cname;
    $cname_res=mysqli_query($conn,$cname);
    while($cname_row=mysqli_fetch_array($cname_res)){
        $com_name=$cname_row['cus_company_name'];
        $com_address=$cname_row['address'];
        $poc=$cname_row['poc'];
        
    }
   
    //end of Company Address
    
    //form order_child
    $d="SELECT * from work_order_chd woc, equipment e 
    where 
    woc.eq_uuc=e.id AND
    woc.customer_id='".$_GET['cusID']."' AND woc.id='".$_GET['id']."'"; //echo $d;
    $resd=mysqli_query($conn,$d);
        while($d_r=mysqli_fetch_array($resd)){
            $issue_date=$d_r['issue_date'];
            $due_date=$d_r['due_date'];
            $reviewed_by=$d_r['reviewed_by']; 
            $approved_by=$d_r['approved_by'];
            $signature=$d_r['signature'];
            $woid=$d_r['id'];
            $receipt_no=$d_r['receipt_no'];
            $certificate=$d_r['certificate'];
            $unit=$d_r['unit'];
            $issue_date=$d_r['issue_date'];
            $due_date=$d_r['due_date'];
            $order_recv=$d_r['order_recv'];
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
            
            $relative_humidity=$d_r['eq_relative_humidity'];
            $temparature=$d_r['eq_temparature'];
            
            
            
        } 
        $orgDate = $issue_date;  
        $newDate = date("j-M-Y", strtotime($orgDate)); 
        
        $orgDate1 = $due_date;
        $orgDateR = date("j-M-Y", strtotime($orgDate1)); 
        
        $orgDate2 = $order_recv;  
        $newDate2 = date("j-M-Y", strtotime($orgDate2));  
   
    //end of order_child
    //General Information about the customer Company
    $html .= '<table border="1">
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Certificate No </td>
                    <td style="width:25%;text-align:left">&nbsp;'.$certificate.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Date of Issue</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$newDate.'</td>
                </tr>
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Date of Calibration </td>
                    <td style="width:25%;text-align:left">&nbsp;'.$newDate.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Reco Due Date</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$orgDateR.'</td>
                </tr>
                <tr>
                    <td style="width:50%;text-align:left" colspan="2">&nbsp;Customer Name and Address</td>
                    <td style="width:25%;text-align:left">&nbsp;Receipt No.</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$receipt_no.'</td>
                </tr>
                <tr>
                    <td style="width:50%;text-align:left" colspan="2">&nbsp;<b>'.$com_name.'</b><br>&nbsp;'.$com_address.'</td>
                    <td width="50%" colspan="2">
                        <table width="100%" style="cellspacing:0; cellpadding:0;">
                            <tr>
                                <td width="50%" style="border-right: 1px solid #000;border-bottom: 1px solid #000;">Date of Receipt</td>
                                <td width="50%" style="border-right: 0px solid #000;border-bottom: 1px solid #000;">&nbsp;'.$newDate2.'</td>
                            </tr>
                            <tr>
                                <td width="50%" style="border-right: 1px solid #000;border-bottom: 1px solid #000;">Condition of Recp.</td>
                                <td width="50%" style="border-right: 0px solid #000;border-bottom: 1px solid #000;">&nbsp;'.$contidion_on_rept.'</td>
                            </tr>
                            <tr>
                                <td width="50%" style="border-right: 1px solid #000;border-bottom: 0px solid #000;">Location</td>
                                <td width="50%" style="border-right: 0px solid #000;border-bottom: 1px solid #000;">&nbsp;'.$location.'</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>';
    // End of General Info
    $html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';
    //Details of Test Instrument Information
    $html .= '<table border="1">
                <tr>
                    <td style="width:100%;text-align:center" colspan="4"><b>Details of Test Instrument</b></td>
                </tr>
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Instrument Name</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$eq_name.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Serial No</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$serial.'</td>
                </tr>
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Model No.</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$model.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Identification No.</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$identification.'</td> 
                </tr>
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Manufacturer</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$manufacturer.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Range</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$range.'</td> 
                </tr>
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Work Instruction No.</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$model.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Resolution in °C</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$identification.'</td> 
                </tr>
            </table>';
    // End of Details of Test Instrument Info
    $html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';
    // Environmental Info
     $html .= '<table border="1">
                <tr>
                    <td style="width:100%;text-align:center" colspan="4"><b>Environmental Details</b></td>
                </tr>
                <tr>
                    <td style="width:25%;text-align:left">&nbsp;Relative Humidity</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$relative_humidity.'</td>
                    <td style="width:25%;text-align:left">&nbsp;Temparature</td>
                    <td style="width:25%;text-align:left">&nbsp;'.$temparature.'</td>
                </tr>
            </table>';
    //End of Environmental info
    $html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';
    // Traceability Info
    $html .= '<table border="1">
                <tr><td style="text-align:center"><b>Traceability Statement</b></td></tr>';
			    $sid="select distinct service_id from work_order_chd where 	order_mst_id='".$_GET['work_order_id']."'"; 
				$sid_res=mysqli_query($conn,$sid);
				while($sid_r=mysqli_fetch_array($sid_res)){
				    $service_id=$sid_r['service_id']; //echo $service_id;echo'<br>';
				    /*
				    $q="SELECT scm.standard_traceability 
				    FROM std_cal_msts scm, work_order_chd woc 
				    where scm.eq_id = woc.eq_standard AND woc.order_mst_id='".$_GET['work_order_id']."' AND
				    woc.eq_uuc='".$_GET['uuc']."' AND scm.delete_cd = 'Y' AND
				    woc.service_id='".$service_id."' order by scm.id DESC"; echo $q;var_dump($q);*/
				    
				    $qry=$conn->query("SELECT scm.standard_traceability 
				    FROM std_cal_msts scm, work_order_chd woc 
				    where scm.eq_id = woc.eq_standard AND woc.order_mst_id='".$_GET['work_order_id']."' AND
				    woc.eq_uuc='".$_GET['uuc']."' AND scm.delete_cd = 'Y' AND
				    woc.service_id='".$service_id."' order by scm.id DESC");
				    while($r= $qry->fetch_assoc()){
			        $standard_traceability=$r['standard_traceability'];
                $html .= '<tr>
					<td style="text-align:center;">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory '.$standard_traceability.'</td>
				</tr>';
				    }}
    $html .= '</table>';
    //End of Traceability info
    $html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';
    // Standard Equipment Info
    $html .= '<table border="1">
                <tr>
					<th class="text-center" style="width:47%;text-align:center">Standard Instrument</th>
					<th class="text-center" style="width:15%;text-align:center">ID/Serial</th>
					<th class="text-center" style="width:23%;text-align:center">Certificate Number</th>
					<th class="text-center" style="width:15%;text-align:center">Reco. Due Date</th>
				</tr>';
				    $sid1="select distinct service_id from work_order_chd where order_mst_id='".$_GET['work_order_id']."'";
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
				    /*
				    $q1="SELECT scm.id, scm.eq_id, scm.standard_used_details, scm.support_instrument_serial, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration,eq.eq_name
				    FROM std_cal_msts scm, work_order_chd woc 
				    where scm.eq_id = woc.eq_standard AND
				    scm.eq_id=eq.id AND
				    woc.order_mst_id='".$_GET['work_order_id']."' AND
				    woc.eq_uuc='".$_GET['uuc']."' AND scm.delete_cd = 'Y' AND
				    woc.service_id='".$service_id1."' order by scm.id DESC"; echo $q1;
				    */
				    while($row1= $qry->fetch_assoc()){
				       $certificate2=$row1['certificate_no'];
				       $standardEq=$row1['eq_name'];
				       $support_instrument_serial=$row1['support_instrument_serial'];
				       $orgDate3 = $row1['RecommendedDateforNextCalibration'];  
                       $newDate3 = date("d-m-Y", strtotime($orgDate3)); 
				$html .= '<tr>
					<td style="width:47%;text-align:center">'.$standardEq.'</td>
					<td style="width:15%;text-align:center">'.$support_instrument_serial.'</td>
					<td style="width:23%;text-align:center">'.$certificate2.'</td>
					<td style="width:15%;text-align:center">'.$newDate3.'</td>
				</tr>';
				}} 
    $html .= '</table>';
    //End of Standard Equipment info
    $html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';
    //FETCHING DATA
    
    //service query for test by Masud//
    $sn = $conn->query("SELECT woc.id, se.id,se.service_name,woc.service_id 
    FROM work_order_chd woc , service se 
    WHERE woc.service_id=se.id AND woc.order_mst_id ='".$_GET['work_order_id']."' AND 
    woc.eq_uuc='".$_GET['uuc']."'" );
    
	foreach( $sn as $meta ){
	$parameter=$meta['service_name'];
    $sid=$meta['service_id'];
    
    //for temparature
    if($sid==6){
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
				<tr>
				    <th class="text-center" style="width:20%;text-align:center;">Parameter</th>
					<th class="text-center" style="width:15%;text-align:center;">Specific Value</th>
					<th class="text-center" style="width:18%;text-align:center;">Standard Value</th>
					<th class="text-center" style="width:12%;text-align:center;">UUC Value</th>
					<th class="text-center" style="width:10%;text-align:center;">Error</th>
					<th class="text-center" style="width:25%;text-align:center;">Expanded Uncertainty</th>
				</tr>';
				
				    // john 2-5-24
				    /*$q="SELECT 
                	eeu.order_child_no,eeu.std_e_id, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    eeu.error2 as error2,
                    eeu.resolution,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.resolution,'.',-1))) as uuc_value, 
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1)))), length(substring_index(eeu.resolution,'.',-1))) as error, eeu.exp_uncert
                
                	FROM 
                      error_exp_uncert eeu, view_raw_data_t vrdt
                    WHERE 
                    	eeu.order_child_no=vrdt.order_child_no AND
                        eeu.std_e_id = vrdt.std_e_id AND
                        eeu.id=vrdt.id AND
                        eeu.specified_value = vrdt.spec_Value AND
                        eeu.`order_child_no`='".$_GET['id']."' AND
                        vrdt.service_id='$sid'
                        order by vrdt.id"; echo $q;*/
                	$qry = $conn->query("SELECT 
                	eeu.order_child_no,eeu.std_e_id, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    eeu.error2 as error2,
                    eeu.resolution,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.resolution,'.',-1))) as uuc_value, 
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1)))), length(substring_index(eeu.resolution,'.',-1))) as error, eeu.exp_uncert
                
                	FROM 
                      error_exp_uncert eeu, view_raw_data_t vrdt
                    WHERE 
                    	eeu.order_child_no=vrdt.order_child_no AND
                        eeu.std_e_id = vrdt.std_e_id AND
                        eeu.id=vrdt.id AND
                        eeu.specified_value = vrdt.spec_Value AND
                        eeu.`order_child_no`='".$_GET['id']."' AND
                        vrdt.service_id='$sid'
                        order by vrdt.id");
			    $html .='<tr>
				<td style="width:20%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'&nbsp;'.$unit.'</td></tr>
				    </table>
				</td>
				<td colspan="5" width="80%">';
				        while($row= $qry->fetch_assoc()):
				            $spec_Value=$row['spec_Value'];
				            $std_value=$row['std_value'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" style="width:19%;">
				                <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$spec_Value.'</td></tr>
				                </table>
				            </td>
					        <td class="text-center" style="width:22%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$std_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:13%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$error.'</td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="width:31%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$exp_uncert.'</td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
    }
    //end of temparature
    //END OF FETCHING DATA
    
    // ORIGINAL
    /*
    $p='report_structures/'.$sid.'.php'; //echo $p;
	include($p);
	*/
	//END OF ORIGINAL
	//include('report_structires/"'.$sid.'".php');
	$html .='<table><tr><td style="height:5px">&nbsp;</td></tr></table>';
	}
    
    $html .='<table><tr><td style="height:15px">&nbsp;</td></tr></table>';
    //Remarks
    $html .='<table border="1" style="width:100%; font-weight:normal;" cellspacing="0" cellpadding="0">
	    <tr><td>&nbsp;<b>Remarks :</b> </td></tr>
	    <tr><td>&nbsp;&nbsp;&nbsp;i) The Expanded uncertinity is calculated at a 95% confidence level with coverage factor k=2 </td></tr>
	    <tr><td>&nbsp;&nbsp;&nbsp;ii) Calibration points are taken as per customer request  </td></tr>
	    <tr><td>&nbsp;&nbsp;&nbsp;iii) The Certificate is issued subject as per customer request</td></tr>
	    <tr><td>&nbsp;&nbsp;&nbsp;iv) Calibration result only applicable for the submitted item</td></tr>
    </table>';
    //End of Remarks
    
    //Bottom Signature
    $html .='<table border="0"> 
			    <tr><td width="33%" align="left"> &nbsp;Calibrated by <br>';
		            $sql_2="select name,signature from users where 	id='".$assign_to."' order by id DESC"; //echo $sql_2;
    				$result_2=mysqli_query($conn,$sql_2);
    				while($rows=mysqli_fetch_array($result_2)){
    					$n2=$rows['name'];
    					$s2=$rows['signature'];
    				}
        		$html .='&nbsp;<img src="'.$baseref.'uploads/'.$s2.'" height="60px" width="100px"><br>'.$n2.'</td>
			        <td valign="top" width="33%">Reviewed by <br>'; 
			        $sql_3="select u.name,u.signature, c.reviewed_by 
			            from users as u,  work_order_chd as c
			            WHERE 	
			            u.id=c.reviewed_by
			            and c.reviewed_by= '".$reviewed_by."' LIMIT 1";
			            //echo $sql_3;
        				$result_3=mysqli_query($conn,$sql_3);
        				while($rows3=mysqli_fetch_array($result_3)){
        					$n3=$rows3['name'];
        					$s3=$rows3['signature'];
        				}
        			
        			$html .='&nbsp;<img src="'.$baseref.'uploads/'.$s3.'" height="60px" width="100px"><br>'.$n3.'</td>
			        <td valign="top" width="33%" align="left" >Approved by <br>';
			            $sql_4="select u.name,u.signature, c.approved_by 
			            from users as u,  work_order_chd as c
			            WHERE 	
			            u.id=c.approved_by
			            and c.approved_by= '".$approved_by."' LIMIT 1";
			            //echo $sql_4;
        				$result_4=mysqli_query($conn,$sql_4);
        				while($rows4=mysqli_fetch_array($result_4)){
        					$n4=$rows4['name'];
        					$s4=$rows4['signature'];
        				}
        			$html .='&nbsp;<img src="'.$baseref.'uploads/'.$s4.'" height="60px" width="100px"><br>'.$n4.'</td>
			    </tr>
			    <tr><td height="15px"></td></tr>
			    <tr><td colspan="3">&nbsp;Any complain about calibration will not be acceptable after one month from date of issuing of said certificate  </td></tr>
			    <tr><td colspan="3">&nbsp;The certificate shall not be reproduced except in full without the approval of Dysin Internation Ltd. Calibrated laboratory</td></tr>
			    <tr><td height="15px"></td></tr>
			    <tr>
			        <td colspan="3" style="border:1px solid #ccc;">&nbsp;';
			            $sql_3="select * from company_msts where Company_Code='100'";
        				$result_3=mysqli_query($conn,$sql_3);
        				while($row_3=mysqli_fetch_array($result_3)){
        					$phone=$row_3['Company_Phone'];
        					$email=$row_3['Company_Email'];
        					$fax=$row_3['Company_Fax'];
        					$url=$row_3['url'];
        				}
        			$html .='Phone :'.$phone.'Email :'.$email.'FAX :'.$fax.'URL :'.$url.'</td>
			    </tr>
			    <tr>
			        <td width="33%">&nbsp;</td>
			        <td width="34%" style="text-align;center"><b>----End of Calibration Certificate----</b></td>
			        <td width="33%">&nbsp;</td>
			    </tr>
		    </table>';
    //End of Bottom Signature
    
    
    
    

    
// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// john output file naming 
    $output_filename=$com_name.' '.$offer_id1.''.'.pdf'; 
//echo $output_filename;
//end john output file naming 

// Close and output PDF document
  //$pdf->Output('customer_data.pdf', 'I');
$pdf->Output($output_filename, 'I');


?>
