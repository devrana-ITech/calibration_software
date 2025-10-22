<?php
//FETCHING DATA
    //for  BALANCE
    $html .='<table border="1" cellspacing="0" cellpadding="0">
		    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
		    <tr>
                <th colspan="2">Repeatability Test</th>
                <th colspan="4">Linearity Test</th>
            </tr>
          <tr>
                <th>Mass</th>
                <th>Standard Deviation</th>
                <th>Applied Mass</th>
                <th>Balance Reading</th>
                <th>Error</th>
                <th>Uncertainty</th>
          </tr>
          <tr>
                <th>in (g)</th>
                <th>in (g)</th>
                <th>Mass in (g)</th>
                <th>in (g)</th>
                <th>in (g)</th>
                <th>in g (±)</th>
          </tr>';
          
          $html .='<table border="1" cellspacing="0" cellpadding="0">
           <tr><tr><th style="width:100%;text-align:center;" colspan="12">Off Center Test: Applied Load on Pan 50.0000 g</th></tr></tr>
            <tr>
                <th colspan="2" >Center (g)</th>
                <th colspan="2" >Front (g)</th>
                <th colspan="2" >Back (g)</th>
                <th colspan="2" >Left (g)</th>
                <th colspan="2" >Right (g)</th>
                <th >Max. diff.</th>
              </tr>
              <tr>
                <th>Display</th>
                <th>Error</th>
                <th>Display</th>
                <th>Error</th>
                <th>Display</th>
                <th>Error</th>
                <th>Display</th>
                <th>Error</th>
                <th>Display</th>
                <th>Error</th>
                <td rowspan="2" >0.00100</td>
              </tr>';
			   
            	$qry = $conn->query("select u9t.id,
                	
                	CASE 
                    WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                    ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                    END AS exp_uncert
                    
                    from raw_data_add nwoc, 
                    uncertainty_24_balance u9t 
                    
                    where
                    nwoc.order_child_no = '".$wid."' group by u9t.id");
		    $html .='<tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $exp_uncert=$row['exp_uncert'];
				            
				    $html .='<table border="1">
				       <tr>
                            <td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td>
                          </tr>
                            <tr>
                            <th colspan="2" >Hysteresis Test</th> <td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td>
                          </tr>
                          <tr>
                           <th>Load on Pan</th>
                            <th>Error</th><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td>
                          </tr>
                            <tr>
                            <th>in (g)</th>
                            <th>in (g)</th><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td>
                          </tr>
                          <tr>
                            <td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td>
                          </tr>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
			
			
			 $html .='<tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $exp_uncert=$row['exp_uncert'];
			$html .='<table border="1">
			 <tr>
                    <td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td><td>'.$exp_uncert.'</td>
                    </tr>
                    <tr>
                    <th colspan="5" >Material of Weight = Stainless Steel</th>
                    <th colspan="6" >Density of Weight = </th>
                    </tr>
            </table>';
			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
