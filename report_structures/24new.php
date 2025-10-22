<?php
//FETCHING DATA
    //for  BALANCE
    
    // Repeatability 
    

$html .= '<div class="container-fluid" style="padding:0;">
  <div class="row" style="margin:0;">
    
    <!-- Left Column -->
    <div class="col-4" style="padding:0;">
      
      <!-- Repeatability Test -->
      <table class="table table-bordered text-center mb-0" style="margin:0; border-radius:0;">
        <thead class="table-light">
          <tr>
            <th colspan="2">Repeatability Test</th>
          </tr>
          <tr>
            <th>Mass</th>
            <th>Standard Deviation</th>
          </tr>
        </thead>
        <tbody>';

$qry1 = $conn->query("
  SELECT MAX(std_pann) AS std_pann, MAX(std) AS std
  FROM (
    SELECT FORMAT(rda.d28, 2) AS std_pann, FORMAT(STDDEV_SAMP(rda.d3), 2) AS std
    FROM raw_data_add rda
    WHERE rda.title_of_reading = 'Repeatability' AND rda.order_child_no = '".$wid."'
    
    UNION ALL
    
    SELECT FORMAT(rda.d29, 2), FORMAT(STDDEV_SAMP(rda.d6), 2)
    FROM raw_data_add rda
    WHERE rda.title_of_reading = 'Repeatability' AND rda.order_child_no = '".$wid."'
    
    UNION ALL
    
    SELECT FORMAT(rda.d30, 2), FORMAT(STDDEV_SAMP(rda.d9), 2)
    FROM raw_data_add rda
    WHERE rda.title_of_reading = 'Repeatability' AND rda.order_child_no = '".$wid."'
  ) AS tbl_data
  GROUP BY std_pann
");

while ($row = $qry1->fetch_assoc()):
    $std_pann = $row['std_pann'];
    $std = $row['std'];
    $html .= '<tr>
                <td>'.$std_pann.'</td>
                <td>'.$std.'</td>
              </tr>';
endwhile;

$html .= '   </tbody>
      </table>
      
      <!-- Hysteresis Test -->
      <table class="table table-bordered text-center mb-0" style="margin:0; border-radius:0;">
        <thead class="table-light">
          <tr>
            <th colspan="2">Hysteresis Test</th>
          </tr>
          <tr>
            <th>Load On Pan</th>
            <th>Error</th>
          </tr>
        </thead>
        <tbody>';

$qry2 = $conn->query("
  SELECT rda.id, FORMAT(rda.d1, 2) AS std_pan,
         FORMAT(rda.d20, 4) AS zero_hys,
         FORMAT(rda.d21, 4) AS mass_hys
  FROM raw_data_add rda
  WHERE rda.title_of_reading = 'Hysteresis' AND rda.order_child_no = '".$wid."'
  GROUP BY rda.id
");

while ($row = $qry2->fetch_assoc()):
    $zero_hys = $row['zero_hys'];
    $mass_hys = $row['mass_hys'];

    // Show two rows per data entry
    $html .= '<tr>
                <td>0</td>
                <td>'.$zero_hys.'</td>
              </tr>';
    $html .= '<tr>
                <td>0</td>
                <td>'.$mass_hys.'</td>
              </tr>';
endwhile;

$html .= '   </tbody>
      </table>
    </div>
    
    <!-- Right Column -->
    <div class="col-8" style="padding:0;">
      <table class="table table-bordered text-center mb-0" style="margin:0; border-radius:0;">
        <thead class="table-light">
          <tr>
            <th colspan="4">Linearity Test</th>
          </tr>
          <tr>
            <th>Applied Corrected</th>
            <th>Balance Reading</th>
            <th>Error</th>
            <th>Uncertainty</th>
          </tr>
        </thead>
        <tbody>';

$qry3 = $conn->query("
  SELECT u9t.id, FORMAT(rda.d2, 3) AS applied_mass,
         FORMAT(rda.d9, 5) AS balance_reading,
         FORMAT(rda.d10, 5) AS error,
         FORMAT(ROUND(SQRT(SUM(u2))*2, 7), 7) AS exp_uncert
  FROM raw_data_add rda
  JOIN uncertainty_24_balance u9t ON u9t.id = rda.id
  WHERE rda.title_of_reading = 'Linearity' AND rda.order_child_no = '".$wid."'
  GROUP BY u9t.id
");

while ($row = $qry3->fetch_assoc()):
    $applied_mass    = $row['applied_mass'];
    $balance_reading = $row['balance_reading'];
    $error           = $row['error'];
    $exp_uncert      = $row['exp_uncert'];

    $html .= '<tr>
                <td>'.$applied_mass.'</td>
                <td>'.$balance_reading.'</td>
                <td>'.$error.'</td>
                <td>'.$exp_uncert.'</td>
              </tr>';
endwhile;

$html .= '   </tbody>
      </table>
    </div>
  </div>
</div>';


                
                    
// Off Center	
			
    $html .='<table border="1" cellspacing="0" cellpadding="0">
        		   <tr><th style="width:100%; text-align:center;">Off Center Test: Applied Load on Pan 50.0000 g</th> </tr>
        		  <tr>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Center (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Front (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Back (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Left (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Right (g)</th>
				    <th rowspan="2" class="text-center" style="width:16.67%;text-align:center;">Max. diff. </th>
				</tr>
				 <tr>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                 </tr> ';
          
            	$qry4 = $conn->query("select rda.id, rda.d2, rda.d3, rda.d4, rda.d5, rda.d6, rda.d7, rda.d8, rda.d9, rda.d10, rda.d11, rda.d12,
                	format(rda.d2, 2) as center,
                    format(rda.d3, 2) as front,
                    format(rda.d4, 2) as back,
                    format(rda.d5, 2) as leftt,
                    format(rda.d6, 2) as rightt,
                    format(rda.d7, 2) as cal_center,
                    format(rda.d8, 2) as cal_front,
                    format(rda.d9, 2) as cal_back,
                    format(rda.d10, 2) as cal_leftt,
                    format(rda.d11, 2) as cal_rightt,
                    format(rda.d12, 2) as max
                    
                    from raw_data_add rda
                    where rda.title_of_reading = 'Off Center' AND
                    rda.order_child_no = '".$wid."' group by rda.id");
		    $html .='<tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry4->fetch_assoc()):
				            $center=$row['center'];
				            $front=$row['front'];
				            $back=$row['back'];
				            $leftt=$row['leftt'];
				            $rightt=$row['rightt'];
				            $cal_center=$row['cal_center'];
				            $cal_front=$row['cal_front'];
				            $cal_back=$row['cal_back'];
				            $cal_leftt=$row['cal_leftt'];
				            $cal_rightt=$row['cal_rightt'];
				            $max=$row['max'];
				           
				    $html .='<table border="1">
				        <tr>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$center.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_center.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$front.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_front.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$back.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_back.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$leftt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_leftt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$rightt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_rightt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:16.67%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$max.'</td></tr></table>
					    </td>
                      </tr>
					 </table>';
        			  endwhile ;
				$html .='</td>
				</tr>
			</table>';

?>
