<?php
//FETCHING DATA
    //for  Length

   $html .= '<table border="1" cellspacing="0" cellpadding="0">
    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
    <tr>
        <th style="width:10%;text-align:center;">Serial No.</th>
        <th style="width:50%;text-align:center;">Parameter</th>
        <th style="width:20%;text-align:center;">Observed Value</th>
        <th style="width:20%;text-align:center;">Expanded Uncertainty (±)</th>
    </tr>';
			   
            $qry = $conn->query("
    SELECT 
        u9t.id,
        nwoc.param_text,
        nwoc.spec_Value,
        nwoc.id,
        nwoc.order_child_no,
        nwoc.std_e_id,
        nwoc.uuc_e_id,
        nwoc.unformatted_avg_std,
        nwoc.t1,
        nwoc.error_cur,
        (nwoc.unformatted_avg_std - nwoc.error_cur) AS Standard_Value_1,
        nwoc.unformatted_avg_uuc AS UUC_Value_1,
        (nwoc.unformatted_avg_uuc - (nwoc.unformatted_avg_std - nwoc.error_cur)) AS ERROR_1,
        REPLACE(FORMAT((nwoc.unformatted_avg_std - nwoc.error_cur), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS std_value1,
        REPLACE(FORMAT((nwoc.unformatted_avg_uuc + nwoc.error_cur), LENGTH(SUBSTRING_INDEX(nwoc.resolution,'.',-1))), ',', '') AS uuc_value,
        FORMAT((nwoc.unformatted_avg_uuc - (nwoc.unformatted_avg_std - nwoc.error_cur)), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))) AS error,
        nwoc.resolution,
        REPLACE(FORMAT((nwoc.unformatted_avg_uuc + nwoc.error_cur), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS observed_val,
        CASE 
            WHEN ABS(SQRT(SUM(u9t.u2)) * 2) >= 0.004 THEN FORMAT(ROUND(SQRT(SUM(u9t.u2)) * 2, 2), 2)
            ELSE FORMAT(ROUND(SQRT(SUM(u9t.u2)) * 2, -FLOOR(LOG10(ABS(SQRT(SUM(u9t.u2)) * 2)))), -(1 + FLOOR(LOG10(ABS(SQRT(SUM(u9t.u2)) * 2)))))
            END AS exp_uncert
        from view_raw_data_t_new nwoc, 
                uncertainty_23_length u9t 
                where
                
                nwoc.order_child_no = '".$wid."' 
        group by 
                u9t.id
                     
        LIMIT 1");

		  $html .= '<tr>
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
            <td style="width:20%;text-align:center;">'.$observed_value.'</td>
            <td style="width:20%;text-align:center;">'.$exp_uncert.' mm</td>
        </tr>
    </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
			
			
			
			
			
   $html .= '<table border="1" cellspacing="0" cellpadding="0">
    
    <tr>
        <th style="width:10%;text-align:center;">Serial No.</th>
        <th style="width:50%;text-align:center;">Parameter</th>
        <th style="width:20%;text-align:center;">Observed Value</th>
        <th style="width:20%;text-align:center;">Expanded Uncertainty (±)</th>
    </tr>';
			   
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
        REPLACE(FORMAT(((nwoc.unformatted_avg_uuc + nwoc.t3_max_error)-nwoc.spec_Value), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS observed_value,
        REPLACE(FORMAT(SUM((nwoc.unformatted_avg_uuc + nwoc.t3_max_error)-nwoc.spec_Value), LENGTH(SUBSTRING_INDEX(nwoc.std_resolution,'.',-1))), ',', '') AS sum_observed_value1,
        
        CASE 
            WHEN ABS(SQRT(SUM(u2)) * 2) >= 0.004 THEN FORMAT(ROUND(SQRT(SUM(u2)) * 2, 2), 2)
            ELSE FORMAT(ROUND(SQRT(SUM(u2)) * 2, -FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))), -(1 + FLOOR(LOG10(ABS(SQRT(SUM(u2)) * 2)))))
            END AS exp_uncert
        from nearest_by_high_uncert_woc nwoc,
                uncertainty_23_length u9t 
                where
                u9t.id=nwoc.view_id AND
                nwoc.order_child_no = '".$wid."' 
        group by 
                u9t.id");

		  $html .= '<tr>
   
    <td colspan="5" width="100%">';
			$i = 1;
while ($row = $qry->fetch_assoc()):
    $observed_value = $row['observed_value'];
    $exp_uncert = $row['exp_uncert'];
    $parameter = $row['param_text'];
    $sum_observed_value = $row['sum_observed_value1'];

    $html .='<table border="1" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td style="width:10%;text-align:center;">'.$i++.'</td>
                    <td style="width:50%;text-align:center;">'.$parameter.'</td>
                    <td style="width:20%;text-align:center;">'.$observed_value.'</td>
                    <td rowspan="7" style="width:20%;text-align:center;">'.$exp_uncert.' mm</td>
                </tr>
            </table>';
        endwhile ;
        			 
				$html .='</td>
				</tr>
				<tr>
                    <td style="width:10%;text-align:center;">'.$i++.'</td>
                    <td style="width:50%;text-align:center;">'.$parameter.'</td>
                    <td style="width:20%;text-align:center;">'.$sum_observed_value.'</td>
                    <td style="width:20%;text-align:center;">'.$exp_uncert.' mm</td>
                </tr>
			</table>';
?>
