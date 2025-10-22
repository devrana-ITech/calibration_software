                               <table style="border-top:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
			    <tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:800px" colspan="6">Calibration Results of <?php echo $parameter; ?></th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;width:180px;">Parameter</th>
					<th class="text-center" style="border:1px solid #ccc;width:162px;">Specific Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:116px;">Standard Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:90px;">UUC Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:80px;">Error</th>
					<th class="text-center" style="border:1px solid #ccc;width:172px;">Expanded Uncertainty</th>
				</tr>
				<?php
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
                        eeu.`order_child_no`='".$_GET['id']."' AND
                        vrdt.service_id='$sid'
                        order by vrdt.id"); 
			    ?> 
			    <tr>
				<td class="text-center" style="border:1px solid #ccc;width:180px;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr><td align="center">
    				    <?php
    				        echo $parameter; echo'&nbsp;'; echo $unit;
    				    ?> 
				        </td></tr>
				    </table>
				</td>
			
				<td colspan="5">
				    <?php
				        while($row= $qry->fetch_assoc()):
				    ?> 
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:162px;">
				                <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
				                <?php echo $row['spec_Value']; ?>
				                </td></tr>
				                </table>
				            </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:116px;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['std_value']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:90px;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['uuc_value']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:80px;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['error']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:172px;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['exp_uncert']; ?>
					            </td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>
				    <?php
        			 endwhile 
        			?>
				</td>
				</tr>
			</table>
                   