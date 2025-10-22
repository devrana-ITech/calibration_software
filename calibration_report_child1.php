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
    <table style="border:1px solid #ccc; width:800px">
        <tr>
        <td style="border-right:1px solid #ccc;padding: 10px 0;width:150px;text-align:center"><img src="uploads/iso.gif" height="100px"></td>
        <td style="border-right:1px solid #ccc;padding: 30px 0;width:230px;text-align:center"><h4>Calibration Certificate</h4></td>
        <td style="border-right:1px solid #ccc;padding: 10px 0;width:120px;text-align:center"><img src="uploads/dysin_logo.gif" height="100px"></td>
        <td ><h3>DYSIN Internation Ltd</h3>Calibration Laboratory<br>2/K, Road-04,Plot-19, Rupnagar I/A<br>Mirpur, Dhaka-1216</td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
        <td style="border-right:1px solid #ccc;padding: 10px 10;width:600px;text-align:left">Form </td>
        <td style="border-right:0px solid #ccc;padding: 10px 0;width:200px;text-align:left"></td>
        </tr>
    </table>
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
	    //echo $woid;
	?>
    <?php
        $d="SELECT * from work_order_chd where customer_id='".$meta['Company_Code']."'";
        $resd=mysqli_query($conn,$d);
        while($d_r=mysqli_fetch_array($resd)){
            $issue_date=$d_r['issue_date'];
            $due_date=$d_r['due_date'];
            $reviewed_by=$d_r['reviewed_by']; 
            $approved_by=$d_r['approved_by'];
            $signature=$d_r['signature'];
            $woid=$d_r['id'];
        }
    ?>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Certificate No </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left"><?php echo $woid ?></td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Date of Issue</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                $d="SELECT * from work_order_chd where customer_id='".$meta['Company_Code']."'";
                $resd=mysqli_query($conn,$d);
                while($d_r=mysqli_fetch_array($resd)){
                    $issue_date=$d_r['issue_date'];
                    $due_date=$d_r['due_date'];
                }
                
                    $orgDate = $issue_date;  
                    $newDate = date("d-m-Y", strtotime($orgDate));  
                    echo $newDate;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Date of Calibration </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
             <?php
                $orgDate4 = $assign_date;  
                $newDate = date("d-m-Y", strtotime($orgDate));  
                //echo $newDate1;
                echo '&nbsp;';echo $newDate;
            ?>
            </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Reco Due Date</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                $orgDate1 = $due_date;  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:400px;text-align:left">Customer Name and  Address </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Receipt No.</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php echo $woid ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px;padding: 10px 10;">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:400px;text-align:left">
                <?php
                $add="SELECT cus_company_name,address from customer where cus_company_code='".$meta['Company_Code']."'";
                $resa=mysqli_query($conn,$add);
                while($a_r=mysqli_fetch_array($resa)){
                    echo $a_r['cus_company_name'];echo'<br>';echo $a_r['address']; 
                }
                ?>
            </td>
            <td style="border-right:0px solid #ccc;padding: 10px 10;width:400px;text-align:left; vertical-align:top">
                <table cellspacing="0" cellpadding="0" width="100%" style="padding: 10px 10;border:0px solid #ccc;">
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Date of Receipt</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                            <?php 
                                echo '&nbsp;';echo $newDate1;
                            ?>   
                        </td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Condition of Recp.</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Satisfactory</td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Location</td>
                        <td style="border-right:0px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Calibration Lab</td>
                    </tr>
                </table>
            </td>
                <?php
                    
                ?>
            </td>
        </tr>
    </table>
    <table style="border:0px solid #ccc; width:800px">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:800px;text-align:center">Details of Test Instrument </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_name'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_serial'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_model'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_itentification_no'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_manufacturer'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_range']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Work Instruction No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['work_instruction_no'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Resolution in 0C</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['eq_resolution']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Environmental Details </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $neta['environment'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Relative Humidity</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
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
		    <table style="border:1px solid #ccc; width:800px">
		        <tr style="border:1px solid #ccc; width:800px">
					<th class="text-center">Traceability Statement</th>
				</tr>
				<tr>
					<th class="text-center">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory DYSIN Internation Ltd.</th>
				</tr>
			</table>
			<table style="border:1px solid #ccc; width:800px">
				<tr>
					<th class="text-center" style="border:1px solid #ccc;">Standard Instrument</th>
					<th class="text-center" style="border:1px solid #ccc;">ID/Serial</th>
					<th class="text-center" style="border:1px solid #ccc;">Certificate Number</th>
					<th class="text-center" style="border:1px solid #ccc;">Record Due Date</th>
				</tr>
				<?php
				    $qry = $conn->query("SELECT * from raw_data_t where delete_cd='Y' order by id DESC");
				    while($row1= $qry->fetch_assoc()){
				        $raw_data_id=$row1['raw_data_id'];
				        $order_child_no=$row1['order_child_no'];
				        $parameter_name=$row1['parameter_name'];
				        $service_id=$row1['raw_data_id'];
				    }
				?>
				<tr>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $leta['eq_name']; ?></td>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $leta['eq_itentification_no']; ?></td>
					<td class="text-center" style="border:1px solid #ccc;"><?php  echo $certificate; ?></td>
					<td class="text-center" style="border:1px solid #ccc;">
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
			<table style="border:1px solid #ccc; width:800px">
				<tr><th class="text-center" style="border:1px solid #ccc; width:800px" colspan="5">Calibration Result</th></tr>
				<tr>
					<th class="text-center" style="border:1px solid #ccc;">Specific Value</th>
					<th class="text-center" style="border:1px solid #ccc;">Standard Value</th>
					<th class="text-center" style="border:1px solid #ccc;">UUC Value</th>
					<th class="text-center" style="border:1px solid #ccc;">Error</th>
					<th class="text-center" style="border:1px solid #ccc;">Expanded Uncertainty</th>
				</tr>
				<?php
				    //$q="SELECT specified_value, NULL as avg_std,NULL as avg_uuc, null as erro,null as uncertainty FROM raw_data where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'";echo $q;
				    //$qry = $conn->query("SELECT specified_value, NULL as avg_std,NULL as avg_uuc, null as erro,null as uncertainty FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'");
				    $qry = $conn->query("SELECT 
                    `specified_value`,t1, t2, t3, t4, t5, 
                    FORMAT(((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials), 3) as avg_std,
                    
                    format(sqrt(
                    (
                    Power((t1-((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials)),2) +
                    Power((t2-((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials)),2) +
                    Power((t3-((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials)),2) +
                    Power((t4-((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials)),2) +
                    Power((t5-((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials)),2)
                    )/trials
                    ) ,4)
                    
                    as Std_dev,
                    
                    u1,u2,u3,u4,u5,
                     FORMAT(((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials), 3) as avg_uuc,
                    
                    format(sqrt(
                    (
                    Power((u1-((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials)),2) +
                    Power((u2-((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials)),2) +
                    Power((u3-((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials)),2) +
                    Power((u4-((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials)),2) +
                    Power((u5-((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials)),2)
                    )/trials
                    ) ,4) as std_devu,
                    
                    FORMAT((((t1+t2+t3+t4+t5+t6+t7+t8+t9+t10+t11+t12+t13+t14+t15+t16+t17+t18+t19+t20)/trials)-
                     ((u1+u2+u3+u4+u5+u6+u7+u8+u9+u10+u11+u12+u13+u14+u15+u16+u17+u18+u19+u20)/trials) ), 3)as erro, null as errorv,null as uncertainty
                    FROM 
                    `raw_data_t`  where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'");
				    while($row= $qry->fetch_assoc()):
				?>
				<tr>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $row['specified_value']; ?></td>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $row['avg_std']; ?></td>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $row['avg_uuc']; ?></td>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $row['erro']; ?></td>
					<td class="text-center" style="border:1px solid #ccc;"><?php echo $row['uncertainty']; ?></td>
				</tr>
				<?php endwhile ?>
			</table>
			<table style="border:1px solid #ccc; width:800px; font-weight:bold;">
			    <tr><td>Remarks : </td></tr>
			    <tr><td>i) The Expanded uncertinity is calculated at a 95% confidence level with coverage factor k=2 </td></tr>
			    <tr><td>ii) Calibration points are taken as per customer request  </td></tr>
			    <tr><td>iii) The Certificate is issued subject as per customer request</td></tr>
			    <tr><td>iv) Calibration result only applicable for the submitted item</td></tr>
		    </table>
		    <table style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:800px; height:100px;">
			    <tr><td></td></tr>
		    </table>
		    <table style="border:1px solid #ccc; width:800px; font-weight:normal;">
			    <tr><td width="40%" style="border:1px solid #ccc;">Authority Signatory </td><td width="60%" style="border:1px solid #ccc;">Md. Ruhul / Md Shahin / Md Saif Hasan</td></tr>
			    <tr><td width="40%" style="border:1px solid #ccc;">Designation </td><td width="60%" style="border:1px solid #ccc;">Technical Manager / Asst. Manager</td></tr>
			    <tr>
			        <td width="40%" style="border:1px solid #ccc;">Calibrated by </td><td width="60%" style="border:1px solid #ccc;">
			        <?php
			            $sql_2="select name from users where 	id='".$meta['entry_by']."' order by id DESC";
        				$result_2=mysqli_query($conn,$sql_2);
        				while($rows=mysqli_fetch_array($result_2)){
        					$n2=$rows['name'];
        				}
        				echo $n2;
			        ?>
			        </td>
			    </tr>
			    <tr><td colspan="2" style="border:1px solid #ccc;">Any complain about calibration will not be acceptable after one month from date of issuing of said certificate  </td></tr>
			    <tr><td colspan="2" style="border:1px solid #ccc;">The certificate shall not be reproduced except in full without the approval of Dysin Internation Ltd. Calibrated laboratory</td></tr>
			    <tr>
			        <td colspan="2" style="border:1px solid #ccc;">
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
			    <tr><td colspan="2" class="text-center" style="border:1px solid #ccc;"><b>----End of Calibration Certificate----</b></td></tr>
		    </table>
</div>
<?php
 }
?>
</div>
<div style="height:15px"></div>
<?php
//$q="SELECT * FROM work_order_chd where customer_id='".$meta['Company_Code']."'"; echo $q;
$child = $conn->query("SELECT * FROM work_order_chd where customer_id='".$meta['Company_Code']."'");
    foreach($child->fetch_array() as $p =>$q){
	$peta[$p] = $q;
    }
?>
<?php
//$q="SELECT * FROM work_order_chd where customer_id='".$meta['Company_Code']."'"; echo $q;
$app_st = $conn->query("SELECT id,approved_status FROM work_order_chd where customer_id='".$meta['Company_Code']."' AND id='".$_GET['id']."'");
    foreach($app_st->fetch_array() as $a =>$b){
	$app_status[$a] = $b;
    }
?>
<form action="" id="manage-approval">
<div class="col-lg-12" style="width:800px"> 
	<div class="row">
	    <input type="hidden" name="id" value="<?php echo $_GET['id']?>">
	    <div class="col-md-4">
	        <?php if($_SESSION['role_id'] == 4){ ?>
	        <div class="form-group">
				<label for="" class="control-label">Approval Status</label>
				<Select class="form-control" name="approved_status" id="customer_id">
				    <option value="<?php echo $app_status['approved_status'] ?>"><?php echo $app_status['id'] ?> : <?php echo $app_status['approved_status'] ?></option>
				    <option value="Opened">Opened</option>
				    <option value="Draft Submitted">Draft Submitted</option>
				</Select>
			</div>
	        <?php }else{ ?>
	        
			<div class="form-group">
				<label for="" class="control-label">Approval Status</label>
				<Select class="form-control" name="approved_status" id="customer_id">
				    <option value="<?php echo $app_status['approved_status'] ?>"><?php echo $app_status['id'] ?> : <?php echo $app_status['approved_status'] ?></option>
				    <?php
				        $a="SELECT approval_status,id from approval_status where Company_Code='100'";
				        $a_res=mysqli_query($conn,$a);
				        while($a_row=mysqli_fetch_array($a_res)){
				    ?>
				    <option value="<?php echo $a_row['approval_status'] ?>"><?php echo $a_row['id'] ?> : <?php echo $a_row['approval_status'] ?></option>
				    <?php } ?>
				</Select>
			</div>
			<?php } ?>
		</div>
		<!--
		<div class="col-md-4">
			<div class="form-group">
				<label for="" class="control-label">Work Status</label>
				<Select class="form-control" name="work_status" id="customer_id">
				    <option value="<?php echo $peta['work_status'] ?>"><?php echo $peta['id'] ?> : <?php echo $peta['work_status'] ?></option>
				    <?php
				        $w="SELECT work_status,id from work_status where Company_Code='$com'";
				        $w_res=mysqli_query($conn,$w);
				        while($w_row=mysqli_fetch_array($w_res)){
				    ?>
				    <option value="<?php echo $w_row['work_status'] ?>"><?php echo $w_row['id'] ?> : <?php echo $w_row['work_status'] ?></option>
				    <?php } ?>
				</Select>
			</div>
		</div>
		-->
		<?php
		    $d=date('dmY'); 
		    $p="SELECT prefix from company_msts where Company_Code='$com'"; //echo $p;
		    $p_res=mysqli_query($conn,$p);
		    while($p_row=mysqli_fetch_array($p_res)){
                $pr=$p_row['prefix'];
		    }
		?>
		<?php 
		    $receipt="SELECT receipt_no from work_order_chd where customer_id='".$meta['Company_Code']."'"; //echo $receipt;
		    $receipt_res=mysqli_query($conn,$receipt);
		    while($receipt_row=mysqli_fetch_array($receipt_res)){
                $receiptNo=$receipt_row['receipt_no'];
		    }
		   
		?>
		<?php 
		    $cusC="SELECT count(id) as m from work_order_chd where approved_status='Approved' AND customer_id='".$meta['Company_Code']."' and certificate <> 0 "; //echo $cusC;
		    $cusC_res=mysqli_query($conn,$cusC);
		    while($cusC_row=mysqli_fetch_array($cusC_res)){
                $maxid1=$cusC_row['m'];
		    }
		    $maxid1=$maxid1+1; //echo $maxid1;
		?>
		<?php
		    $date = date('d-m-Y'); //echo $date;
		    $month = date('m', strtotime($date));  
            $year = date('Y', strtotime($date)); 
            $pre=$receiptNo.'/'.'DIL'.'/'.$maxid1;  
            
		?>
		<input class="form-control" type="hidden" name="certificate" value="<?php echo $pre; ?>" readonly />
		</form>
		 <?php if( $app_status['approved_status'] == 'Approved'){}else{?>
		<div class="col-md-4">
		   <div class="form-group">
		    <label for="" class="control-label">Action</label>
    			<button class="btn btn-flat form-control  bg-gradient-primary" form="manage-approval">Save</button>
    	    </div>
    	 </div>
    	 <?php } ?>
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
<script>
	$('#manage-approval').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_approval',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved',"success");
					setTimeout(function(){
						location.reload()
					},750)
				}
			}
		})
	})
</script>