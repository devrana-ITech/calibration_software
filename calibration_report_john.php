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
<div id="GFG" style="width:800px">
<div class="col-12">
    <table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:150px;text-align:center"><img src="uploads/iso.gif" height="100px"></td>
        <td style="border-right:1px solid #ccc;padding: 30px 0;width:230px;text-align:center"><h4>Calibration Certificate</h4></td>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:120px;text-align:center"><img src="uploads/dysin_logo.gif" height="100px"></td>
        <td ><h3>DYSIN Internation Ltd</h3>Calibration Laboratory<br>2/K, Road-04,Plot-19, Rupnagar I/A<br>Mirpur, Dhaka-1216</td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
        <td style="border-right:1px solid #ccc;border-left:1px solid #ccc;padding: 2px 0;width:600px;text-align:left">Form </td>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left"></td>
        </tr>
    </table>
    <?php
                $d="SELECT * from work_order_chd where customer_id='".$meta['Company_Code']."'";
                $resd=mysqli_query($conn,$d);
                while($d_r=mysqli_fetch_array($resd)){
                    $issue_date=$d_r['issue_date'];
                    $due_date=$d_r['due_date'];
                    $assign_date=$d_r['assign_date'];
                    $reviewed_by=$d_r['reviewed_by']; 
                    $approved_by=$d_r['approved_by'];
                    $signature=$d_r['signature'];
                    $woid=$d_r['id'];
                }
    ?>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Certificate No </td>
            <td style="border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
				    //$q="SELECT * from std_cal_msts where delete_cd='Y' order by id DESC"; echo $q;
				    $qry = $conn->query("SELECT * from std_cal_msts where delete_cd='Y' order by id DESC");
				    while($row1= $qry->fetch_assoc()){
				        //$raw_data_id=$row1['raw_data_id'];
				        //$order_child_no=$row1['order_child_no'];
				        //$parameter_name=$row1['parameter_name'];
				        //$service_id=$row1['raw_data_id'];
				        $certificate=$row1['certificate_no'];
				        $RecommendedDateforNextCalibration=$row1['RecommendedDateforNextCalibration'];
				    }
				    //echo $certificate;
				    echo $woid;
				?>
            </td>
            <td style="border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Date of Issue</td>
            <td style="border-right:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                
                    $orgDate = $issue_date;  
                    $newDate = date("d-m-Y", strtotime($orgDate));  
                    echo $newDate;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Date of Calibration </td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
            <?php
                $orgDate4 = $assign_date;  
                $newDate = date("d-m-Y", strtotime($orgDate));  
                //echo $newDate1;
                echo '&nbsp;';echo $newDate;
            ?>
            </td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Reco Due Date</td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                $orgDate1 = $due_date;  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:400px;text-align:left">Customer Name and  Address </td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Receipt No.</td>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                  echo $woid;  
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px;padding: 2px 0;" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 2px 0;width:400px;text-align:left">
                <?php
                $add="SELECT cus_company_name,address from customer where cus_company_code='".$meta['Company_Code']."'";
                $resa=mysqli_query($conn,$add);
                while($a_r=mysqli_fetch_array($resa)){
                    echo $a_r['cus_company_name'];echo'<br>';echo $a_r['address']; 
                }
                ?>
            </td>
            <td style="border-right:0px solid #ccc;padding: 2px 0;width:400px;text-align:left; vertical-align:top">
                <table cellspacing="0" cellpadding="0" width="100%" style="padding: 2px 0;border:0px solid #ccc;">
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Date of Receipt</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                            <?php
                            $orgDate2 = $assign_date;  
                            $newDate2 = date("d-m-Y", strtotime($orgDate2));  
                            ?>
                            <?php 
                                //echo '&nbsp;';echo $newDate1; 
                                echo '&nbsp;';echo $newDate2;
                            ?>   
                        </td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Condition of Recp.</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Satisfactory</td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Location</td>
                        <td style="border-right:0px solid #ccc;padding: 2px 0;width:200px;text-align:left">&nbsp;Calibration Lab</td>
                    </tr>
                </table>
            </td>
                <?php
                    
                ?>
            </td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:800px;text-align:center">Details of Test Instrument </td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_name'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;border-top:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_serial'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_model'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_itentification_no'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_manufacturer'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_range']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Work Instruction No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['work_instruction_no'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Resolution in 0C</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_resolution']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Environmental Details </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['environment'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">Relative Humidity</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 2px 0;width:200px;text-align:left">
                <?php
                    echo $neta['eq_relative_humidity'];
                ?>
            </td>
        </tr>
    </table>
    </div>
<div style="height:15px"></div>
<!-- End of Head -->

<div class="col-lg-12">
		    <table style="border:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
		        <tr style="border:1px solid #ccc; width:800px">
					<th class="text-center">Traceability Statement</th>
				</tr>
				
				<tr>
					<th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc;">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory DYSIN Internation Ltd.</th>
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
				    $qry = $conn->query("SELECT * from std_cal_msts where delete_cd='Y' order by id DESC");
				    while($row1= $qry->fetch_assoc()){
				        $raw_data_id=$row1['raw_data_id'];
				        $order_child_no=$row1['order_child_no'];
				        $parameter_name=$row1['parameter_name'];
				        $service_id=$row1['raw_data_id'];
				        //$certificate=$row1['certificate_no'];
				    }
				?>
				<tr>
					<td style="border:1px solid #ccc;text-align:center"><?php echo $leta['eq_name']; ?></td>
					<td style="border:1px solid #ccc;text-align:center"><?php echo $leta['eq_itentification_no']; ?></td>
					<td style="border:1px solid #ccc;text-align:center"><?php  echo $certificate; ?></td>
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
			<table style="border:0px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
				<tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:800px" colspan="6">Calibration Result</th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;">Parameter</th>
					<th class="text-center" style="border:1px solid #ccc;">Specific Value</th>
					<th class="text-center" style="border:1px solid #ccc;">Standard Value</th>
					<th class="text-center" style="border:1px solid #ccc;">UUC Value</th>
					<th class="text-center" style="border:1px solid #ccc;">Error</th>
					<th class="text-center" style="border:1px solid #ccc;">Expanded Uncertainty</th>
				</tr>
				<?php
				    //$q="SELECT * FROM raw_data where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'";echo $q;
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
        eeu.specified_value = vrdt.spec_Value AND
     
        eeu.`order_child_no`='".$_GET['id']."'
        order by vrdt.id ");
				    			    
			 
				    
				    
				    
				    
			?>
			<tr>
				<td class="text-center" style="border:1px solid #ccc;width:155px;">
				    <?php 
				        $sn="SELECT s.service_name, e.eq_unit_name from service s, eq_unit e
				        where 
				        s.id=e.service_id AND
				        s.id='".$_GET['service_id']."'";
				        $sn_res=mysqli_query($conn,$sn);
				        while($sn_row=mysqli_fetch_array($sn_res)){
				            $parameter=$sn_row['service_name'];
				            $unit=$sn_row['eq_unit_name'];
				        }
				        echo $parameter; echo'&nbsp;'; echo $unit;
				    ?> 
				</td>
			
				<td colspan="5">
				    <?php
				        while($row= $qry->fetch_assoc()):
			        ?>
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:156px;"><?php echo $row['spec_Value']; ?></td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:172px;"><?php echo $row['std_value']; ?></td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:116px;"><?php echo $row['uuc_value']; ?></td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:64px;"><?php echo $row['error1']; ?></td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;"><?php echo $row['exp_uncert']; ?></td>
					    </tr>
					 </table>
					 <?php endwhile ?>
				</td>
				</tr>
			</table><br>
			<table style="border:1px solid #ccc; width:800px; font-weight:bold;" cellspacing="0" cellpadding="0">
			    <tr><td>Remarks : </td></tr>
			    <tr><td>i) The Expanded uncertinity is calculated at a 95% confidence level with coverage factor k=2 </td></tr>
			    <tr><td>ii) Calibration points are taken as per customer request  </td></tr>
			    <tr><td>iii) The Certificate is issued subject as per customer request</td></tr>
			    <tr><td>iv) Calibration result only applicable for the submitted item</td></tr>
		    </table>
		    <table style="border-left:0px solid #ccc;border-right:0px solid #ccc; width:800px; height:10px;" cellspacing="0" cellpadding="0">
			    <tr><td></td></tr>
		    </table>
		    <table style="border:1px solid #ccc; width:800px; font-weight:normal;" cellspacing="0" cellpadding="0">
		        <!--
			    <tr><td width="40%" style="border:1px solid #ccc;">Authority Signatory </td><td width="60%" style="border:1px solid #ccc;">Md. Ruhul / Md Shahin / Md Saif Hasan</td></tr>
			    <tr><td width="40%" style="border:1px solid #ccc;">Designation </td><td width="60%" style="border:1px solid #ccc;">Technical Manager / Asst. Manager</td></tr>
			    -->
			    <tr>
			        <td width="33%" style="border:1px solid #ccc;">Calibrated by <br>
			        <?php
			            $sql_2="select name,signature from users where 	id='".$meta['entry_by']."' order by id DESC";
        				$result_2=mysqli_query($conn,$sql_2);
        				while($rows=mysqli_fetch_array($result_2)){
        					$n2=$rows['name'];
        					$s2=$rows['signature'];
        				}
        				echo'<hr>';echo $n2;echo'<br>';
			        ?>
			        <img src="<?php echo $baseref;?>uploads/<?php echo isset($s4) ? $s2 : 'noimg.png'; ?>" height="30px">
			        </td>
			        <td width="33%" style="border:1px solid #ccc;">Reviewed by <br> 
			        <?php
			            $sql_3="select u.name,u.signature, c.reviewed_by 
			            from users as u,  work_order_chd as c
			            WHERE 	
			            u.id=c.reviewed_by
			            and c.reviewed_by= '".$reviewed_by."'";
			            //echo $sql_3;
        				$result_3=mysqli_query($conn,$sql_3);
        				while($rows3=mysqli_fetch_array($result_3)){
        					$n3=$rows3['name'];
        					$s3=$rows3['signature'];
        				}
        				echo'<hr>';echo $n3;echo'<br>';
			        ?>
			        <img src="<?php echo $baseref;?>uploads/<?php echo isset($s4) ? $s3 : 'noimg.png'; ?>" height="30px">
			        </td>
			        <td width="33%" style="border:1px solid #ccc;">Approved by <br> 
			        <?php
			            $sql_4="select u.name,u.signature, c.approved_by 
			            from users as u,  work_order_chd as c
			            WHERE 	
			            u.id=c.approved_by
			            and c.approved_by= '".$approved_by."'";
			            //echo $sql_4;
        				$result_4=mysqli_query($conn,$sql_4);
        				while($rows4=mysqli_fetch_array($result_4)){
        					$n4=$rows4['name'];
        					$s4=$rows4['signature'];
        				}
        				echo'<hr>';echo $n4;echo'<br>';
			        ?>
			        <img src="<?php echo $baseref;?>uploads/<?php echo isset($s4) ? $s4 : 'noimg.png'; ?>" height="30px">
			        </td>
			    </tr>
			    <tr><td colspan="3" style="border:1px solid #ccc;">Any complain about calibration will not be acceptable after one month from date of issuing of said certificate  </td></tr>
			    <tr><td colspan="3" style="border:1px solid #ccc;">The certificate shall not be reproduced except in full without the approval of Dysin Internation Ltd. Calibrated laboratory</td></tr>
			    <tr>
			        <td colspan="3" style="border:1px solid #ccc;">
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