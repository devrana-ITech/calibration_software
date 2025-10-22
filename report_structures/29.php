<?php
//FETCHING DATA
    //for DC VOLTAGE
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			    <thead>
				<tr>
				    <th class="text-center" style="width:12.50%;text-align:center;">Parameter</th>
				    <th class="text-center" style="width:12.50%;text-align:center;">Sr.No</th>
				    <th class="text-center" style="width:12.50%;text-align:center;">Unit</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Standard Value</th>
						<th class="text-center" style="width:12.50%;text-align:center;">Standered Value (Corrected)</th>
					<th class="text-center" style="width:12.50%;text-align:center;">UUC Value</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Error</th>
					<th class="text-center" style="width:12.50%;text-align:center;">Expanded Uncertainity (±)%</th>
				</tr>
				</thead>';
				    
                	$qry = $conn->query("select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`,
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, 
                	nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as spec_Val,
                	
                	replace(format((nwoc.`unformatted_avg_std`- rdt.u20), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as spec_Val2, 
                	
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	
                	
                	replace(format(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1)))-format((nwoc.`unformatted_avg_std`- rdt.u20), length(substring_index(nwoc.`std_resolution`,'.',-1))),length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','')  as error_new,
                	
                	
                	format((nwoc.unformatted_avg_uuc-( nwoc.`unformatted_avg_std`- rdt.u20)), length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, 
                	
                	rdt.u20, nwoc.`std_resolution`, 
                	
                	format(SQRT(sum(u9t.u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1, 
                	
                    CASE 
                        WHEN ABS(SQRT(sum(u9t.u2))*2) >= 0.004 THEN FORMAT(SQRT(sum(u9t.u2))*2, 3) 
                        ELSE FORMAT(ROUND(SQRT(sum(u9t.u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u9t.u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u9t.u2))*2))))) 
                        END AS exp_uncert1a,                
                	
                        
                   CASE 
                        WHEN ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100) >= 0.004 THEN FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, 2), 2) 
                        ELSE FORMAT(ROUND(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100, -FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100)))), -(1+FLOOR(LOG10(ABS(((SQRT(sum(u9t.u2))*2)/nwoc.`spec_Value`)*100))))) 
                        END AS exp_uncert22, 


                    nwoc.unit
                        
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_29_dc_current u9t, raw_data_t rdt
                    where
                    u9t.id=nwoc.view_id AND
                    rdt.order_child_no=nwoc.order_child_no AND
                    nwoc.view_id = rdt.id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
                    
			    $html .='<tbody>
			    <tr>
				
				<td style="width:12.50%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'</td></tr>
				    </table>
				</td>
				
				<td colspan="5" width="87.50%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $spec_Val=$row['spec_Val'];
				            $spec_Val2=$row['spec_Val2'];
				            $unit=$row['unit'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error_new'];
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
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert.' %</td></tr></table>
					        </td>
					    </tr>
					    </tbody>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
