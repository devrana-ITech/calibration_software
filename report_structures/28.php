<?php
//FETCHING DATA
    //for Micropipette

        $html .='<table border="1" cellspacing="0" cellpadding="0">
			    <tr><th style="width:100%;text-align:center;" colspan="5">Calibration Results of '.$parameter.'</th></tr>
			    <thead>
				<tr>
				    <th class="text-center" style="width:20%;text-align:center;">S/L</th>
					<th class="text-center" style="width:20%;text-align:center;">Nominal Value in µl</th>
					<th class="text-center" style="width:20%;text-align:center;">Measured value in µl</th>
					<th class="text-center" style="width:20%;text-align:center;">Error in µl</th>
					<th class="text-center" style="width:20%;text-align:center;">Uncertainty in µl (±)</th>
				</tr>
				</thead>';
                	$qry = $conn->query("select rda.id, rda.d1, mvue.mesasured_val, mvue.error_val,
                	FORMAT(rda.d1, 2) as d1,
                	FORMAT(mvue.mesasured_val, 2) as mesasured_val,
                	FORMAT(mvue.error_val, 2) as error_val,
                		CASE 
                        WHEN ABS(SQRT(sum(u2))*2) >= 0.004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 2), 2) 
                        ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), - (1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
                        END AS exp_uncert
                	
                	
                    from raw_data_add rda, micropipette_vol_uuc_error mvue,
                    uncertainty_28_micropippete u9t 
                    where
                    u9t.id=rda.id AND
                    mvue.d1 = rda.d1 AND
                    rda.order_child_no = '".$wid."' group by rda.d1 order by rda.id");
			    $html .='<tbody>
			    <tr>
				
				
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $spec_val=$row['d1'];
				            $mesasured_val=$row['mesasured_val'];
				            $error=$row['error_val'];
				            $exp_uncert=$row['exp_uncert'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" padding-right: 40px; style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$spec_val.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$mesasured_val.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:20%;">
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
