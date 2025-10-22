<?php
//FETCHING DATA
    //for  Vernier Caliper 
    $html .='<table border="1" cellspacing="0" cellpadding="0">
    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			<tr>
			    <th class="text-center" style="width:10%;text-align:center;">Serial No.</th>
			    <th class="text-center" style="width:35%;text-align:center;">Parameter</th>
				<th class="text-center" style="width:25%;text-align:center;">Observed Value</th>
			</tr>
			
    $html .='<table border="1" cellspacing="0" cellpadding="0">
		    <tr><th style="width:100%;text-align:center;" colspan="12">Calibration Results</th></tr>
			<tr>
			    <th rowspan="2" class="text-center" style="width:10%;text-align:center;">Serial No.</th>
			    <th rowspan="2" class="text-center" style="width:35%;text-align:center;">Standard Reading</th>
                <th rowspan="2" class="text-center" style="width:25%;text-align:center;">Unit</th>
				<th colspan="3" class="text-center" style="width:25%;text-align:center;">UUC Reading</th>
				<th colspan="3" class="text-center" style="width:25%;text-align:center;">Error</th>
				<th colspan="3" class="text-center" style="width:30%;text-align:center;">Expanded Uncertainty (±)</th>
			</tr>
            <tr>
                <?php for($i=0; $i <3; $i++): ?>
                <th>Ext.Jaw</th><th>Int.Jaw</th><th>Depth</th>
                <?php endfor; ?>
             </tr>';
			   
            	$qry = $conn->query("select u9t.id,nwoc.spec_Value,nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`) as Standard_Value_1, nwoc.`unformatted_avg_uuc` as UUC_Value_1, 
                	(nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)) as ERROR_1,
                	
                	
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value1, 
                	replace(format(nwoc.`unformatted_avg_uuc` + nwoc.t3_max_error length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value, 
                	format((nwoc.`unformatted_avg_uuc` - (nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`)), 
                	length(substring_index(nwoc.`std_resolution`,'.',-1))) as error, nwoc.`std_resolution`, 
                	
                	
                	replace(format((nwoc.`unformatted_avg_uuc`+ nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as observed_value, 
                	
                	CASE 
                    WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                    ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                    END AS exp_uncert
                    
                    from nearest_by_high_uncert_woc nwoc, 
                    uncertainty_23_lenth u9t 
                    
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
				            $observed_value=$row['observed_value'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$observed_value.' </td></tr></table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
		        
		        
		       
		        
		        
		    $html .='<tr>
		                  <td style="width:12.50%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'</td></tr>
				    </table>
				    </td>
				
				<td colspan="5" width="87.50%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $observed_value=$row['observed_value'];
				            $exp_uncert=$row['exp_uncert'];
				            
				    $html .='<table border="1">
				        <tr>
				  <td class="text-center" style="width:14.29%;">
					  <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">1</td></tr></table>
					        </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">2</td></tr></table>
					   </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					  <td class="text-center" style="width:14.29%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center"></td>3</tr></table>
					  </td>
					</tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
