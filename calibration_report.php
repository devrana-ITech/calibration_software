<?php include'config/db.php' ?>
<!--Report Head -->
<?php
 //$u="SELECT * FROM raw_data where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'"; echo $u;
if(isset($_GET['id'])){
   
    $user = $conn->query("SELECT * FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'"); 
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
//$hh="SELECT eq_name,eq_serial FROM equipment where id='".$meta['std_e_id']."'"; echo $hh;
 $testMachine = $conn->query("SELECT * FROM equipment where id='".$meta['std_e_id']."'");
    foreach($testMachine->fetch_array() as $l =>$m){
	$leta[$l] = $m;
    }
$uuc = $conn->query("SELECT * FROM equipment where id='".$meta['uuc_e_id']."'");
    foreach($uuc->fetch_array() as $n =>$o){
	$neta[$n] = $o;
    }

$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<?php
 if ($_GET['action']=='p'){
?>
<form method="post" action="./welcome.php?page=report">
<div class="col-12">
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3">
			<div class="form-group">
				<label for="" class="control-label">Child Id</label>
				<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : '' ?>">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="" class="control-label">Order ID</label>
				<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : '' ?>">
			</div>
		</div>
		<div class="col-md-12">
    		<div class="card-footer border-top border-info">
        		<div class="d-flex w-100 justify-content-center align-items-center">
        			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" value="Search">
        			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page='">Cancel</button>
        		</div>
        	</div>
    	</div>
	</div>
</div>
</form>
<?php
 }else{
?>
<!-- Head -->
<script>
    function printDiv() {
        var divContents = document.getElementById("GFG").innerHTML;
        var a = window.open('', '', 'height=500, width=500');
        a.document.write('<html>');
        a.document.write('<body >');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        a.print();
    }
</script>
<div id="GFG" style="width:815px; background-color:#fff">
<div class="col-12">
    <style>
        @media print {
        * {
            -webkit-print-color-adjust: exact !important; /*Chrome, Safari */
            color-adjust: exact !important;  /*Firefox*/
          }
        }
    </style>
    <table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:150px;text-align:center"><img src="uploads/iso.gif" height="100px"></td>
        <td style="border-right:1px solid #ccc;padding: 30px 0;width:230px;text-align:center"><h4>Calibration Certificate</h4></td>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:120px;text-align:center"><img src="uploads/dysin_logo.gif" height="100px"></td>
        <td ><b>&nbsp;DYSIN Internation Ltd.</b><br>&nbsp;Calibration Laboratory<br>&nbsp;2/K, Road-04,Plot-19, Rupnagar I/A<br>&nbsp;Mirpur, Dhaka-1216</td>
        </tr>
    </table> 
    <br>
    <table style="border-top:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
        <td style="border-right:0px solid #ccc;border-left:1px solid #ccc;padding: 2px 0;width:600px;text-align:left;font-weight:bold;">&nbsp;Form </td>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left"></td>
        </tr>
    </table>
    <?php
                $d="SELECT * from work_order_chd where customer_id='".$meta['Company_Code']."' AND id='".$_GET['id']."'"; //echo $d;
                $resd=mysqli_query($conn,$d);
                while($d_r=mysqli_fetch_array($resd)){
                    $issue_date=$d_r['issue_date'];
                    $due_date=$d_r['due_date'];
                    $assign_date=$d_r['assign_date'];
                    $reviewed_by=$d_r['reviewed_by'];
                    $assign_to=$d_r['assign_to'];
                    $approved_by=$d_r['approved_by'];
                    $signature=$d_r['signature'];
                    $woid=$d_r['id'];
                    $receipt_no=$d_r['receipt_no'];
                    $certificate=$d_r['certificate'];
                    $unit=$d_r['unit'];
                    $order_recv=$d_r['order_recv'];
                    $location=$d_r['location'];
                    $contidion_on_rept=$d_r['contidion_on_rept'];
                }
    ?>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Certificate No </td>
            <td style="border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
				    //$q="SELECT * from std_cal_msts where delete_cd='Y' order by id DESC"; echo $q;
				    $qry = $conn->query("SELECT scm.id, scm.eq_id,eq.eq_name, scm.standard_used_details, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration 
                        FROM std_cal_msts scm, work_order_chd woc, equipment eq
                        where 
                        scm.eq_id = woc.eq_standard AND
                        scm.eq_id = eq.id AND
                        woc.order_mst_id='".$_POST['work_order_id']."' AND 
                        woc.eq_uuc='".$_POST['uuc_e_id']."' AND
                        scm.delete_cd = 'Y' AND
                        woc.service_id='".$_POST['service_id']."' 
                        order by scm.id DESC limit 1");
				    while($row1= $qry->fetch_assoc()){
				        //$raw_data_id=$row1['raw_data_id'];
				        //$order_child_no=$row1['order_child_no'];
				        //$parameter_name=$row1['parameter_name'];
				        //$service_id=$row1['raw_data_id'];
				        $certificate1=$row1['certificate_no'];
				        $RecommendedDateforNextCalibration=$row1['RecommendedDateforNextCalibration'];
				    }
				    echo $certificate;
				    //echo $woid;
				?>
            </td>
            <td style="border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Date of Issue</td>
            <td style="border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                
                    $orgDate = $issue_date;  
                    $newDate = date("j-M-Y", strtotime($orgDate));
                    //$newDate = date("d-m-Y", strtotime($orgDate));  
                    echo $newDate;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Date of Calibration </td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
            <?php
                $orgDate4 = $assign_date;  
                //$newDate = date("d-m-Y", strtotime($orgDate));  
                //echo $newDate1;
                $newDate4 = date("j-M-Y", strtotime($orgDate4)); 
                echo '&nbsp;';echo $newDate4;
            ?>
            </td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Reco Due Date</td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                //echo $due_date;
                $orgDate1 = $due_date;
                $orgDateR = date("j-M-Y", strtotime($orgDate1)); 
                //$newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $orgDateR;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:400px;text-align:left">&nbsp;Customer Name and  Address </td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Receipt No.</td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                  echo $receipt_no  
                ?>
            </td>
        </tr>
    </table>
    <table style="border-top:1px solid #ccc;border-bottom:1px solid #ccc;border-right:1px solid #ccc; width:800px;padding: 2px 0;" cellspacing="0" cellpadding="0">
        <tr>
            <td valign="top" style="border-right:1px solid #ccc;border-left:1px solid #ccc;padding: 2px 0;width:400px;text-align:left">
                <?php
                $add="SELECT cus_company_name,address from customer where cus_company_code='".$meta['Company_Code']."'";
                $resa=mysqli_query($conn,$add);
                while($a_r=mysqli_fetch_array($resa)){
                    echo'&nbsp;';echo'<b>';echo $a_r['cus_company_name'];echo'</b>';echo'<br>';echo'&nbsp;';echo $a_r['address']; 
                }
                ?>
            </td>
            <td style="border-right:0px solid #ccc;padding: 2px 0;width:400px;text-align:left; vertical-align:top">
                <table cellspacing="0" cellpadding="0" width="100%" style="padding: 2px 0;border:0px solid #ccc;">
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Date of Receipt</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                            <?php 
                                $orgDate2 = $order_recv;  
                                $newDate2 = date("j-M-Y", strtotime($orgDate2));  
                                echo'&nbsp;';echo $newDate2;
                            ?>   
                        </td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Condition of Recp.</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;<?php echo $contidion_on_rept; ?></td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Location</td>
                        <td style="border-right:0px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;<?php echo $location; ?></td>
                    </tr>
                </table>
            </td>
                <?php
                    
                ?>
            </td>
        </tr>
    </table>
    <br>
    <table style="border-top:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:800px;text-align:center;font-weight:bold;">Details of Test Instrument </td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_name'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_serial'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_model'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_itentification_no'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_manufacturer'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_range']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Work Instruction No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['work_instruction_no'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Resolution in <?php echo $neta['eq_unit']; ?></td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_resolution']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
    </table>
    <br>
    <?php
    $en = $conn->query("SELECT * FROM work_order_chd where id='".$_GET['id']."'"); //$q="SELECT * FROM work_order_chd where id='".$_GET['id']."'";echo $q;
    foreach($en->fetch_array() as $e =>$f){
	$environ[$e] = $f;
    }
    ?>
    <table style="border-top:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
         <tr>
            <td colspan="7" style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:800px;text-align:center;font-weight:bold;">Environmental Details</td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:200px;text-align:center; font-weight:normal">&nbsp;Relative Humidity </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:200px;text-align:left">&nbsp;
                <?php
                    echo $environ['relative_humidity'];echo'&nbsp;'; echo $environ['relative_humidity_unit'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:200px;text-align:left">&nbsp;Temperature</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:200px;text-align:left">&nbsp;
                <?php
                    echo $environ['temperature'];echo'&nbsp;'; echo $environ['temperature_unit'];
                ?>
            </td>
        </tr>
    </table>
    </div>
<div style="height:20px"></div>
<!-- End of Head -->

<div class="col-lg-12">
		    <table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
		        <tr style="border:1px solid #ccc; width:800px">
					<th class="text-center">Traceability Statement</th>
				</tr>
				
				<tr>
					<td class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc;">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory FARE LABS Private Limited</td>
				</tr>
			</table>
			<br>
			<table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
				<tr>
					<th class="text-center" style="border-right:1px solid #ccc;">Standard Instrument</th>
					<th class="text-center" style="border:1px solid #ccc;">ID/Serial</th>
					<th class="text-center" style="border:1px solid #ccc;">Certificate Number</th>
					<th class="text-center" style="border:1px solid #ccc;">Reco. Due Date</th>
				</tr>
				
				<?php
				    //$q="SELECT * from std_cal_msts where delete_cd='Y' order by id DESC"; echo $q;
				    $qry = $conn->query("SELECT scm.id, scm.eq_id,eq.eq_name, scm.standard_used_details, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration 
                        FROM std_cal_msts scm, work_order_chd woc, equipment eq
                        where 
                        scm.eq_id = woc.eq_standard AND
                        scm.eq_id = eq.id AND
                        woc.order_mst_id='".$_POST['work_order_id']."' AND 
                        woc.eq_uuc='".$_POST['uuc_e_id']."' AND
                        scm.delete_cd = 'Y' AND
                        woc.service_id='".$_POST['service_id']."' 
                        order by scm.id DESC limit 1");
				    while($row1= $qry->fetch_assoc()){
				        $raw_data_id=$row1['raw_data_id'];
				        $order_child_no=$row1['order_child_no'];
				        $parameter_name=$row1['parameter_name'];
				        $service_id=$row1['raw_data_id'];
				        $certificate1=$row1['certificate_no'];
				    }
				?>
				<tr>
					<td style="border:1px solid #ccc;text-align:center"><?php echo $leta['eq_name']; ?></td>
					<td style="border:1px solid #ccc;text-align:center"><?php echo $leta['eq_itentification_no']; ?></td>
					<td style="border:1px solid #ccc;text-align:center"><?php  echo $certificate1; ?></td>
					<td style="border:1px solid #ccc;text-align:center">
				    <?php
                    $orgDate3 = $RecommendedDateforNextCalibration;  
                    $newDate3 = date("d-m-Y", strtotime($orgDate3));  
                    ?>
					<?php 
					echo $newDate3; 
					?>
					</td>
				</tr>
			</table>
			<br>
			<table style="border-top:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
				<tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:800px" colspan="6">Calibration Results of Temparature</th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;width:180px;">Parameter</th>
					<th class="text-center" style="border:1px solid #ccc;width:162px;">Specific Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:116px;">Standard Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:90px;">UUC Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:80px;">Error</th>
					<th class="text-center" style="border:1px solid #ccc;width:172px;">Expanded Uncertainty</th>
				</tr>
				<?php
				    /*
				    $q="SELECT eeu.`order_child_no`,eeu.`std_e_id`, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    format(eeu.error2, length(substring_index(eeu.`resolution`,'.',-1))) as error2, eeu.`resolution`,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.`resolution`,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.`resolution`,'.',-1))) as uuc_value, 
                       
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.`resolution`,'.',-1)))), length(substring_index(eeu.`resolution`,'.',-1))) as error1, 
                    eeu.`exp_uncert`
                    
                    	FROM 
                          `error_exp_uncert` eeu, view_raw_data_t vrdt
                        WHERE 
                        	eeu.`order_child_no`=vrdt.order_child_no AND
                            eeu.std_e_id = vrdt.std_e_id AND
                            eeu.id=vrdt.id AND
                            eeu.specified_value = vrdt.spec_Value AND
                            
                            eeu.`order_child_no`='191' 
                            order by vrdt.id";echo $q;
                    */
				   // $qry = $conn->query("SELECT specified_value, NULL as avg_std,NULL as avg_uuc, null as erro,null as uncertainty FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'");
				    
				    // john 2-5-24
                	$qry = $conn->query("SELECT eeu.`order_child_no`,eeu.`std_e_id`, vrdt.uuc_e_id,vrdt.spec_Value, vrdt.avg_std,
                    format(eeu.error2, length(substring_index(eeu.`resolution`,'.',-1))) as error2, eeu.`resolution`,
                	
                    format((vrdt.avg_std-eeu.error2), length(substring_index(eeu.`resolution`,'.',-1))) as std_value, 
                    format(vrdt.avg_uuc, length(substring_index(vrdt.`resolution`,'.',-1))) as uuc_value, 
                       
                    format((vrdt.avg_uuc-round((vrdt.avg_std-eeu.error2), length(substring_index(eeu.`resolution`,'.',-1)))), length(substring_index(eeu.`resolution`,'.',-1))) as error1, 
                    eeu.`exp_uncert`
                    
                    	FROM 
                          `error_exp_uncert` eeu, view_raw_data_t vrdt
                        WHERE 
                        	eeu.`order_child_no`=vrdt.order_child_no AND
                            eeu.std_e_id = vrdt.std_e_id AND
                            eeu.id=vrdt.id AND
                            eeu.specified_value = vrdt.spec_Value AND
                            
                            eeu.`order_child_no`='".$_GET['id']."' 
                            order by vrdt.id");
			    ?>
			    <tr>
				<td class="text-center" style="border:1px solid #ccc;width:180px;">
				    <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
				    <?php
				    
				        $sn="SELECT s.service_name, e.eq_unit_name from service s, eq_unit e
				        where 
				        s.id=e.service_id AND
				        s.id='".$_GET['service_id']."'";
				        $sn_res=mysqli_query($conn,$sn);
				        while($sn_row=mysqli_fetch_array($sn_res)){
				            $parameter=$sn_row['service_name'];
				            //$unit=$sn_row['eq_unit_name'];
				        }
				    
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
					            <?php echo $row['error1']; ?>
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
					 <?php endwhile ?>
				</td>
				</tr>
			</table><br>
			<table style="border:0px solid #ccc; width:800px; font-weight:normal;" cellspacing="0" cellpadding="0">
			    <tr><td>&nbsp;<b>Remarks :</b> </td></tr>
			    <tr><td>&nbsp;&nbsp;&nbsp;i) The Expanded uncertinity is calculated at a 95% confidence level with coverage factor k=2 </td></tr 
			    <tr><td>&nbsp;&nbsp;&nbsp;ii) Calibration points are taken as per customer request  </td></tr>
			    <tr><td>&nbsp;&nbsp;&nbsp;iii) The Certificate is issued subject as per customer request</td></tr>
			    <tr><td>&nbsp;&nbsp;&nbsp;iv) Calibration result only applicable for the submitted item</td></tr>
		    </table>
		    <table style="border-left:0px solid #ccc;border-right:0px solid #ccc; width:800px; height:10px;" cellspacing="0" cellpadding="0">
			    <tr><td></td></tr>
		    </table>
		    <table style="border:0px solid #ccc; width:800px; font-weight:normal;" cellspacing="0" cellpadding="0"> 
		        
			    <tr>
			        <td width="33%" style="border:0px solid #ccc;"> &nbsp;Calibrated by <br>
			        
			        <?php
			            $sql_2="select name,signature from users where 	id='".$assign_to."' order by id DESC"; //echo $sql_2;
        				$result_2=mysqli_query($conn,$sql_2);
        				while($rows=mysqli_fetch_array($result_2)){
        					$n2=$rows['name'];
        					$s2=$rows['signature'];
        				}
        			?>
        			 &nbsp;<img src="<?php echo $baseref;?>uploads/<?php echo isset($s2) ? $s2 : 'noimg.png'; ?>" height="60px" width="100px"><br>
        			<?php
        				echo $n2;//echo'<br>';
			        ?>
			        
			        </td>
			        <td valign="top" width="33%" style="border:0px solid #ccc;">Reviewed by <br> 
			        
			        <?php
			            $sql_3="select u.name,u.signature, c.reviewed_by 
			            from users as u,  work_order_chd as c
			            WHERE 	
			            u.id=c.reviewed_by
			            and c.reviewed_by= '".$reviewed_by."' LIMIT 1";
			            //echo $sql_3;
        				$result_3=mysqli_query($conn,$sql_3);
        				while($rows3=mysqli_fetch_array($result_3)){
        					$n3=$rows3['name'];
        					$s3=$rows3['signature'];
        				}
        			?>
        			&nbsp;<img src="<?php echo $baseref;?>uploads/<?php echo isset($s3) ? $s3 : 'noimg.png'; ?>" height="60px" width="100px"><br>
        			<?php
        				echo $n3;//echo'<br>';
			        ?>
			        
			        </td>
			        <td valign="top" width="33%" style="border:0px solid #ccc;">Approved by <br> 
			        
			        <?php
			            $sql_4="select u.name,u.signature, c.approved_by 
			            from users as u,  work_order_chd as c
			            WHERE 	
			            u.id=c.approved_by
			            and c.approved_by= '".$approved_by."' LIMIT 1";
			            //echo $sql_4;
        				$result_4=mysqli_query($conn,$sql_4);
        				while($rows4=mysqli_fetch_array($result_4)){
        					$n4=$rows4['name'];
        					$s4=$rows4['signature'];
        				}
        			?>
        			&nbsp;<img src="<?php echo $baseref;?>uploads/<?php echo isset($s4) ? $s4: 'noimg.png'; ?>" height="60px" width="100px"><br>
        			<?php
        			echo $n4;//echo'<br>';
			        ?>
			        
			        </td>
			    </tr>
			    <tr><td height="15px"></td></tr>
			    <tr><td colspan="3" style="border:0px solid #ccc;">&nbsp;Any complain about calibration will not be acceptable after one month from date of issuing of said certificate  </td></tr>
			    <tr><td colspan="3" style="border:0px solid #ccc;">&nbsp;The certificate shall not be reproduced except in full without the approval of Dysin Internation Ltd. Calibrated laboratory</td></tr>
			    <tr><td height="15px"></td></tr>
			    <tr>
			        <td colspan="3" style="border:1px solid #ccc;">&nbsp;
			            <?php
			            $sql_3="select * from company_msts where	Company_Code='100'";
        				$result_3=mysqli_query($conn,$sql_3);
        				while($row_3=mysqli_fetch_array($result_3)){
        					$phone=$row_3['Company_Phone'];
        					$email=$row_3['Company_Email'];
        					$fax=$row_3['Company_Fax'];
        					$url=$row_3['url'];
        				}
        			echo 'Phone :';	echo $phone;echo',';echo'&nbsp;';echo 'Email :';echo $email;echo',';echo'&nbsp;'; echo 'FAX :'; echo $fax;echo',';echo'&nbsp;';  echo 'URL :'; echo $url;
			        ?>
			        </td>
			    </tr>
			    <tr>
			        <td width="33%">&nbsp;</td>
			        <td width="34%" class="text-center" style="border:0px solid #ccc;text-align;center"><b>----End of Calibration Certificate----</b></td>
			        <td width="33%">&nbsp;</td>
			    </tr>
		    </table>
</div>
<?php
 }
?>
</div>
<div style="height:15px"></div>
<div class="col-lg-12">
	<div class="row">
	    <div class="col-md-12"><input type="button" value="Print Now!!!" onclick="printDiv()" class="btn btn-flat  bg-gradient-primary mx-2"> </div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_raw_data').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Raw Data Details","view_raw_data.php?id="+$(this).attr('data-id'))
	})
	$('.delete_raw_data').click(function(){
	_conf("Are you sure to delete this Raw Data?","delete_raw_data",[$(this).attr('data-id')])
	})
	})
	function delete_raw_data($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_raw_data',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},500)

				}
			}
		})
	}
</script>