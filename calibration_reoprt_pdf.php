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

//ALL MASUD HERE
 //$u="SELECT * FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'"; echo $u;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'"); 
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
$d="SELECT * from work_order_chd where customer_id='".$_GET['cusID']."' AND id='".$_GET['id']."'"; //echo $d;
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
        }

$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id']; //echo $_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
//END OF MASUD QUERY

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
        $pdf->SetMargins(PDF_MARGIN_LEFT, 33, PDF_MARGIN_RIGHT); // Left(example 10), Top (example 32), Right margins (example 10) (adjust top as needed)
        
        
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
    }
    $orgDate = $issue_date;  
    $newDate = date("j-M-Y", strtotime($orgDate));
    $newDate4 = date("j-M-Y", strtotime($orgDate)); 
    $orgDate1 = $due_date;
    $orgDateR = date("j-M-Y", strtotime($orgDate1)); 
    
    
    // Date title and ref no section <td align="right" valign="bottom"><b>S/N: '.$receipt_no.''.$order_child_no.'/'.$revision_no.'</b></td>
    //first table 
    $html .='<table cellspacing="0" cellpadding="0" style="border:1px solid #333; width:100%">
        <tr><td colspan="4" style="border-bottom:1px solid #333">&nbsp;FORM</td></tr>
        <tr style="border-bottom:1px solid #333">
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;Certificate No </td>
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">'.$certificate.'</td>
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;Date of Issue</td>
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;'.$newDate.' </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;Date of Calibration </td>
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">'.$newDate4.'</td>
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;Reco Due Date</td> 
            <td style="border-right:1px solid #333;border-bottom:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;'.$orgDateR.'</td>
        </tr>
        <tr>
            <td style="border-right:1px solid #333;padding: 10px 10;width:50%;text-align:left" colspan="2">&nbsp;Customer Name and  Address </td>
            <td style="border-right:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;Receipt No.</td>
            <td style="border-right:1px solid #333;padding: 10px 10;width:25%;text-align:left">&nbsp;'.$receipt_no.'</td>
        </tr>
    </table>';
    // End of First table
    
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
    <hr><p></p>';
    

    
    // End of Date title and ref no section
    
    
    // Table section
    
    $qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_1'";
        $result1=mysqli_query($conn,$qry1);
        while($row_1=mysqli_fetch_array($result1)){
            $text=$row_1['text'];
        }
    
        

    
                            
    $query = "  SELECT oc.`id`, oc.`eq_uuc`, eg.group_name as product_name, oc.`service_id`,oc.`currency`, oc.unit_tax,
                (SELECT GROUP_CONCAT(A.service_name ORDER BY FIND_IN_SET(A.id, B.service_id)) AS names 
                FROM offer_chd B JOIN service A ON FIND_IN_SET(A.id, B.service_id) where B.id=oc.id GROUP by B.id ) as service_name,
                concat(oc.`currency`,' ', oc.`unit_price`) as Unit_price,oc.`qty`, concat(oc.`currency`,' ', 
                (oc.`unit_price`*oc.`qty`)) as amount FROM `offer_chd` oc, equipment_group eg 
                where oc.eq_uuc = eg.id AND oc.`main_offer_id`=$order_child_no order by oc.`id` DESC;";
    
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
    
    //Header Text start
    $html .= '<table ><tr><td><b>'.$com_name.'</b></td></tr>';
        if($offer_address){
           $html .= '<tr><td><b>Address:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>'.$offer_address.'</td></tr>';
        }else{
           $html .= '<tr><td><b>Address:</b>'.$com_address.'</td></tr>';
        } 
        $html .= '<tr><td height="15px"></td></tr>';
        $html .= '<tr>';
        if($offer_header){
            $html .= '<td >Dear Sir<br><br>'.$offer_header.'</td>';
            }else{
            $html .= '<td>Dear Sir<br><br>'.$text.'</td>';
           }
    $html .='</tr></table>';
    $html .='<br><br>';
    
    
    
    //Header Text end

    $html .= '<table border="1" cellpadding="4">
    <thead>
                    <tr style="border-bottom:0px solid #000; text-align:center; font-weight:bold;">
                      <th style="width:5%">S/L</th>
                      <th style="width:30%">Products/Items Name</th>
                      <th style="width:25%">Description</th>
                      <th style="width:15%">Per Unit Price</th>
                      <th style="width:10%">Quantity</th>
                      <th style="width:15%">Amount</th>
                    </tr>
    </thead>
    <tbody>';
        $sl=1;
        while ($row = $result->fetch_assoc()) {
        $currency=$row['currency']; 
        $unit_tax=$row['unit_tax']; 
            $html .= '<tr>
                <td style="width:5%; text-align:center;">'.$sl++.'</td>
                <td style="width:30%; text-align:center;">'.$row['product_name'].'</td>
                <td style="width:25%; text-align:center;">'.$row['service_name'].'</td>
                <td style="width:15%; text-align:right;">'.$row['Unit_price'].'</td>
                <td style="width:10%; text-align:center;">'.$row['qty'].'</td>
                <td style="width:15%; text-align:right;">'.$row['amount'].'</td>
                
            </tr>';
        }
        //Sub Total'
        $t="SELECT sum(`unit_price`*`qty`) as total, sum(`qty`) as q from offer_chd where main_offer_id='$order_child_no' AND delete_cd='Y'";
        $r = $conn->query($t);
        while($row_t=mysqli_fetch_array($r)){
            $total=$row_t["total"];
            $quantity=$row_t["q"];
        }
        //End of Subtotal
        $html .= '<tr>
                <td colspan="4" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Sub Total&nbsp;</b></td>
                <td style="width:10%; text-align:center;">'.$quantity.'</td>
                <td style="text-align:right;border-top:1px solid #000;">'. $currency.' '.$total.'</td>
                </tr>';
        $d="SELECT sum(discount) as dis from offer_chd where main_offer_id='".$order_child_no."'";
            $rd=mysqli_query($conn,$d);
            while($row_d=mysqli_fetch_array($rd)){
                 $discount=$row_d['dis'];
                 
            }
        $dis= $discount;    
        $ad=$total-$dis;
        if ($discount > 0 ) {
        $html .= '<tr>
                    <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Discount =&nbsp;</b></td>
                    <td style="text-align:right;border-top:1px solid #000;">'.$currency.' '.$dis.'</td>
                </tr>';
        $html .= '<tr>
                    <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Discount =&nbsp;</b></td>
                    <td style="text-align:right;border-top:1px solid #000;">'.$currency.' '.$ad.'</td>
                </tr>';
        }
        //group discount  
         
        $gd="SELECT group_discount, (SELECT `vat_percent` FROM `tbl_vat` WHERE `company_code`='$com' and `year_code`='$yearin' and`delete_cd`='Y' ) as tax_percentage  
        from offer_msts where id='$order_child_no'";
        //echo $gd;
        $grd=mysqli_query($conn,$gd);
        while($row_gd=mysqli_fetch_array($grd)){
             $gdiscount=$row_gd['group_discount'];
             $tax_percentage=$row_gd['tax_percentage'];
             
        }
        $group_discount= $gdiscount;    
        $ad=$total-$dis-$group_discount;
        if ($group_discount > 0 ) {
        $html .= '<tr>
                    <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Special Discount = </b></td>
                    <td style="text-align:right;border-top:1px solid #000;">'.$currency.' '.$gdiscount.'</td>
                </tr>';  
        $html .= '<tr>
                    <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Total Amount = </b></td>
                    <td style="text-align:right;border-top:1px solid #000;">'.$currency.' '.$ad.'</td>
                </tr>';
        }
         $ut="SELECT sum(tax) as total from offer_chd where main_offer_id='$order_child_no'";
            $ur=mysqli_query($conn,$ut);
            while($row_ut=mysqli_fetch_array($ur)){
               $vtotal=$ad*$tax_percentage/100;
            }
        $html .= '<tr>
                <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Vat on Service @'.$unit_tax.'% =&nbsp;</b></td>
                <td style="text-align:right;border-top:1px solid #000;">'.$currency.' '.$vtotal.'</td>
            </tr>';
        
        $totalPayableAmount=$vtotal+$ad;
        $html .= '<tr>
                    <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;border-bottom:1px solid #000;"><b>Total Payable Amount =&nbsp;</b></td>
                    <td style="text-align:right;border-top:1px solid #000;border-bottom:1px solid #000;">'.$currency.' '.$totalPayableAmount.'</td>
                </tr>';
 // for word 
function getConvertNumberToWord(float $number)
 {
     $decimal = round($number - ($no = floor($number)), 2) * 100;
     $hundred = null;
     $digits_length = strlen($no);
     $i = 0;
     $str = array();
     $words = array(
      0 => '', 
      1 => 'One', 
      2 => 'Two',
         3 => 'Three', 
         4 => 'Four', 
         5 => 'Five', 
         6 => 'Six',
         7 => 'Seven', 
         8 => 'Eight', 
         9 => 'Nine',
         10 => 'Ten',
         11 => 'Eleven', 
         12 => 'Twelve',
         13 => 'Thirteen', 
         14 => 'Fourteen', 
         15 => 'Fifteen',
         16 => 'Sixteen', 
         17 => 'Seventeen', 
         18 => 'Eighteen',
         19 => 'Nineteen', 
         20 => 'Twenty',
         30 => 'Thirty',
         40 => 'Forty', 
         50 => 'Fifty', 
         60 => 'Sixty',
         70 => 'Seventy', 
         80 => 'Eighty', 
         90 => 'Ninety'
     );

     $digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

     while( $i < $digits_length ) {
         $divider = ($i == 2) ? 10 : 100;
         $number = floor($no % $divider);
         $no = floor($no / $divider);
         $i += $divider == 10 ? 1 : 2;
         if ($number) {
             $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
             $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
             $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
         } else {
          $str[] = null;
         }
     }

     $Taka = implode('', array_reverse($str));
     $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paisa' : '';
     return ($Taka ?  $Taka . 'Taka ' : '') . $paise;
 }
//end of word
        $html .= '<tr><td colspan="6"><b>In Word: </b>'.getConvertNumberToWord($totalPayableAmount).'</td>
                </tr>';
                    
$html .= '</tbody></table>';
//footer text

$html .= '<br><br>'.$offer_footer.'';

//end of footer text

//Signature
$qry3="SELECT designation,address,email,signature,mobile,name from users where id=$user_id"; 
//$qry3="SELECT designation,address,email,signature,mobile from users where id='".$_SESSION['login_id']."'"; 
    $result3=mysqli_query($conn,$qry3);
    while($row_3=mysqli_fetch_array($result3)){
        $address=$row_3['address'];
        $email=$row_3['email'];
        $signature=$row_3['signature'];
        $mobile=$row_3['mobile']; 
        $name=$row_3['name'];
        $designation=$row_3['designation'];
    }
$html .='Please confirm your acceptance.<br><br><b><i>Sincerely</i></b><br><img src="uploads/'.$signature.'" style="height:80px;"><br>';

$html .='<b>'.$name.'</b><br>'.$designation.'</b> <br>';

//last line from company address

$qry4="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='signtext'";
$result4=mysqli_query($conn,$qry4);
        while($row_4=mysqli_fetch_array($result4)){
            $f_text=$row_4['text'];
        }
$html .='</b>'.$f_text;
                    
$html .='<b> | Mobile: '.$mobile.'</b>';
                   
                   /* Dysin International Ltd.</br>
                    <?php echo $address ?><br>
                    <?php echo $email ?>
                    */
//$html .='</p>';
//end of Signature


// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// Close and output PDF document
$pdf->Output('customer_data.pdf', 'I');

?>
