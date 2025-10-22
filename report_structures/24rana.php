<?php
//FETCHING DATA
    //for  BALANCE
    
    // Repeatability 
    
    $html .='<table border="1" cellspacing="0" cellpadding="0">
		    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
		    <tr><th style="width:100%; text-align:center;">Repeatability Test</th> </tr>
		    	<tr>
				    <th class="text-center" style="width:10%;text-align:center;">Sr. No</th>
				    <th class="text-center" style="width:45%;text-align:center;">Mass in (g)</th>
				    <th class="text-center" style="width:45%;text-align:center;">Standard Deviation in (g)</th>
				</tr>';
          
                $qry1 = $conn->query("SELECT max(std_pann) AS std_pann, max(std) AS std
                from
                (SELECT FORMAT(rda.d28, 2) AS std_pann, FORMAT(STDDEV_SAMP(rda.d3), 2) AS std
                FROM raw_data_add rda
                JOIN uncertainty_24_balance u9t ON u9t.id = rda.id
                WHERE rda.title_of_reading = 'Repeatability'
                  AND rda.order_child_no = '".$wid."'
                
                UNION ALL
                
                SELECT FORMAT(rda.d29, 2) AS std_pann, FORMAT(STDDEV_SAMP(rda.d6), 2) AS std
                FROM raw_data_add rda
                JOIN uncertainty_24_balance u9t ON u9t.id = rda.id
                WHERE rda.title_of_reading = 'Repeatability'
                  AND rda.order_child_no = '".$wid."'
                
                UNION ALL
                
                SELECT FORMAT(rda.d30, 2) AS std_pann, FORMAT(STDDEV_SAMP(rda.d9), 2) AS std
                FROM raw_data_add rda
                JOIN uncertainty_24_balance u9t ON u9t.id = rda.id
                WHERE rda.title_of_reading = 'Repeatability'
                  AND rda.order_child_no = '".$wid."') as tbl_data
                  
                  GROUP by std_pann;");
                		    $html .='<tr>
                				<td colspan="5" width="100%">';
                				        $i = 1;
                				        while($row= $qry1->fetch_assoc()):
                				            $std_pann=$row['std_pann'];
                				            $std=$row['std'];
                				           
				    $html .='<table border="1">
				        <tr>
				        <td class="text-center" style="width:10%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:45%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$std_pann.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:45%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$std.'</td></tr></table>
					    </td>
                      </tr>
					 </table>';
        			  endwhile ;
				$html .='</td>
				</tr>
			</table>';
			
			
		// Hysteresis 	
			
    $html .='<table border="1" cellspacing="0" cellpadding="0">
		    <tr><th style="width:100%; text-align:center;">Hysteresis Test</th> </tr>
		    	<tr>
				    <th class="text-center" style="width:10%;text-align:center;">Sr. No</th>
				    <th class="text-center" style="width:45%;text-align:center;">Load on Pan in (g)</th>
				    <th class="text-center" style="width:45%;text-align:center;">Error in (g)</th>
				</tr>';
          
            	$qry2 = $conn->query("select u9t.id, rda.d1, rda.d20, rda.d21,
                	format(rda.d1, 2) as std_pan,
                    format(rda.d20, 4) as zero_hys,
                    format(rda.d21, 4) as mass_hys
                    
                    from raw_data_add rda, 
                    uncertainty_24_balance u9t 
                    where rda.title_of_reading = 'Hysteresis' AND
                    u9t.id=rda.id AND
                    rda.order_child_no = '".$wid."' group by u9t.id");
                $html .='<tr>
                	<td colspan="5" width="100%">';
                		$html .= '<tr>
                                    <td colspan="5" width="100%">';
                                    
                                    $data = [];
                                    while ($row = $qry2->fetch_assoc()) {
                                        $data[] = $row;
                                    }

                                    foreach ($data as $row) {
                                        $zero_hys = $row['zero_hys'];
                                        $html .= '<table border="1">
                                            <tr>
                                                <td class="text-center" style="width:10%;">
                                                    <table width="100%" cellspacing="0" cellpadding="0">
                                                        <tr><td align="center">1</td></tr>
                                                    </table>
                                                </td>
                                                <td class="text-center" style="width:45%;">
                                                    <table width="100%" cellspacing="0" cellpadding="0">
                                                        <tr><td align="center">0.00</td></tr>
                                                    </table>
                                                </td>
                                                <td class="text-center" style="width:45%;">
                                                    <table width="100%" cellspacing="0" cellpadding="0">
                                                        <tr><td align="center">'.$zero_hys.'</td></tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>';
                                    }

                                foreach ($data as $row) {
                                    $std_pan  = $row['std_pan'];
                                    $mass_hys = $row['mass_hys'];
                                    $html .= '<table border="1">
                                        <tr>
                                            <td class="text-center" style="width:10%;">
                                                <table width="100%" cellspacing="0" cellpadding="0">
                                                    <tr><td align="center">2</td></tr>
                                                </table>
                                            </td>
                                            <td class="text-center" style="width:45%;">
                                                <table width="100%" cellspacing="0" cellpadding="0">
                                                    <tr><td align="center">'.$std_pan.'</td></tr>
                                                </table>
                                            </td>
                                            <td class="text-center" style="width:45%;">
                                                <table width="100%" cellspacing="0" cellpadding="0">
                                                    <tr><td align="center">'.$mass_hys.'</td></tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>';
                                }
                                
                                $html .= '</td></tr>';

            				$html .='</td>
            				</tr>
            			</table>';
			
// Linearity
			
			
    $html .='<table border="1" cellspacing="0" cellpadding="0">
		    <tr><th style="width:100%; text-align:center;">Linearity Test Test</th> </tr>
		    	<tr>
				    <th class="text-center" style="width:10%;text-align:center;">Sr.No</th>
				    <th class="text-center" style="width:22.5%;text-align:center;">Applied Mass <br> in (g)</th>
				    <th class="text-center" style="width:22.5%;text-align:center;">Balance Reading <br> in (g)</th>
				    <th class="text-center" style="width:22.5%;text-align:center;">Error <br> in (g)</th>
				    <th class="text-center" style="width:22.5%;text-align:center;">Uncertainty <br> in (g)</th>
				</tr>';
          
            	$qry3 = $conn->query("select u9t.id, rda.d2, rda.d9, rda.d10,
                	format(rda.d2, 3) as applied_mass,
                    format(rda.d9, 5) as balance_reading,
                    format(rda.d10, 5) as error,
                	CASE 
                    WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                    ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                    END AS exp_uncert
                    
                    from raw_data_add rda, 
                    uncertainty_24_balance u9t 
                    where rda.title_of_reading = 'Linearity' AND
                    u9t.id=rda.id AND
                    rda.order_child_no = '".$wid."' group by u9t.id");
		    $html .='<tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry3->fetch_assoc()):
				            $applied_mass=$row['applied_mass'];
				            $balance_reading=$row['balance_reading'];
				            $error=$row['error'];
				            $exp_uncert=$row['exp_uncert'];
				           
				    $html .='<table border="1">
				        <tr>
				        <td class="text-center" style="width:10%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:22.5%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$applied_mass.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:22.5%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$balance_reading.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:22.5%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:22.5%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert.'</td></tr></table>
					    </td>
                      </tr>
					 </table>';
        			  endwhile ;
				$html .='</td>
				</tr>
			</table>';
			
			
			
// Off Center	
			
    $html .='<table border="1" cellspacing="0" cellpadding="0">
        		   <tr><th style="width:100%; text-align:center;">Off Center Test: Applied Load on Pan 50.0000 g</th> </tr>
        		  <tr>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Center (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Front (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Back (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Left (g)</th>
				    <th colspan="2" class="text-center" style="width:16.67%;text-align:center;">Right (g)</th>
				    <th rowspan="2" class="text-center" style="width:16.67%;text-align:center;">Max. diff. </th>
				</tr>
				 <tr>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Display</th>
                    <th class="text-center" style="width:8.33%;text-align:center;">Error</th>
                 </tr> ';
          
            	$qry4 = $conn->query("select u9t.id, rda.d2, rda.d3, rda.d4, rda.d5, rda.d6, rda.d7, rda.d8, rda.d9, rda.d10, rda.d11, rda.d12,
                	format(rda.d2, 2) as center,
                    format(rda.d3, 2) as front,
                    format(rda.d4, 2) as back,
                    format(rda.d5, 2) as leftt,
                    format(rda.d6, 2) as rightt,
                    format(rda.d7, 2) as cal_center,
                    format(rda.d8, 2) as cal_front,
                    format(rda.d9, 2) as cal_back,
                    format(rda.d10, 2) as cal_leftt,
                    format(rda.d11, 2) as cal_rightt,
                    format(rda.d12, 2) as max
                    
                    from raw_data_add rda, 
                    uncertainty_24_balance u9t 
                    where rda.title_of_reading = 'Off Center' AND
                    u9t.id=rda.id AND
                    rda.order_child_no = '".$wid."' group by u9t.id");
		    $html .='<tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry4->fetch_assoc()):
				            $center=$row['center'];
				            $front=$row['front'];
				            $back=$row['back'];
				            $leftt=$row['leftt'];
				            $rightt=$row['rightt'];
				            $cal_center=$row['cal_center'];
				            $cal_front=$row['cal_front'];
				            $cal_back=$row['cal_back'];
				            $cal_leftt=$row['cal_leftt'];
				            $cal_rightt=$row['cal_rightt'];
				            $max=$row['max'];
				           
				    $html .='<table border="1">
				        <tr>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$center.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_center.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$front.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_front.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$back.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_back.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$leftt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_leftt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$rightt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:8.33%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$cal_rightt.'</td></tr></table>
					    </td>
				        <td class="text-center" style="width:16.67%;">
					       <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$max.'</td></tr></table>
					    </td>
                      </tr>
					 </table>';
        			  endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
