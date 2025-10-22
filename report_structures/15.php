<?php
//FETCHING DATA
    //for Pressure
        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			    <thead>
				<tr>
				    <th style="width:14.29%;text-align:center;">Parameter</th>
					<th style="width:14.29%;text-align:center;">Mean Value of Standard</th>
					<th style="width:14.29%;text-align:center;">Ascending Pressure of Std</th>
					<th style="width:14.29%;text-align:center;">Descending Pressure of Std</th>
					<th style="width:14.29%;text-align:center;">Mean Value of UUC</th>
					<th style="width:14.29%;text-align:center;">Error</th>
					<th style="width:14.29%;text-align:center;">Expanded Uncertainty (±)</th>
				</tr>
				</thead>';
				
				$qry = $conn->query("select nd.error_cur, u9t.id,nwoc.spec_Value,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, nwoc.`t1`, nwoc.`error_cur`,
                replace(format((nwoc.`t5`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as asc_std, 
                replace(format((nwoc.`t6`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as desc_std,       
                replace(format(((nwoc.`u1`+nwoc.`u2`+nwoc.`u3`+nwoc.`u4`) / 4),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as avg_uuc,
                replace(format((((nwoc.`t5` - nwoc.error_cur) + (nwoc.t6 - nd.error_cur)) / 2), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as mean_val_std, 
           
                replace(format(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`resolution`,'.',-1)))-format((nwoc.`unformatted_avg_std`- nwoc.`error_cur`), length(substring_index(nwoc.`std_resolution`,'.',-1))),length(substring_index(nwoc.`resolution`,'.',-1))),',','')  as error_new,

               format((((nwoc.`u1`+nwoc.`u2`+nwoc.`u3`+nwoc.`u4`) / 4) - (((nwoc.`t5` - nwoc.error_cur) + (nwoc.t6 -nd.error_cur))/2)),length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, 
                  			FORMAT(ROUND(SQRT(sum(u9t.u2))*2, 2),4) as exp_uncert1,
                CASE 
                WHEN ABS(SQRT(sum(u9t.u2))*2) >= 0.0004 THEN FORMAT(ROUND(SQRT(sum(u9t.u2))*2, 2), 2) 
                ELSE FORMAT(ROUND(SQRT(sum(u9t.u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u9t.u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u9t.u2))*2))))) 
                END AS exp_uncert
                                	
                                	                	
                from view_raw_data_t_new nwoc, 
                uncertainty_15_pressure u9t, new_drift nd
                where
                 u9t.id=nwoc.id AND
                 nd.uuc_e_id = nwoc.std_e_id AND
                 nd.unit = nwoc.unit AND
                 nd.specified_value = nwoc.spec_value_cur AND
                 nd.parameter_name = 'Descending' AND
                nwoc.order_child_no = '".$wid."'  group by u9t.id");
				
            
			    $html .='<tbody>
			    <tr>
				<td style="width:14.29%;">
				    <table width="90%" height="100%" style="padding:500px 100px 100px 100px" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'&nbsp;'.$unit.'</td></tr>
				    </table>
				</td>
				<td colspan="5" width="85.71%">';
				        while($row= $qry->fetch_assoc()):
				            $mean_val_std=$row['mean_val_std'];
				            $asc_std=$row['asc_std'];
				            $desc_std=$row['desc_std'];
				            $avg_uuc=$row['avg_uuc'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				    $html .='<table border="1">
				        <tr>
					        <td style="width:16.67%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$mean_val_std.'</td></tr></table>
					        </td>
					        <td style="width:16.67%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$asc_std.'</td></tr></table>
					        </td>
					        <td style="width:16.67%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$desc_std.'</td></tr></table>
					        </td>
					        <td style="width:16.67%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$avg_uuc.'</td></tr></table>
					        </td>
					        <td style="width:16.67%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error.'</td></tr></table>
					        </td>
					        <td style="width:16.67%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert.' bar</td></tr></table>
					        </td>
					    </tr>
					    </tbody>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>