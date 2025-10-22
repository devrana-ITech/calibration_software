<?php
//FETCHING DATA
    //for  Vernier Caliper 
    
        $html .='<table border="1" cellspacing="0" cellpadding="0">
        
			    <tr><th style="width:100%;text-align:center;" colspan="6">Calibration Results of '.$parameter.'</th></tr>
			<thead>
            <tr>
			    <th class="text-center" style="width:7%;text-align:center;"><b>Serial No.</b></th>
			    <th class="text-center" style="width:76.34%;text-align:center;"><b>Parameter</b></th>
				<th class="text-center" style="width:16.66%;text-align:center;"><b>Observed Value</b></th>
			</tr>
			</thead>';
			
                	$qry = $conn->query("select id, max(avg_uuc) as avg_uuc, max(param_text) as param_text
from 
(
select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.param_text = 'Zero Error in mm' and vrdt.order_child_no = '".$wid."'

UNION

select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.param_text = 'Error -External Jaw in mm' and vrdt.order_child_no = '".$wid."'

UNION

select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.param_text = 'Error - Internal Jaw in mm' and vrdt.order_child_no = '".$wid."'

UNION

select vrdt.id, vrdt.param_text, vrdt.order_child_no, vrdt.avg_uuc from view_raw_data_t_new vrdt where vrdt.param_text = 'Error in Depth  in mm' and vrdt.order_child_no = '".$wid."' ) as data_tbl
group by id");
                    
			    $html .='<tbody>
			    <tr>
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry->fetch_assoc()):
				            $parameter_name=$row['param_text'];
				            $observed_value=$row['avg_uuc'];
				            
				    $html .='<table border="1">
				        <tr>
				            <td class="text-center" style="width:7%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:76.34%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$parameter_name.'</td></tr></table>
					        </td>
					        <td class="text-center" style="width:16.66%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$observed_value.' mm</td></tr></table>
					        </td>
					    </tr>
					    </tbody>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';

    
    
    
    
    
    $html .='<table border="1" cellspacing="0" cellpadding="0">
		   <thead>
			<tr>
			    <th rowspan="2" class="text-center" style="width:7%;text-align:center;"><strong>Serial No.</strong></th>
			    <th rowspan="2" class="text-center" style="width:7%;text-align:center;"><strong>Unit</strong></th>
                <th rowspan="2" class="text-center" style="width:11%;text-align:center;"><strong>Standard Reading</strong></th>
				<th colspan="3" class="text-center" style="width:25%;text-align:center;"><strong>UUC Reading</strong></th>
				<th colspan="3" class="text-center" style="width:25%;text-align:center;"><strong>Error</strong></th>
				<th colspan="3" class="text-center" style="width:25%;text-align:center;"><strong>Expanded Uncertainty (±)</strong></th>
			</tr>
             <tr>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Ext. jaw</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Int. Jaw</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Depth</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Ext. jaw</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Int. jaw</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Depth</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Ext. jaw</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Int. jaw</strong></th>
                  <th class="text-center" style="width:8.33%; text-align:center;"><strong>Depth</strong></th>
            </tr>
            </thead>';
			   
            	$qry2 = $conn->query("select id, view_id,spec_Value,base_standard_value, max(uuc_value_ext) as uuc_value_ext, max(uuc_value_int) as uuc_value_int, max(uuc_value_depth) as uuc_value_depth,
 max(error_new_ext) as error_new_ext, max(error_new_int) as error_new_int, max(error_new_depth) as error_new_depth ,
  max(exp_uncert_ext) as exp_uncert_ext, max(exp_uncert_int) as exp_uncert_int, max(exp_uncert_depth) as exp_uncert_depth
from 
(

select u9t.id,nwoc.spec_Value, u9t.param_text,  nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	

format((nwoc.`unformatted_avg_uuc` - nwoc.spec_Value), length(substring_index(nwoc.`std_resolution`,'.',-1))) as error_new_ext, 
null as error_new_int,
null as error_new_depth,
                	
               	
replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value_ext,  
null as uuc_value_int, 
null as uuc_value_depth,

        CASE 
          WHEN ABS(SQRT(sum(u2))*2) >= 0.0004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 4), 4) 
          ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
         END AS exp_uncert_ext, 
         null as exp_uncert_int,
		 null as exp_uncert_depth,
nwoc.unit
                        
        from nearest_by_high_uncert_woc nwoc, 
        uncertainty_22_vernier_caliper u9t 
        where
        u9t.id=nwoc.view_id AND
        nwoc.order_child_no = '".$wid."' AND 
        u9t.param_text = TRIM('External Jaw') group by u9t.id
UNION

select u9t.id,nwoc.spec_Value, u9t.param_text,  nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, 
                	replace(format((nwoc.`unformatted_avg_std`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	
null as error_new_ext,
format((nwoc.`unformatted_avg_uuc` - nwoc.spec_Value), length(substring_index(nwoc.`std_resolution`,'.',-1))) as error_new_int,
null as error_new_depth,
                	
null as uuc_value_ext,                	
replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value_int,  
null as uuc_value_depth,
null as exp_uncert_ext,
        CASE 
          WHEN ABS(SQRT(sum(u2))*2) >= 0.0004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 4), 4) 
          ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
         END AS exp_uncert_int, 
null as exp_uncert_depth,
nwoc.unit
                        
        from nearest_by_high_uncert_woc nwoc, 
        uncertainty_22_vernier_caliper u9t 
        where
        u9t.id=nwoc.view_id AND
        nwoc.order_child_no = '".$wid."' AND 
        u9t.param_text = TRIM('Internal Jaw') group by u9t.id
UNION

select u9t.id,nwoc.spec_Value, u9t.param_text,  nwoc.view_id,nwoc.`order_child_no`, nwoc.`std_e_id`, nwoc.`uuc_e_id`,nwoc.`unformatted_avg_std`, 
                	nwoc.`std_t1`, nwoc.`t3_max_error`, 
                	replace(format((nwoc.`spec_Value`- nwoc.`t3_max_error`), length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as std_value, 
                	
                	replace(format((nwoc.`unformatted_avg_std`),length(substring_index(nwoc.`std_resolution`,'.',-1))),',','') as base_standard_value,
                	
null as error_new_ext,  null as error_new_int,
format((nwoc.`unformatted_avg_uuc` - nwoc.spec_Value), length(substring_index(nwoc.`std_resolution`,'.',-1))) as error_new_depth,

                	
null as uuc_value_ext,   null as uuc_value_int,               	
replace(format(nwoc.`unformatted_avg_uuc`, length(substring_index(nwoc.`uuc_resolition`,'.',-1))),',','') as uuc_value_depth,  

null as exp_uncert_ext,null as exp_uncert_int,
        CASE 
          WHEN ABS(SQRT(sum(u2))*2) >= 0.0004 THEN FORMAT(ROUND(SQRT(sum(u2))*2, 4), 4) 
          ELSE FORMAT(ROUND(SQRT(sum(u2))*2, -FLOOR(LOG10(ABS(SQRT(sum(u2))*2)))), -(1+FLOOR(LOG10(ABS(SQRT(sum(u2))*2))))) 
         END AS exp_uncert_depth, 

nwoc.unit
                        
        from nearest_by_high_uncert_woc nwoc, 
        uncertainty_22_vernier_caliper u9t 
        where
        u9t.id=nwoc.view_id AND
        nwoc.order_child_no = '".$wid."' AND 
        u9t.param_text = TRIM('Depth') group by u9t.id
) as tbl_data 
  group by spec_Value order by view_id ASC");
			    $html .='<tbody>
			    <tr>
				
				<td colspan="5" width="100%">';
				        $i = 1;
				        while($row= $qry2->fetch_assoc()):
				            $unit=$row['unit'];
				            $uuc_value_ext=$row['uuc_value_ext'];
				            $uuc_value_int=$row['uuc_value_int'];
				            $uuc_value_depth=$row['uuc_value_depth'];
				            $error_new_ext=$row['error_new_ext'];
				            $error_new_int=$row['error_new_int'];
				            $error_new_depth=$row['error_new_depth'];
				            $exp_uncert_ext=$row['exp_uncert_ext'];
				            $exp_uncert_int=$row['exp_uncert_int'];
				            $exp_uncert_depth=$row['exp_uncert_depth'];
				            $spec_Value=$row['spec_Value'];
				            
				    $html .='<table border="1">
				        <tr>
				  <td class="text-center" style="width:7%;">
					  <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$i++.'</td></tr></table>
					        </td>
					  <td class="text-center" style="width:7%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">mm</td></tr></table>
					   </td>
					  <td class="text-center" style="width:11%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$spec_Value.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value_ext.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value_int.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$uuc_value_depth.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error_new_ext.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error_new_int.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$error_new_depth.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert_ext.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert_int.'</td></tr></table>
					  </td>
					  <td class="text-center" style="width:8.33%;">
					            <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">'.$exp_uncert_depth.'</td></tr></table>
					  </td>
					</tr>
					</tbody>
					 </table>';
        			 endwhile ;
				$html .='</td>
				</tr>
			</table>';
?>
