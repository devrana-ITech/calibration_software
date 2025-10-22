<?php
//FETCHING DATA
    //for MICROMETER
        $html .='<table border="1" cellspacing="0" cellpadding="0">
        
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			    
			    <tr>
			    <th class="text-center" style="width:12.50%;text-align:center;"><b>Serial No.</b></th>
			    <th class="text-center" style="width:62.50%;text-align:center;"><b>Parameter</b></th>
				<th class="text-center" style="width:25%;text-align:center;"><b>Observed Value</b></th>
			</tr>';
			
                	$qry = $conn->query("select id, max(avg_uuc) as avg_uuc, max(param_text) as param_text
from 
(
select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.parameter_name = 'Micrometer' and vrdt.order_child_no = '".$wid."'

UNION

select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.parameter_name = 'Micrometer' and vrdt.order_child_no = '".$wid."'

UNION

select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.parameter_name = 'Micrometer' and vrdt.order_child_no = '".$wid."'

UNION

select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.parameter_name = 'Micrometer' and vrdt.order_child_no = '".$wid."' ) as data_tbl
group by id");
                    
			    $html .='<tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $parameter_name=$row['param_text'];
				            $observed_value=$row['avg_uuc'];
				            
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
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
		
?>
