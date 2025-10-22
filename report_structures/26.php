<?php
//FETCHING DATA
    //for Mass
        $html .='<table border="1" cellspacing="0" cellpadding="0">
        
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			<thead>
				<tr>
				    <th class="text-center" style="width:5%;text-align:center;">S/L</th>
					<th class="text-center" style="width:15.83%;text-align:center;">Nominal Value <br> in g</th>
					<th class="text-center" style="width:15.83%;text-align:center;">Marking <br> *</th>
					<th class="text-center" style="width:15.83%;text-align:center;">Standard Value <br> in g</th>
					<th class="text-center" style="width:15.83%;text-align:center;">UUC Value <br> in g</th>
					<th class="text-center" style="width:15.83%;text-align:center;">Error <br> in g</th>
					<th class="text-center" style="width:15.83%;text-align:center;">Uncertainty <br> in g</th>
				</tr>
			</thead>';
                	$qry = $conn->query("select u9t.id, nwoc.spec_Value,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	 nwoc.`error_cur`, (nwoc.`unformatted_avg_std`- nwoc.`error_cur`) as Standard_Value_1, 
                	nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`error_cur`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`error_cur`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1,
                	
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`error_cur`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value,
                	replace(format((nwoc.`spec_Value`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as spec_Val1,
                	format((nwoc.`spec_Value`),3) as spec_Val,
                	
                	format(nwoc.unformatted_avg_uuc,4) as uuc_value1,
                	
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`resolution`,'.',-1))),',','') as uuc_value, 
                	format(nwoc.`unformatted_avg_uuc`, 6) as uuc_value1, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`error_cur`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	format(SQRT(sum(u9t.u2))*2, length(substring_index(nwoc.std_resolution,'.',-1))) as exp_uncert1,
                
                   
                    FORMAT(ROUND(SQRT(sum(u9t.u2))*2, 6), 6) as exp_uncert, 
                        
                
                		CASE 
                        WHEN ABS(SQRT(sum(u9t.u2))*2) >= 0.0004 THEN FORMAT(ROUND(SQRT(sum(u9t.u2))*2, 2), 2) 
                        ELSE FORMAT(ROUND(SQRT(sum(u9t.u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u9t.u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u9t.u2))*2))))) 
                        END AS exp_uncert1,
                     
                        nwoc.position 
                	
                	
                    from view_raw_data_t_new_mass nwoc, 
                    uncertainty_26_mass u9t 
                    where
                    u9t.id=nwoc.id AND 
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
			    $html .='
			    <tbody>
			    <tr>
				
				
				<td colspan="7" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $param_text = $row['position'];
				            $spec_value = $row['spec_Val'];
				            $base_standard_value=$row['base_standard_value'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" padding-right: 40px; style="width:5%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15.83%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$spec_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15.83%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$param_text.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15.83%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$base_standard_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15.83%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15.83%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15.83%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert.'</td></tr></table>
					        </td>
					        
					    </tr>
					    </tbody>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
