<?php
        require_once('jkentry/tcpdf/tcpdf.php');
        include 'config/db.php';
        // Get company_code and order_child_no from URL
        $company_code = isset($_GET['company_code']) ? intval($_GET['company_code']) : 100;
        $order_child_no = isset($_GET['order_child_no']) ? intval($_GET['order_child_no']) : 51;
        //$order_child_no = isset($_GET['order_child_no']) ? intval($_GET['order_child_no']) : 51;
        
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
                $this->Line(8, $this->GetY(), 190, $this->GetY());
                $this->Ln(5);
                
                // John to Draw the rectangle (border) around the header
               // $this->Rect(8, 2, 190, 28);
            
                // example  $this->Rect($headerX, $headerY, $headerWidth, $headerHeight);
                
                
                
            }
        
            // Page footer
            public function Footer() {
                $this->SetY(-15);
                 // Add horizontal line after header
                
                $this->Line(8, $this->GetY(), 190, $this->GetY());
                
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
        $pdf->AddWatermark();
        
        // Set font
        $pdf->SetFont('helvetica', '', 10);
        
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
        
        
        // Table section
        
        //$query = "SELECT * from offer_chd where main_offer_id= $order_child_no order by id DESC;";
        
        $query = "  SELECT oc.`id`, oc.`eq_uuc`, eg.group_name as product_name, oc.`service_id`, 
                    (SELECT GROUP_CONCAT(A.service_name ORDER BY FIND_IN_SET(A.id, B.service_id)) AS names FROM offer_chd B JOIN service A ON FIND_IN_SET(A.id, B.service_id) where B.id=oc.id GROUP by B.id ) as service_name,
                    concat(oc.`currency`,' ', oc.`unit_price`) as Unit_price,oc.`qty`, concat(oc.`currency`,' ', 
                    (oc.`unit_price`*oc.`qty`)) as amount FROM `offer_chd` oc, equipment_group eg 
                    where oc.eq_uuc = eg.id AND oc.`main_offer_id`=$order_child_no order by oc.`id` DESC;";
        
        $result = $conn->query($query);
        
        $html .= '<table border="1" cellpadding="4">
            <thead>
                            <tr style="text-align:center; font-weight:bold;">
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
                    
                    $html .= '<tr style="text-align:center;">
                        <td style="width:5%">'.$sl++.'</td>
                        <td style="width:30%">'.$row['product_name'].'</td>
                        <td style="width:25%">'.$row['service_name'].'</td>
                        <td style="width:15%; text-align:right;">'.$row['Unit_price'].'</td>
                        <td style="width:10%">'.$row['qty'].'</td>
                        <td style="width:15%; text-align:right;">'.$row['amount'].'</td>
                        
                    </tr>';
                
                }
                
        
        
        
        
        
        $html .= '</tbody></table>';
        
        // Print text using writeHTMLCell()
        $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
        
        // Close and output PDF document
        $pdf->Output('customer_data.pdf', 'I');
        
        ?>
