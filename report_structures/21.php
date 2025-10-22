<?php
//FETCHING DATA
    //for MICROMETER
        $html .='<table border="1" cellspacing="0" cellpadding="0">
        
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			    <thead>
			    <tr>
			    <th class="text-center" style="width:12.50%;text-align:center;"><b>Serial No.</b></th>
			    <th class="text-center" style="width:62.50%;text-align:center;"><b>Parameter</b></th>
				<th class="text-center" style="width:25%;text-align:center;"><b>Observed Value</b></th>
			</tr>
			</thead>';
			
                	$qry = $conn->query("select vrdt.id, vrdt.order_child_no, vrdt.title_of_reading, vrdt.d2, ((d1 + d2 + d3 + d4 + d5 + d6 + d7 + d8 + d9 + d10) / 10) AS avg_value
 from raw_data_add vrdt where vrdt.order_child_no = '".$wid."' group by id;");
                    
			    $html .='<tbody>
			    <tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $parameter_name=$row['title_of_reading'];
				            $observed_value=$row['d2'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" style="width:12.50%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:62.50%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$parameter_name.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:25%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$observed_value.'</td></tr></table>
					        </td>
					    </tr>
					    </tbody>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
		
?>
