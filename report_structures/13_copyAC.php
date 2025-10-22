<?php
//FETCHING DATA
    //for AC VOLTAGE
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
				<tr>
				    <th class="text-center" style="width:12.50%;text-align:center;">Parameter</th>
				    <th class="text-center" style="width:12.50%;text-align:center;">Sr.No</th>
				    <th class="text-center" style="width:12.50%;text-align:center;">Unit</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Standard Value</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Standered Value (Corrected)</th>
					<th class="text-center" style="width:12.50%;text-align:center;">UUC Value</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Error</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Expanded Uncertainity (±)%</th>
				</tr>';
				    /*echo $q="select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, 
                	nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
                	replace(format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1,
                	
                		CASE 
                        WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                        ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                        END AS exp_uncert
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_31_dc_voltage u9t 
                    where
                    u9t.id=nwoc.view_id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id";*/
                    
                	$qry = $conn->query("select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, 
                	nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
                	
                	replace(format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
                	replace(format((nwoc.avg_std - nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as spec_Val2, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	
                	replace(format((nwoc.`spec_Value`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as spec_Val,
                	
                	replace(format(format(nwoc.`avg_std`, length(substring_index(nwoc.`uuc_resolition`,'.',-1)))-format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','')  as john,
                	
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`spec_Value`- nwoc.`t3_max_error`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	format(SQRT(sum(u9t.u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1, 
                	
                	CASE 
                        WHEN ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100) >= 0.004 THEN FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, 3), 3) 
                        ELSE FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, -FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100)))), -(1+FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100))))) 
                        END AS exp_uncert1a, 
                	
                		CASE 
                        WHEN ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100) >= 0.004 THEN FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, 2), 2) 
                        ELSE FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, -FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100)))), -(1+FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100))))) 
                        END AS exp_uncert_pct, 

                    nwoc.unit
                        
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_13_thermo_hygrometer u9t 
                    where
                    u9t.id=nwoc.view_id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
                    
			    $html .='<tr>
				
				<td style="width:12.50%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'</td></tr>
				    </table>
				</td>
				
				<td colspan="5" width="87.50%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $std_value=$row['std_value'];
				            $spec_Val=$row['spec_Val'];
				            $unit=$row['unit'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error'];
				            $base_standard_value=$row['base_standard_value'];
				            $spec_Val2=$row['spec_Val2'];
				            $exp_uncert=$row['exp_uncert1a'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					         <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$unit.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$spec_Val.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$spec_Val2.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert.'</td></tr></table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
