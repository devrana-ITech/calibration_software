<?php
//FETCHING DATA
    //for LUX
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
				<tr>
				    <th class="text-center" style="width:20%;text-align:center;">Parameter</th>
				    <th class="text-center" style="width:10%;text-align:center;">Unit</th>
				    <th class="text-center" style="width:14%;text-align:center;">Standard Value</th>
					<th class="text-center" style="width:14%;text-align:center;">Standard Value (Corrected)</th>
					<th class="text-center" style="width:14%;text-align:center;">UUC Value</th>
					<th class="text-center" style="width:14%;text-align:center;">Error</th>
					<th class="text-center" style="width:14%;text-align:center;">Expanded Uncertainty (±)</th>
				</tr>';
                	$qry = $conn->query("select u9t.id,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_valuejohn, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_valuejohn,
                	
                	IF(LOCATE('.', nwoc.`std_resolution`) > 0, 
                       FORMAT((nwoc.`unformatted_avg_std`), LENGTH(SUBSTRING_INDEX(nwoc.`std_resolution`, '.', -1))), 
                       FORMAT((nwoc.`unformatted_avg_std`), 0)) AS base_standard_value, 
                    

                	IF(LOCATE('.', nwoc.`std_resolution`) > 0, 
                       FORMAT((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), LENGTH(SUBSTRING_INDEX(nwoc.`std_resolution`, '.', -1))), 
                       FORMAT((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), 0)) AS std_value,
                	
                	
                	
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution*10,'.',-1))) as exp_uncert1,
                		format(100*(SQRT(sum(u2))*2)/nwoc.spec_Value,2) as exp_uncert2,
                	
                		CASE 
                        WHEN ABS(100*(SQRT(sum(u2))*2)/nwoc.spec_Value) >= 0.004 THEN FORMAT(ROUND(100*(SQRT(sum(u2))*2)/nwoc.spec_Value, 2), 2) 
                        ELSE FORMAT(ROUND(100*(SQRT(sum(u2))*2)/nwoc.spec_Value, -FLOOR(LOG10(ABS(100*(SQRT(sum(u2))*2)/nwoc.spec_Value)))), -(1+FLOOR(LOG10(ABS(100*(SQRT(sum(u2))*2)/nwoc.spec_Value))))) 
                        END AS exp_uncert
                		
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_11_lux u9t 
                    where
                    u9t.id=nwoc.view_id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
			    $html .='<tr>
			    
			    
			    
			    
				<td style="width:20%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">Illuminace</td></tr>
				    </table>
				</td>
				<td style="width:10%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'</td></tr>
				    </table>
				</td>
				
				
				<td colspan="5" width="70%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $base_standard_value=$row['base_standard_value'];
				            $std_value=$row['std_value'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$base_standard_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$std_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$error.'</td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$exp_uncert.' %</td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
