<?php

//Main contents
//FETCHING DATA
    
    //service query for test by Masud//
    //for temparature
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
				<tr>
				    <th class="text-center" style="width:25%;text-align:center;">Parameter</th>
					<th class="text-center" style="width:18.75%;text-align:center;">Standard Value</th>
					<th class="text-center" style="width:18.75%;text-align:center;">UUC Value</th>
					<th class="text-center" style="width:18.75%;text-align:center;">Error</th>
					<th class="text-center" style="width:18.75%;text-align:center;">Expanded Uncertainty (¡¾) ¢ªC		
</th>
				</tr>';
				
				    // john 2-5-24
				    /*
				    $q="select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
                	replace(format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution*10,'.',-1))) as exp_uncert
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_6_temperature u9t 
                    where
                    u9t.id=nwoc.view_id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id"; echo $q;*/
                	$qry = $conn->query("select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
                	replace(format((nwoc.`avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	format(SQRT(sum(u2))*2, length(substring_index(nwoc.std_resolution*10,'.',-1))) as exp_uncert
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_6_temperature u9t 
                    where
                    u9t.id=nwoc.view_id AND
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
			    $html .='<tr>
				<td style="width:25%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
    				    <tr><td align="center"></td></tr>
				        <tr><td align="center">'.$parameter.' in Â°C</td></tr>
				    </table>
				</td>
				<td colspan="5" width="75%">';
				        while($row= $qry->fetch_assoc()):
				            $spec_Value=$row['spec_Value'];
				            $std_value=$row['std_value'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				    $html .='<table border="1">
				        <tr>
					        <td class="text-center" style="width:25%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$std_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:25%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:25%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$error.'</td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="width:25%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$exp_uncert.'</td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
