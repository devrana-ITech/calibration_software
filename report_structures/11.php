<?php
//FETCHING DATA
//for LUX
$html .= '<table border="1" cellspacing="0" cellpadding="0">
            <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
            <thead>
            <tr>
                <th class="text-center" style="width:20%;text-align:center;">Parameter</th>
                <th class="text-center" style="width:10%;text-align:center;">Unit</th>
                <th class="text-center" style="width:14%;text-align:center;">Standard Value</th>
                <th class="text-center" style="width:14%;text-align:center;">Standard Value (Corrected)</th>
                <th class="text-center" style="width:14%;text-align:center;">UUC Value</th>
                <th class="text-center" style="width:14%;text-align:center;">Error</th>
                <th class="text-center" style="width:14%;text-align:center;">Expanded Uncertainty (±)</th>
            </tr>
            </thead>';

$qry = $conn->query("select u9t.spec_Value, u9t.id,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
            nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
            (nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
            replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_valuejohn, 
            
            replace(format((nwoc.`unformatted_avg_std`),LENGTH(SUBSTRING_INDEX(nwoc.`std_resolution`, '.', -1))),',','') as base_standard_value,
            
            replace(IF(LOCATE('.', nwoc.`std_resolution`) > 0, 
                FORMAT((nwoc.`unformatted_avg_std`), LENGTH(SUBSTRING_INDEX(nwoc.`std_resolution`, '.', -1))), 
                FORMAT((nwoc.`spec_Value`), 0)),',','') AS base_standard_value_old, 
                
            replace(format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value2, 

            replace(IF(LOCATE('.', nwoc.`std_resolution`) > 0, 
                FORMAT((1*nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), LENGTH(SUBSTRING_INDEX(nwoc.`std_resolution`, '.', -1))), 
                FORMAT((1*nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), 0)),',','') AS std_value,
                
                
            replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','')-replace(format((nwoc.`t3_max_error`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1,   
                
                CEILING(1*(convert(nwoc.`unformatted_avg_std`, DOUBLE)-1*convert(t3_max_error, DOUBLE))) as std_valueJOHN1,
            
            	replace(format(CONVERT((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), DECIMAL(10,6)), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
            
            replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value_old, 
         
            replace(IF(LOCATE('.', nwoc.`uuc_resolition`) > 0, 
                FORMAT(1*nwoc.`unformatted_avg_uuc`, LENGTH(SUBSTRING_INDEX(1*nwoc.`uuc_resolition`, '.', -1))), 
                FORMAT(1*nwoc.`unformatted_avg_uuc`, 0)),',','') AS uuc_value,
                
            replace(format(CONVERT(nwoc.`unformatted_avg_uuc`, DECIMAL(10,6)), length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value1,
                
                replace(format(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1)))-format((nwoc.`spec_Value`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','')  as err,
            
                format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), LENGTH(SUBSTRING_INDEX(nwoc.`std_resolution`, '.', -1)))  as error, 
            
            nwoc.`std_resolution`, 
            format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution*10,'.',-1))) as exp_uncert1,
                format(100*(SQRT(sum(u2))*2)/nwoc.spec_Value,2) as exp_uncert2,
                
                 CASE 
                WHEN ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100) >= 0.004 THEN FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, 2), 2) 
                ELSE FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, -FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100)))), -(1+FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100))))) 
                END AS exp_uncert
              
                
            from nearest_by_high_uncert_woc nwoc, 
            uncertainty_11_lux u9t 
            where
            u9t.id=nwoc.view_id AND
            nwoc.order_child_no = '".$wid."' group by u9t.id");

$rows = [];
while($row = $qry->fetch_assoc()) {
    $rows[] = $row;
}

$rowCount = count($rows);

if ($rowCount > 0) {
    $html .= '<tbody>
    <tr>
                <td rowspan="' . $rowCount . '" style="width:20%;vertical-align:middle;text-align:center;">Illuminace</td>
                <td rowspan="' . $rowCount . '" style="width:10%;vertical-align:middle;text-align:center;">'.$parameter.'</td>
                <td style="width:14%;text-align:center;">'.$rows[0]['base_standard_value'].'</td>
                <td style="width:14%;text-align:center;">'.$rows[0]['std_value'].'</td>
                <td style="width:14%;text-align:center;">'.$rows[0]['uuc_value'].'</td>
                <td style="width:14%;text-align:center;">'.$rows[0]['error'].'</td>
                <td style="width:14%;text-align:center;">'.$rows[0]['exp_uncert'].' %</td>
              </tr>';

    for ($i = 1; $i < $rowCount; $i++) {
        $html .= '<tr>
                    <td style="width:14%;text-align:center;">'.$rows[$i]['base_standard_value'].'</td>
                    <td style="width:14%;text-align:center;">'.$rows[$i]['std_value'].'</td>
                    <td style="width:14%;text-align:center;">'.$rows[$i]['uuc_value'].'</td>
                    <td style="width:14%;text-align:center;">'.$rows[$i]['error'].'</td>
                    
                    <td style="width:14%;text-align:center;">'.$rows[$i]['exp_uncert'].' %</td>
                  </tr>';
    }
}

$html .= '</tbody>
</table>';
?>