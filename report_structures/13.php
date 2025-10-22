<?php
//FETCHING DATA
//for Thermo-Hygrometer
$html .= '<table border="1" cellspacing="0" cellpadding="0">
            <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
            <thead>
            <tr>
                <th class="text-center" style="width:20%;text-align:center;">Parameter</th>
                <th class="text-center" style="width:16%;text-align:center;">Standard Value</th>
                <th class="text-center" style="width:16%;text-align:center;">Standard Value (Corrected)</th>
                <th class="text-center" style="width:16%;text-align:center;">UUC Value</th>
                <th class="text-center" style="width:16%;text-align:center;">Error</th>
                <th class="text-center" style="width:16%;text-align:center;">Expanded Uncertainty (±)</th>
            </tr>
            </thead>';

$qry = $conn->query("select u9t.id,nwoc.`spec_Value`,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
            nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
            (nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
            replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_valuejohn, 
            
            replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_valuejohn,
           	
           	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
            replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	
            replace(format(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1)))-format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','')  as error_new,
         
            replace(IF(LOCATE('.', nwoc.`uuc_resolition`) > 0, 
                FORMAT(nwoc.`unformatted_avg_uuc`, LENGTH(SUBSTRING_INDEX(nwoc.`uuc_resolition`, '.', -1))), 
                FORMAT(nwoc.`unformatted_avg_uuc`, 0)),',','') AS uuc_value,
            
            
                format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), length(substring_index(nwoc.`std_resolution`,'.',-1)))  as error, 
            
            nwoc.`std_resolution`, 
            format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1,
                format(100*(SQRT(sum(u2))*2)/nwoc.spec_Value,2) as exp_uncert2,
            
                CASE 
                WHEN ABS(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1) >= 0.004 THEN FORMAT(ROUND(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1, 2), 2) 
                ELSE FORMAT(ROUND(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1, -FLOOR(LOG10(ABS(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1)))), -(1+FLOOR(LOG10(ABS(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1))))) 
                END AS exp_uncert3,
                
            	    CASE 
                    WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                    ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                    END AS exp_uncert,
                    
                    nwoc.unit
                
            from nearest_by_high_uncert_woc nwoc, 
            uncertainty_13_thermo_hygrometer u9t 
            where
            u9t.id=nwoc.view_id AND
            nwoc.order_child_no = '".$wid."' AND
            nwoc.parameter_name = 'Temperature'
            group by u9t.id");

$rows = [];
while($row = $qry->fetch_assoc()) {
    $rows[] = $row;
}

$rowCount = count($rows);

if ($rowCount > 0) {
    $html .= '<tbody>
    <tr>
                <td rowspan="' . $rowCount . '" style="width:20%;vertical-align:middle;text-align:center;">Temperature in °C</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['base_standard_value'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['std_value'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['uuc_value'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['error'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['exp_uncert'].'  °C</td>
              </tr>';

    for ($i = 1; $i < $rowCount; $i++) {
        $html .= '<tr>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['base_standard_value'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['std_value'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['uuc_value'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['error'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['exp_uncert'].'  °C</td>
                  </tr>';
    }
}

$html .= '</tbody>
</table>';






$html .= '<table border="1" cellspacing="0" cellpadding="0">';

$qry2 = $conn->query("select u9t.id,nwoc.`spec_Value`,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
            nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
            (nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
            replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_valuejohn, 
            
            replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_valuejohn,
            
           	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
            replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	
            replace(format(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1)))-format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','')  as error_new,
         
            replace(IF(LOCATE('.', nwoc.`uuc_resolition`) > 0, 
                FORMAT(nwoc.`unformatted_avg_uuc`, LENGTH(SUBSTRING_INDEX(nwoc.`uuc_resolition`, '.', -1))), 
                FORMAT(nwoc.`unformatted_avg_uuc`, 0)),',','') AS uuc_value,
            
            
                format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), length(substring_index(nwoc.`std_resolution`,'.',-1)))  as error, 
            
            nwoc.`std_resolution`, 
            format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1,
                format(100*(SQRT(sum(u2))*2)/nwoc.spec_Value,2) as exp_uncert2,
            
                CASE 
                WHEN ABS(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1) >= 0.004 THEN FORMAT(ROUND(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1, 2), 2) 
                ELSE FORMAT(ROUND(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1, -FLOOR(LOG10(ABS(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1)))), -(1+FLOOR(LOG10(ABS(100*(SQRT(sum(u2))*2)/nwoc.parameter_name*1))))) 
                END AS exp_uncert3,
                
            	    CASE 
                    WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                    ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                    END AS exp_uncert,
                    
                    nwoc.unit
                
            from nearest_by_high_uncert_woc nwoc, 
            uncertainty_13_thermo_hygrometer u9t 
            where
            u9t.id=nwoc.view_id AND
            nwoc.order_child_no = '".$wid."' AND
            nwoc.parameter_name = 'Relative Humidity'
            group by u9t.id");

$rows = [];
while($row = $qry2->fetch_assoc()) {
    $rows[] = $row;
}

$rowCount = count($rows);

if ($rowCount > 0) {
    $html .= '<tr>
                <td rowspan="' . $rowCount . '" style="width:20%;vertical-align:middle;text-align:center;">Relative Humidity in %RH</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['base_standard_value'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['std_value'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['uuc_value'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['error'].'</td>
                <td style="width:16%;text-align:center;">'.$rows[0]['exp_uncert'].'   %RH</td>
              </tr>';

    for ($i = 1; $i < $rowCount; $i++) {
        $html .= '<tr>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['base_standard_value'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['std_value'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['uuc_value'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['error'].'</td>
                    <td style="width:16%;text-align:center;">'.$rows[$i]['exp_uncert'].'   %RH</td>
                  </tr>';
    }
}

$html .= '</table>';
?>