<?php
//FETCHING DATA
    //for Thermo-Hygrometer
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
				
				    // john 2-5-24
				    /*$q="SELECT 
                	eeu.order_child_no,eeu.std_e_id, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    eeu.error2 as error2,
                    eeu.resolution,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.resolution,'.',-1))) as uuc_value, 
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1)))), length(substring_index(eeu.resolution,'.',-1))) as error, eeu.exp_uncert
                
                	FROM 
                      error_exp_uncert eeu, view_raw_data_t vrdt
                    WHERE 
                    	eeu.order_child_no=vrdt.order_child_no AND
                        eeu.std_e_id = vrdt.std_e_id AND
                        eeu.id=vrdt.id AND
                        eeu.specified_value = vrdt.spec_Value AND
                        eeu.`order_child_no`='".$_GET['id']."' AND
                        vrdt.service_id='$sid'
                        order by vrdt.id"; echo $q;*/
                	$qry = $conn->query("SELECT 
                	eeu.order_child_no,eeu.std_e_id, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    eeu.error2 as error2,
                    eeu.resolution,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.resolution,'.',-1))) as uuc_value, 
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1)))), length(substring_index(eeu.resolution,'.',-1))) as error, eeu.exp_uncert
                
                	FROM 
                      error_exp_uncert eeu, view_raw_data_t vrdt
                    WHERE 
                    	eeu.order_child_no=vrdt.order_child_no AND
                        eeu.std_e_id = vrdt.std_e_id AND
                        eeu.id=vrdt.id AND
                        eeu.specified_value = vrdt.spec_Value AND
                        eeu.`order_child_no`='".$wid."' 
                        order by vrdt.id");
			    $html .='<tr>
				<td style="width:16.66%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'&nbsp;'.$unit.'</td></tr>
				    </table>
				</td>
				<td colspan="5" width="83.34%">';
				        while($row= $qry->fetch_assoc()):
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
					                <tr><td align="center">'.$exp_uncert.'</td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
        		$html .='</td>
        			<td style="width:20%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$exp_uncert.'</td></tr>
				    </table>
				    </td>
				</tr>';
				//For Relative Humidity
				$qry = $conn->query("SELECT 
                	eeu.order_child_no,eeu.std_e_id, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    eeu.error2 as error2,
                    eeu.resolution,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.resolution,'.',-1))) as uuc_value, 
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.resolution,'.',-1)))), length(substring_index(eeu.resolution,'.',-1))) as error, eeu.exp_uncert
                
                	FROM 
                      error_exp_uncert eeu, view_raw_data_t vrdt
                    WHERE 
                    	eeu.order_child_no=vrdt.order_child_no AND
                        eeu.std_e_id = vrdt.std_e_id AND
                        eeu.id=vrdt.id AND
                        eeu.specified_value = vrdt.spec_Value AND
                        eeu.`order_child_no`='".$wid."' 
                        order by vrdt.id");
			    $html .='<tr>
				<td style="width:20%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$parameter.'&nbsp;'.$unit.'</td></tr>
				    </table>
				</td>
				<td colspan="5" width="60%">';
				        while($row= $qry->fetch_assoc()):
				            $std_value=$row['std_value'];
				            $uuc_value=$row['uuc_value'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				    $html .='<table border="1">
				        <tr>
					        <td class="text-center" style="width:22%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$std_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:15%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:13%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$error.'</td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="width:31%;">
					            <table width="100%" cellspacing="0" cellpadding="0">
					                <tr><td align="center">'.$exp_uncert.'</td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>';
        			 endwhile ;
        		$html .='</td>
        			<td style="width:20%;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">'.$exp_uncert.'</td></tr>
				    </table>
				    </td>
				</tr>
			</table>';
?>
