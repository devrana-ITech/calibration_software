<?php
//FETCHING DATA
    //for  Length

   $html .= '<table border="1" cellspacing="0" cellpadding="0">
    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
    <thead>
    <tr>
        <th style="width:10%;text-align:center;">Serial No.</th>
        <th style="width:50%;text-align:center;">Parameter</th>
        <th style="width:15%;text-align:center;">Observed Value</th>
        <th style="width:25%;text-align:center;">Expanded Uncertainty (±)</th>
    </tr>
    </thead>';
			   
            $qry = $conn->query("
    SELECT 
        u9t.id,
        u9t.param_text,
        nwoc.spec_Value,
        nwoc.view_id,
        nwoc.order_child_no,
        nwoc.std_e_id,
        nwoc.uuc_e_id,
        nwoc.unformatted_avg_std,
        nwoc.std_t1,
        nwoc.t3_max_error,
        (nwoc.unformatted_avg_std - nwoc.t3_max_error) AS Standard_Value_1,
        nwoc.unformatted_avg_uuc AS UUC_Value_1,
        (nwoc.unformatted_avg_uuc - (nwoc.unformatted_avg_std - nwoc.t3_max_error)) AS ERROR_1,
        REPLACE(FORMAT((nwoc.unformatted_avg_std - nwoc.t3_max_error), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS std_value1,
        REPLACE(FORMAT((nwoc.unformatted_avg_uuc + nwoc.t3_max_error), LENGTH(SUBSTRING_INDEX(nwoc.uuc_resolition,'.',-1))), ',', '') AS uuc_value,
        FORMAT((nwoc.unformatted_avg_uuc - (nwoc.unformatted_avg_std - nwoc.t3_max_error)), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))) AS error,
        nwoc.std_resolution,
        REPLACE(FORMAT((nwoc.unformatted_avg_uuc + nwoc.t3_max_error), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS observed_val,
        CASE 
            WHEN ABS(SQRT(SUM(u2)) * 2) >= 0.004 THEN FORMAT(ROUND(SQRT(SUM(u2)) * 2, 2), 2)
            ELSE FORMAT(ROUND(SQRT(SUM(u2)) * 2, -FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))), -(1 + FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))))
            END AS exp_uncert
        from  nearest_by_high_uncert_woc nwoc,
                uncertainty_23_length u9t 
                where u9t.id= nwoc.view_id and
                nwoc.order_child_no = '".$wid."' and
                u9t.param_text ='End face to first graduation Line'
        group by 
                u9t.id limit 1");

		  $html .= '<tbody>
		  <tr>
    <td colspan="5" width="100%">';
			$i = 1;
while ($row = $qry->fetch_assoc()):
    $observed_value = $row['observed_val'];
    $exp_uncert = $row['exp_uncert'];
    $parameter = $row['param_text'];

    $html .= '<table border="1" width="100%" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width:10%;text-align:center;">'.$i++.'</td>
            <td style="width:50%;text-align:center;">'.$parameter.'</td>
            <td style="width:15%;text-align:center;">'.$observed_value.'</td>
            <td style="width:25%;text-align:center;">'.$exp_uncert.' mm</td>
        </tr>
    </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
				</tbody>
			</table>';
			
			
			
			
			
   $html .= '<table border="1" cellspacing="0" cellpadding="0">
    <thead>
    <tr>
        <th style="width:10%;text-align:center;">Serial No.</th>
        <th style="width:50%;text-align:center;">Deviation from nominal length between</th>
        <th style="width:15%;text-align:center;">Observed Error</th>
        <th style="width:25%;text-align:center;">Expanded Uncertainty (±)</th>
    </tr>
    <thead>';
			   
            $qry2 = $conn->query("
    SELECT 
        u9t.id,
        u9t.param_text,
        nwoc.spec_Value,
        nwoc.view_id,
        nwoc.order_child_no,
        nwoc.std_e_id,
        nwoc.uuc_e_id,
        nwoc.unformatted_avg_std,
        nwoc.std_t1,
        nwoc.t3_max_error,
        (nwoc.unformatted_avg_std - nwoc.t3_max_error) AS Standard_Value_1,
        nwoc.unformatted_avg_uuc AS UUC_Value_1,
        (nwoc.unformatted_avg_uuc - (nwoc.unformatted_avg_std - nwoc.t3_max_error)) AS ERROR_1,
        REPLACE(FORMAT((nwoc.unformatted_avg_std - nwoc.t3_max_error), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS std_value1,
        REPLACE(FORMAT((nwoc.unformatted_avg_uuc + nwoc.t3_max_error), LENGTH(SUBSTRING_INDEX(nwoc.uuc_resolition,'.',-1))), ',', '') AS uuc_value,
        FORMAT((nwoc.unformatted_avg_uuc - (nwoc.unformatted_avg_std - nwoc.t3_max_error)), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))) AS error,
        nwoc.std_resolution,
        REPLACE(FORMAT(((nwoc.unformatted_avg_uuc + nwoc.t3_max_error)-nwoc.spec_Value), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS observed_value,
        FORMAT(SUM((nwoc.unformatted_avg_uuc + nwoc.t3_max_error) - nwoc.spec_Value),3) AS sum_observed_value1,
        CASE 
            WHEN ABS(SQRT(SUM(u2)) * 2) >= 0.004 THEN FORMAT(ROUND(SQRT(SUM(u2)) * 2, 2), 2)
            ELSE FORMAT(ROUND(SQRT(SUM(u2)) * 2, -FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))), -(1 + FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))))
            END AS exp_uncert
        from nearest_by_high_uncert_woc nwoc,
                uncertainty_23_length u9t 
                where
                u9t.id=nwoc.view_id AND
                nwoc.order_child_no = '".$wid."' AND NOT
                u9t.param_text ='End face to first graduation Line'
                group by u9t.id");

		  $html .= '<tbody>
		  <tr>
   
    <td colspan="5" width="100%">';
		$i = 1;
        $sum = 0;

while ($row = $qry2->fetch_assoc()):
    $observed_value = $row['observed_value'];
    $exp_uncert = $row['exp_uncert'];
    $parameter = $row['param_text'];
    
    $sum += $observed_value;

    $html .= '<table border="1" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td style="width:10%;text-align:center;">' . $i++ . '</td>
                    <td style="width:50%;text-align:center;">' . $parameter . '</td>
                    <td style="width:15%;text-align:center;">' . $observed_value . '</td>
                    <td style="width:25%;text-align:center;">' . $exp_uncert . ' mm</td>
                </tr>
            </tbody>
            </table>';
endwhile;

				$html .='</td>
			</table>';
			
			
			
			
			
						
   $html .= '<table border="1" cellspacing="0" cellpadding="0">';
			   
            $qry3 = $conn->query("
    SELECT 
        u9t.param_text,
       
        FORMAT(((nwoc.unformatted_avg_uuc + nwoc.t3_max_error) - nwoc.spec_Value),3) AS sum_observed_value1,
        
        CASE 
            WHEN ABS(SQRT(SUM(u2)) * 2) >= 0.004 THEN FORMAT(ROUND(SQRT(SUM(u2)) * 2, 2), 2)
            ELSE FORMAT(ROUND(SQRT(SUM(u2)) * 2, -FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))), -(1 + FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))))
            END AS exp_uncert
            
        from nearest_by_high_uncert_woc nwoc,
                uncertainty_23_length u9t 
                where
                u9t.id=nwoc.view_id AND
                nwoc.order_child_no = '".$wid."'
                group by u9t.id");

		  $html .= '<tr>
   
    <td colspan="5" width="100%">';
		$i = 1;
		$sum2=0;
while ($row = $qry3->fetch_assoc()):
    $sum_observed_value = $row['sum_observed_value1'];
    $exp_uncert = $row['exp_uncert'];
    $parameter = $row['param_text'];
    $sum2 +=$sum_observed_value;
endwhile;
				$html .='</td>
				</tr>
				<tr>
                    <td style="width:60%;text-align:center;">Cumulative Error in Full Range</td>
                    <td style="width:15%;text-align:center;">'.$sum2.'</td>
                    <td style="width:25%;text-align:center;">'.$exp_uncert.' mm</td>
                </tr>
			</table>';
			
?>
