<?php
// FETCHING DAT
// IRRADIANCE 

$html .= '<table border="1" cellspacing="0" cellpadding="5" width="100%">
   <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
   <tr>
      <th  style="width:60%;text-align:left;">Master CR20/420 Serial Number:</th>
      <th  style="width:40%;text-align:center;">Irradiance (W/m² at 420nm)</th>
   </tr>
   <tr>
      <th colspan="2" style="width:60%;text-align:left;">REFERENCE DATA</th>
      <th  style="width:10%;text-align:center;">#1</th>
      <th  style="width:10%;text-align:center;">#2</th>
      <th  style="width:10%;text-align:center;">#3</th>
      <th  style="width:10%;text-align:center;">Average</th>
   </tr> </table>';

$qry = $conn->query("SELECT rda.order_child_no, rda.std_e_id, rda.uuc_e_id, 
           rda.d1, rda.d2, rda.d3, rda.d4, rda.d5, rda.d6, 
           rda.d7, rda.d8, rda.d9, rda.d10, rda.d11, rda.d12, 
           rda.d13, rda.d14, rda.d15, rda.d16, rda.d17, rda.d18, 
           rda.d19, rda.d20, rda.d21
    FROM raw_data_add rda
    WHERE rda.order_child_no = '".$wid."'
");

 $html .='<tr>
 	<td colspan="5" width="100%">';

while($row = $qry->fetch_assoc()):

    $d1 = $row['d1'];
    $d2 = $row['d2'];
    $d3 = $row['d3'];
    $d4 = $row['d4'];
    $d5 = $row['d5'];
    $d6 = $row['d6'];
    $d7  = $row['d7'];
    $d8  = $row['d8'];
    $d9  = $row['d9'];
    $d10  = $row['d10'];
    $d11  = $row['d11'];
    $d12  = $row['d12'];
    $d13  = $row['d13'];
    $d14  = $row['d14'];
    $d15  = $row['d15'];
    $d16  = $row['d16'];
    $d17  = $row['d17'];
    $d18  = $row['d18'];
    $d19  = $row['d19'];
    $d20  = $row['d20'];
    $d21  = $row['d21'];


    $html .= '<table border="1">
    <tr>
        <td colspan="2" class="text-center" style="width:60%;"> Zero</td>
        <td class="text-center" style="width:10%;" align="center">'.$d1.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d2.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d3.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d4.'</td>
    </tr>
    <tr>
        <td colspan="2" class="text-center" style="width:60%;"> SPAN, Full-Range</td>
        <td class="text-center" style="width:10%;" align="center">'.$d5.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d6.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d7.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d8.'</td>
    </tr>
    <tr>
        <td colspan="2" class="text-center" style="width:60%;"> SPAN, Mid-Range</td>
         <td class="text-center" style="width:10%;" align="center">'.$d9.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d10.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d11.'</td>
        <td class="text-center" style="width:10%;" align="center">'.$d12.'</td>
    </tr>
</table>';
    $html .= '<table border="1"><tr class="table-title"><td colspan="6" style="text-align:left;"> UNIT UNDER TEST DATA</td></tr></table>';

    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> As Received - Zero</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d13.' &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> As Received - SPAN, Full Range (A)</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d14.' &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> After Cleaning - Zero</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d15.' &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> After Cleaning - SPAN, Full Range (B)</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d16.' &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> After Calibration - Zero</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d17.' &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> After Calibration - SPAN, Full Range (C)</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d18.' &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> After Calibration - Mid-Range</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d19.' &nbsp;</td></tr></table>';

    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> %Change after Cleaning - SPAN, Full Range (B-A)/A</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d20.'% &nbsp;</td></tr></table>';
    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:60%;"> %Change after Cleaning and Calibration SPAN,Full Range(C-A)/A</td><td colspan="4" class="text-center" style="width:40%;" align="right">'.$d21.'% &nbsp;</td></tr></table>';

    

endwhile;
	$html .='</td>
			</tr>
		</table>';
		
		


$html .='<table border="1" cellspacing="0" cellpadding="0">';
				    
                	$qry2 = $conn->query("SELECT 
    u9t.id,
    nwoc.order_child_no,
    nwoc.std_e_id,
    nwoc.uuc_e_id,
    drift.avg_val,
    FORMAT(
        ROUND(
            (SQRT(SUM(u9t.u2)) * 2 / drift.avg_val) * 100, 
            2
        ), 
        2
    ) AS uncert
FROM raw_data_add nwoc
JOIN uncertainty_19_irradiance u9t 
    ON u9t.order_child_no = nwoc.order_child_no
CROSS JOIN (
    SELECT AVG(j.specified_value) AS avg_val
    FROM new_drift j
    WHERE j.uuc_e_id IN (
        SELECT ms.mr_eq_id
        FROM master_reference_data ms
        JOIN raw_data_add rda 
            ON ms.order_child_no = rda.order_child_no
        WHERE rda.title_of_reading = 'Irradiance'
    )
) AS drift
WHERE nwoc.order_child_no = '".$wid."'
GROUP BY u9t.id, nwoc.order_child_no, nwoc.std_e_id, nwoc.uuc_e_id, drift.avg_val;
");
                    
			    $html .='<tr>
			
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry2->fetch_assoc()):
				            $spec_Val=$row['uncert'];
				            
				    $html .='<table border="1">';
				    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:100%;"> </td><td colspan="4" class="text-center" style="width:0%;" align="right"></td></tr></table>';
				    $html .= '<table border="1"><tr><td colspan="2" class="text-center" style="width:85%;">The Expended uncertainty is calculated at a 95% confidence level with coverage factor of k=2 ±</td><td colspan="4" class="text-center" style="width:15%;" align="left">&nbsp; '.$spec_Val.'%</td></tr></table>';

					    
					 
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';

		
		

?>
