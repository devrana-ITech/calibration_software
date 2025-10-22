<?php
//FETCHING DATA
    //for Non-Contact RPM
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
				<tr>
				    <th class="text-center" style="width:16.66%;text-align:center;">Parameter</th>
					<th class="text-center" style="width:16.66%;text-align:center;">Standard Value</th>
					<th class="text-center" style="width:16.66%;text-align:center;">Standered Value (Corrected)</th>
					<th class="text-center" style="width:16.66%;text-align:center;">UUC Value</th>
					<th class="text-center" style="width:16.66%;text-align:center;">Error</th>
					<th class="text-center" style="width:16.66%;text-align:center;">Expanded Uncertainty (±)</th>
				</tr>';
				
                	$qry = $conn->query("select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, 
                	nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
                	replace(format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value2, 
                	
                		CASE
                            WHEN nwoc.`std_resolution` LIKE '%.%' THEN replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') 
                            ELSE ROUND(nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)
                        END AS std_value,
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value1,
                	
                    	CASE
                            WHEN nwoc.`std_resolution` LIKE '%.%' THEN replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') 
                            ELSE ROUND(nwoc.`unformatted_avg_std`)
                        END AS base_standard_value,
                	
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value1, 
                	
                	    CASE
                            WHEN nwoc.`uuc_resolition` LIKE '%.%' THEN  replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','')
                            ELSE ROUND(nwoc.`unformatted_avg_uuc`)
                        END AS uuc_value,
                	
                	
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), length(substring_index(nwoc.`std_resolution`,'.',-1))) as error1, nwoc.`std_resolution`, 
                	
                	    CASE
                            WHEN nwoc.`std_resolution` LIKE '%.%' THEN  replace(format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','')
                            ELSE ROUND((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)))
                        END AS error,
                	                	
                	format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1,
                	
                		CASE 
                        WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                        ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                        END AS exp_uncert
                	
                	
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_45_non_contact_RPM u9t 
                    where
                    u9t.id=nwoc.view_id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
			    $html .='<tr>
				<td style="width:16.66%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'</td></tr>
				    </table>
				</td>
				<td colspan="5" width="83.34%">';
				        while($row= $qry->fetch_assoc()):
				            $base_standard_value=$row['base_standard_value'];
				            //$uuc_value=$row['t3_max_error'];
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
					                <tr>
					                    <td align="center" width="50%">'.$exp_uncert.'</td>
					                    <td align="center" width="50%">'.$unit.'</td>
					                </tr>
				                </table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
