<?php
require_once('jkentry/tcpdf/tcpdf.php');
include 'config/db.php';

// Get company_code and order_child_no from URL
$company_code = isset($_GET['company_code']) ? intval($_GET['company_code']) : 100;
$order_child_no = isset($_GET['order_child_no']) ? intval($_GET['order_child_no']) : 51;
//$order_child_no = isset($_GET['order_child_no']) ? intval($_GET['order_child_no']) : 51;
$com=$company_code;
// Fetch company details from database
$company_query = "SELECT `Company_Name`, `Company_Address` FROM `company_msts` WHERE `Company_Code` = $company_code";
$company_result = $conn->query($company_query);
$company = $company_result->fetch_assoc();
$company_name = $company['Company_Name'];
$company_address = $company['Company_Address'];
$yearin=date("Y");
$today=date("d-m-Y");
$uid=$_GET['uid'];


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
        $this->Image($logoPath, 10, 15, 72, '', 'JPG', 'true', 'T', false, 300, '', false, false, 0, false, false, false);
        $this->SetFont('helvetica',  'B', 12);  
        $this->Cell(150, 10, 'Calibration Laboratory', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  '', 10);
        $this->Cell(280, 10,'Skylark Point (11th Floor), 24/A Bijoynagar,', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  '', 10);
        $this->Cell(280, 10,'175 S.S Nazrul Islam Saranee, Dhaka-1000,', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        $this->SetFont('helvetica',  '', 10);
        $this->Cell(285, 10,'Bangladesh.', 0, true, 'C', 0, '', 0, false, 'M', 'M');
        
        $this->Ln(5);
        
        
        
    }

    // Page footer
    public function Footer() {
        //$this->SetY(-15);
        $this->SetFont('helvetica',  '', 8);
        $this->Cell(0, 10, 'Tel: +880 9638990088, 8316729, 9335060 Fax: 880-2-9348682, 8361364 E-Mail: calibration@dysin.com', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->SetFont('helvetica',  'B', 8);
        $this->Cell(0, 10, 'Laboratory: 2/K, Road-04, Plot-19, Rupnagar I/A, Mirpur, Dhaka-1216.', 0, false, 'C', 0, '', 0, false, 'T', 'M');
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
$pdf->SetAuthor('Turret Global');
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
$pdf->SetFont('helvetica', '', 11);

// Master section

//john test fetching data start

$query1 = "select wo.*, woc.*, c.* from work_order_chd woc, work_order wo, customer c 
    where woc.customer_id=c.cus_company_code and woc.order_mst_id= wo.order_no and 
    wo.customer_id = c.cus_company_code and woc.`id`=$order_child_no";

$result1 = $conn->query($query1);
$result_data = $result1->fetch_assoc();

//john test fetching data end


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
$query_msts = "SELECT * from offer_msts where id= '$order_child_no'";  
$result_msts=mysqli_query($conn,$query_msts);
while($row_msts=mysqli_fetch_array($result_msts)){
    $offer_header=$row_msts['offer_header'];
    $offer_footer=$row_msts['offer_footer'];
    //$revision_no=$row_msts['revision_no'];
    $receipt_no=$row_msts['receipt_no'];
    $offer_address=$row_msts['offer_address'];
}

$html = '<table cellspacing="0" cellpadding="0" border="0" width="88%">
    <tr>
        <td width="30%" align="left"><b>Date :</b> '.$today.'</td>
        <td width="50%" align="center" style="font-weight:bold;font-size:15pt">Price offer for Calibration</td>
        <td align="right">S/N: '.$receipt_no.' '.$order_child_no.'/'.$revision_no.'</td>
    </tr>
</table>';

//Price offer
/*
$html .= '<table style="border-left:1px solid #000;border-right:1px solid #000;border-bottom:1px solid #000; width:800px">
    <tr>
    <td style="border-right:0px solid #000;width:120px;text-align:left"/>&nbsp;Date: '.$today.'</td>
    <td style="border-right:0px solid #000;width:480px;text-align:center;font-size:15pt;font-weight:bold">Price offer for Calibration</td>
    <td style="font size:15pt;text-align:center">S/N:'.$receipt_no.' '.$order_child_no.'/'.$revision_no.'</td>
    </tr>
</table>';
*/
//End of Price Offer

// Table section

$qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_1'";
    $result1=mysqli_query($conn,$qry1);
    while($row_1=mysqli_fetch_array($result1)){
        $text=$row_1['text'];
    }
$qry2="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_2'";
    $result2=mysqli_query($conn,$qry2);
    while($row_2=mysqli_fetch_array($result2)){
        $text1=$row_2['text'];
    }
                        
$query = "  SELECT oc.`id`, oc.`eq_uuc`, eg.group_name as product_name, oc.`service_id`,oc.`currency`, oc.unit_tax,
            (SELECT GROUP_CONCAT(A.service_name ORDER BY FIND_IN_SET(A.id, B.service_id)) AS names 
            FROM offer_chd B JOIN service A ON FIND_IN_SET(A.id, B.service_id) where B.id=oc.id GROUP by B.id ) as service_name,
            concat(oc.`currency`,' ', oc.`unit_price`) as Unit_price,oc.`qty`, concat(oc.`currency`,' ', 
            (oc.`unit_price`*oc.`qty`)) as amount FROM `offer_chd` oc, equipment_group eg 
            where oc.eq_uuc = eg.id AND oc.`main_offer_id`=$order_child_no order by oc.`id` DESC;";

$result = $conn->query($query);
//Offer colum start
/*
$html .= '<table style="border-left:1px solid #000;border-right:1px solid #000;border-bottom:1px solid #000; width:100%">
    <tr>
    <td style="border-right:0px solid #000;width:120px;text-align:left"/>&nbsp;Date: '.$today.'</td>
    <td style="border-right:0px solid #000;width:480px;text-align:center;font-size:15pt;font-weight:bold">Price offer for Calibration</td>
    <td style="font size:15pt;text-align:center">S/N: '.$receipt_no.' '.$order_child_no.'/'.$revision_no.'</td> 
    </tr>
</table>';
*/

//Offer Column end
//company address
$cname="SELECT cus_company_name,address,poc from customer where cus_company_code ='".$_GET['cid']."' "; //echo $cname;
$cname_res=mysqli_query($conn,$cname);
while($cname_row=mysqli_fetch_array($cname_res)){
    $com_name=$cname_row['cus_company_name'];
    $com_address=$cname_row['address'];
    $poc=$cname_row['poc'];
    
}


//company address
$cname="SELECT cus_company_name,address,poc from customer where cus_company_code ='".$_GET['cid']."' "; //echo $cname;
$cname_res=mysqli_query($conn,$cname);
while($cname_row=mysqli_fetch_array($cname_res)){
    $com_name=$cname_row['cus_company_name'];
    $com_address=$cname_row['address'];
    $poc=$cname_row['poc'];
    
}
//end of Company Address
//Header Text start
$html .= '<table cellspacing="0" cellpadding="0" style="border:1px solid #000; width:100%;padding:4px><tr><td><b>'.$com_name.'</b></td></tr>';
    if($offer_address){
       $html .= '<tr><td style="padding-left:3px;"><b>Address:</b>'.$offer_address.'</td></tr>';
    }else{
       $html .= '<tr><td style="padding-left:3px;"><b>Address:</b>'.$com_address.'</td></tr>';
    } 
    $html .= '<tr><td height="15px"></td></tr>';
    $html .= '<tr>';
    if($offer_header){
        $html .= '<td style="border-right:0px solid #000;text-align:left;font-size:11pt;font-weight:normal; text-align:justify;">Dear Sir<br><br>'.$offer_header.'</td>';
        }else{
        $html .= '<td style="border-right:0px solid #000;text-align:left;font-size:11pt;font-weight:normal; text-align:justify;">Dear Sir<br><br>'.$text.'</td>';
       }
$html .='</tr></table>';

$html .= '<table border="1" cellpadding="4">
    <thead>
                    <tr style="border-bottom:0px solid #000; text-align:center; font-weight:bold;">
                      <th style="width:5%">S/L</th>
                      <th style="width:30%">Products/Items Name</th>
                      <th style="width:20%">Description</th>
                      <th style="width:15%">Per Unit Price</th>
                      <th style="width:10%">Quantity</th>
                      <th style="width:20%">Amount</th>
                    </tr>
    </thead>
    <tbody>';
        $sl=1;
        while ($row = $result->fetch_assoc()) {
        $currency=$row['currency']; 
        $unit_tax=$row['unit_tax']; 
            $html .= '<tr>
                <td style="width:5%">'.$sl++.'</td>
                <td style="width:30%">'.$row['product_name'].'</td>
                <td style="width:20%">'.$row['service_name'].'</td>
                <td style="width:15%">'.$row['Unit_price'].'</td>
                <td style="width:10%">'.$row['qty'].'</td>
                <td style="width:20%">'.$row['amount'].'</td>
                
            </tr>';
        }
        //Sub Total'
        $t="SELECT sum(`unit_price`*`qty`) as total from offer_chd where main_offer_id='$order_child_no' AND delete_cd='Y'";
        $r = $conn->query($t);
        while($row_t=mysqli_fetch_array($r)){
            $total=$row_t["total"];
        }
        //End of Subtotal
        $html .= '<tr>
                <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Sub Total&nbsp;</b></td>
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
                    
        while ($row = $result->fetch_assoc()) {
            $html .= '<tr>
                <td style="width:5%">'.$sl++.'</td>
                <td style="width:30%">'.$row['product_name'].'</td>
                <td style="width:20%">'.$row['service_name'].'</td>
                <td style="width:15%">'.$row['Unit_price'].'</td>
                <td style="width:10%">'.$row['qty'].'</td>
                <td style="width:20%">'.$row['amount'].'</td>
            </tr>';
        }
            




$html .= '</tbody></table>';
//footer text
$html .= '<table cellspacing="0" cellpadding="0" style="border:0px solid #000; width:100%;">
    <tr>';
    if($offer_footer){
        $html .= '<td style="border-right:0px solid #000;text-align:left;font-size:11pt;font-weight:normal; text-align:justify;"><br>'.$offer_footer.'</td>';
        }else{
        $html .= '<td style="border-right:0px solid #000;text-align:left;font-size:11pt;font-weight:normal; text-align:justify;"><br>'.$text1.'</td>';
       }
$html .='</tr></table>';
//end of footer text
//Signature
$qry3="SELECT designation,address,email,signature,mobile,name from users where id='$uid'"; 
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
//$html .='<p align="left"> Please confirm your acceptance.<br><br><b><i>Sincerely</i></b><br><br><img src="'.$baseref.'uploads/'.$signature.'" style="height:70px;"><br>
$html .='<p align="left"> Please confirm your acceptance.<br><br><b><i>Sincerely</i></b><br><br>
         <b>'.$name.'</b><br>&nbsp;&nbsp;'.$designation.'</b>';
        $qry4="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='signtext'";
        $result4=mysqli_query($conn,$qry4);
        while($row_4=mysqli_fetch_array($result4)){
            $f_text=$row_4['text'];
        }
$html .='</b>'.$f_text.'</b>';
                    /*
                    Mobile : <?php //echo ucwords($mobile) ?>
                    Dysin International Ltd.</br>
                    <?php echo $address ?><br>
                    <?php echo $email ?>
                    */
$html .='</p>';
//end of Signature
// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// Close and output PDF document
$pdf->Output('customer_data.pdf', 'I');

?>
