<?php include'config/db.php' ?>
<!--Report Head -->

<form method="post" action="">
<div class="col-12">
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-4">
			<div class="form-group">
				<label for="" class="control-label">Receipt No</label>
				<SELECT class="form-control form-control-sm" name="order_no" id="order_no">
				    <option></option>
				    <?php
				        /*$q="SELECT DISTINCT order_no FROM view_raw_data_t order by order_no ASC";*/
				        $q="SELECT vrd.order_no, wo.receipt_no FROM view_raw_data_t vrd, work_order wo 
				        WHERE vrd.order_no=wo.id GROUP BY vrd.order_no ORDER BY vrd.order_no ASC";
				        $r=mysqli_query($conn,$q);
				        while($row=mysqli_fetch_array($r)){
				    ?>
				    <option value="<?php echo $row['order_no']?>"> <?php echo $row['receipt_no']?></option>
				    <?php } ?>
				</SELECT>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="" class="control-label">Item</label>
				<SELECT class="form-control form-control-sm" name="uuc_e_id" id="cc">
				    <!--
				    <option></option>
				    <?php
				        $q1="SELECT DISTINCT uuc_e_id, eq_name 
				        FROM view_raw_data_t vt, equipment e
				        WHERE 
				        vt.uuc_e_id=e.id
				        order by uuc_e_id ASC";
				        $r1=mysqli_query($conn,$q1);
				        while($row1=mysqli_fetch_array($r1)){
				    ?>
				    <option value="<?php echo $row1['uuc_e_id']?>"><?php echo $row1['uuc_e_id']?> : <?php echo $row1['eq_name']?></option>
				    <?php } ?>
				    -->
				</SELECT>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="" class="control-label">Parameter</label>
				<SELECT class="form-control form-control-sm" name="service_id" id="service_id" >
				    <!--<option></option>
				    <?php
				        $q2="SELECT DISTINCT service_id, service_name 
				        FROM view_raw_data_t vt, service s
				        WHERE 
				        vt.service_id=s.id
				        order by service_id ASC";
				        $r2=mysqli_query($conn,$q2);
				        while($row2=mysqli_fetch_array($r2)){
				    ?>
				    <option value="<?php echo $row2['service_id']?>"><?php echo $row2['service_id']?> : <?php echo $row2['service_name']?></option>
				    <?php } ?>
				    -->
				    
				</SELECT>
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
<br>
<?php
// }else{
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
<div id="GFG" style="width:960px; background-color:#fff">
<div class="col-12">
    <style>
        @media print {
        * {
            -webkit-print-color-adjust: exact !important; /*Chrome, Safari */
            color-adjust: exact !important;  /*Firefox*/
          }
        }
    </style>

<div class="col-lg-12">
		    <?php
				    
		        /*$sn="SELECT s.service_name, e.eq_unit_name from service s, eq_unit e
		        where 
		        s.id=e.service_id AND
		        s.id='".$_POST['service_id']."' order by e.id"; */
		        $sn="SELECT se.service_name, woc.unit
                FROM view_raw_data_t vt, service se, work_order_chd woc
                where vt.service_id= se.id AND 
                vt.order_child_no=woc.id AND
                vt.order_no= '".$_POST['order_no']."' AND vt.uuc_e_id='".$_POST['uuc_e_id']."' AND
		        se.id='".$_POST['service_id']."'";
		        $sn_res=mysqli_query($conn,$sn);
		        while($sn_row=mysqli_fetch_array($sn_res)){
		            $parameter=$sn_row['service_name'];
		            $unit=$sn_row['unit'];
		        }
		    ?>
			<br>
			<table style="border-top:1px solid #ccc; width:928px" cellspacing="0" cellpadding="0">
				<tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:928px" colspan="9">Calibration Results of <?php echo $parameter; ?></th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;width:128px;">Parameter</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Spec. Val</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-01</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-02</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-03</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-04</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-05</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Avg Std</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Std.Dev</th>
				</tr>
				<?php
				   
                	$qry = $conn->query("SELECT se.service_name, vt.spec_Value, vt.t1,vt.t2,vt.t3,vt.t4,vt.t5,vt.avg_std,vt.std_dev_std_p 
                    FROM view_raw_data_t vt, service se where vt.service_id= se.id AND vt.order_no= '".$_POST['order_no']."' AND vt.uuc_e_id='".$_POST['uuc_e_id']."'
                    AND vt.service_id='".$_POST['service_id']."'");
			    ?>
			    <tr>
				<td class="text-center" style="border:1px solid #ccc;width:128px;">
				    <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
				    <?php
				    
				        echo $parameter; echo'&nbsp;'; echo $unit;
				    ?> 
				    </td></tr>
				    </table>
				</td>
			
				<td colspan="8">
				    <?php
				        while($row= $qry->fetch_assoc()):
			        ?>
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
				                <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
				                <?php echo $row['spec_Value']; ?>
				                </td></tr>
				                </table>
				            </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['t1']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['t2']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['t3']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['t4']; ?>
					            </td></tr>
				                </table>
					        </td>
					         <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['t5']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['avg_std']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['std_dev_std_p']; ?>
					            </td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>
					 <?php endwhile ?>
				</td>
				</tr>
			</table><br>
			
			
			<!--Second one -->
			<br>
			<?php
				    
		        $sn="SELECT s.service_name, e.eq_unit_name from service s, eq_unit e
		        where 
		        s.id=e.service_id AND
		        s.id='".$_POST['service_id']."' order by e.id"; 
		        $sn_res=mysqli_query($conn,$sn);
		        while($sn_row=mysqli_fetch_array($sn_res)){
		            $parameter=$sn_row['service_name'];
		            $unit=$sn_row['eq_unit_name'];
		        }
		    ?> 
			<table style="border-top:1px solid #ccc; width:928px" cellspacing="0" cellpadding="0">
				<tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:928px" colspan="9">Calibration Results of <?php echo $parameter; ?></th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;width:128px;">Parameter</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Spec. Val</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-01</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-02</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-03</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-04</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Trial-05</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Avg Std</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Std.Dev</th>
				</tr>
				<?php
				   
                	$qry = $conn->query("SELECT se.service_name, vt.spec_Value, vt.u1,vt.u2,vt.u3,vt.u4,vt.u5,vt.avg_uuc,vt.std_dev_uuc_p 
                    FROM view_raw_data_t vt, service se where vt.service_id= se.id AND vt.order_no= '".$_POST['order_no']."' AND vt.uuc_e_id='".$_POST['uuc_e_id']."' AND
                    vt.service_id='".$_POST['service_id']."'");
			    ?>
			    <tr>
				<td class="text-center" style="border:1px solid #ccc;width:128px;">
				    <table width="100%" cellspacing="0" cellpadding="0"><tr><td align="center">
				    
				    <?php
				        echo $parameter; echo'&nbsp;'; echo $unit;
				    ?> 
				    </td></tr>
				    </table>
				</td>
			
				<td colspan="8">
				    <?php
				        while($row= $qry->fetch_assoc()):
			        ?>
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
				                <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
				                <?php echo $row['spec_Value']; ?>
				                </td></tr>
				                </table>
				            </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['u1']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['u2']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['u3']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['u4']; ?>
					            </td></tr>
				                </table>
					        </td>
					         <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['u5']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['avg_uuc']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['std_dev_uuc_p']; ?>
					            </td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>
					 <?php endwhile ?>
				</td>
				</tr>
			</table><br>
			<!-- end of second one -->
			
			<!--Third one -->
			<br>
			<?php
		        $ins="SELECT scm.id, scm.eq_id,eq.eq_name, scm.standard_used_details, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration 
                        FROM std_cal_msts scm, work_order_chd woc, equipment eq
                        where 
                        scm.eq_id = woc.eq_standard AND
                        scm.eq_id = eq.id AND
                        woc.order_mst_id='".$_POST['order_no']."' AND 
                        woc.eq_uuc='".$_POST['uuc_e_id']."' AND
                        scm.delete_cd = 'Y' AND
                        woc.service_id='".$_POST['service_id']."' 
                        order by scm.id DESC limit 1";
                        //echo $ins;
		        $ins_res=mysqli_query($conn,$ins);
		        while($ins_row=mysqli_fetch_array($ins_res)){
		            $ename=$ins_row['eq_name'];
		            $certificate_no=$ins_row['certificate_no'];
		            $cal_date=$ins_row['date_calibration'];
		            $rec_date=$ins_row['RecommendedDateforNextCalibration'];
		        }
		    ?> 
		    <?php
		        //$cer="SELECT certificate_no from std_cal_msts WHERE id='".$_POST['uuc_e_id']."'";   echo $ins;
		        //$cer_res=mysqli_query($conn,$ins);
		        //while($cer_row=mysqli_fetch_array($cer_res)){
		            //$cert=$cer_row['eq_name'];
		        //}
		    ?> 
			<table style="border-top:1px solid #ccc; width:928px" cellspacing="0" cellpadding="0">
				<tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:728px" colspan="8">Used Reference Equipment list</th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;width:128px;">Instrument</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Certificate</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Cal Point</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Error</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Resolution</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Uncertainty</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Cal Date</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Cal Due Date</th>
				</tr>
				<?php
				   
                	$qry = $conn->query("SELECT sccn.uuc_e_id,sccn.specified_value as calibration_point, 
                	round((sccn.t2-sccn.t1),length(substring_index(sccn.resolution,'.',-1))) as error, sccn.resolution, sccn.uncertainty 
                                        FROM std_cal_chds_new sccn, work_order_chd woc 
                                        WHERE sccn.uuc_e_id = woc.eq_standard AND
                                        woc.order_mst_id='".$_POST['order_no']."' AND
                                        woc.eq_uuc='".$_POST['uuc_e_id']."' AND
                                        woc.service_id='".$_POST['service_id']."'");
			    ?>
			    <tr>
				<td class="text-center" style="border:1px solid #ccc;width:128px;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td align="center" width="128px">
    				    <?php
    				        echo $ename; echo'&nbsp;'; //echo $unit;
    				    ?> 
				        </td>
				        </tr>
				    </table>
				</td>
				<td class="text-center" style="border:1px solid #ccc;width:100px;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td align="center" width="100px">
        				    <?php
        				        echo isset($certificate_no) ? $certificate_no : ''; 
        				    ?> 
				            </td>
				        </tr>
				    </table>
				</td>
			
				<td colspan="4">
				    <?php
				        while($row= $qry->fetch_assoc()):
			        ?>
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['calibration_point']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['error']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['resolution']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['uncertainty']; ?>
					            </td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>
					 <?php endwhile ?>
				</td>
				<td class="text-center" style="border:1px solid #ccc;width:100px;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td align="center" width="100px">
    				    <?php
    				        echo $cal_date; 
    				    ?> 
				        </td>
				        </tr>
				    </table>
				</td>
				<td class="text-center" style="border:1px solid #ccc;width:100px;">
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            <td align="center" width="100px">
        				    <?php
        				        echo isset($rec_date) ? $rec_date : ''; 
        				    ?> 
				            </td>
				        </tr>
				    </table>
				</td>
				</tr>
			</table><br>
			<!-- end of third one -->
			
			<!--Furth one -->
			<br>
			<?php
		        $ins="SELECT scm.id, scm.eq_id,eq.eq_name, scm.standard_used_details, scm.certificate_no, scm.date_calibration,scm.RecommendedDateforNextCalibration 
                        FROM std_cal_msts scm, work_order_chd woc, equipment eq
                        where 
                        scm.eq_id = woc.eq_standard AND
                        scm.eq_id = eq.id AND
                        woc.order_mst_id='".$_POST['order_no']."' AND 
                        woc.eq_uuc='".$_POST['uuc_e_id']."' AND
                        scm.delete_cd = 'Y' AND
                        woc.service_id='".$_POST['service_id']."' 
                        order by scm.id DESC limit 1";
                        //echo $ins;
		        $ins_res=mysqli_query($conn,$ins);
		        while($ins_row=mysqli_fetch_array($ins_res)){
		            $ename=$ins_row['eq_name'];
		            $certificate_no=$ins_row['certificate_no'];
		            $cal_date=$ins_row['date_calibration'];
		            $rec_date=$ins_row['RecommendedDateforNextCalibration'];
		        }
		    ?> 
		    <?php
		        //$cer="SELECT certificate_no from std_cal_msts WHERE id='".$_POST['uuc_e_id']."'";   echo $ins;
		        //$cer_res=mysqli_query($conn,$ins);
		        //while($cer_row=mysqli_fetch_array($cer_res)){
		            //$cert=$cer_row['eq_name'];
		        //}
		    ?> 
			<table style="border-top:1px solid #ccc; width:928px" cellspacing="0" cellpadding="0">
				<tr><th class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc; width:728px" colspan="6">Uncertainty</th></tr>
				<tr>
				    <th class="text-center" style="border:1px solid #ccc;width:178px;">Source of Uncertainty</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Value</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">Divisor</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">SC</th>
					<th class="text-center" style="border:1px solid #ccc;width:150px;">Standard Uncertainty(U)</th>
					<th class="text-center" style="border:1px solid #ccc;width:100px;">U2</th>
					
				</tr>
				<?php
				   
                	$qry = $conn->query("SELECT sccn.uuc_e_id,sccn.specified_value as calibration_point, 
                	round((sccn.t2-sccn.t1),length(substring_index(sccn.resolution,'.',-1))) as error, sccn.resolution, sccn.uncertainty 
                                        FROM std_cal_chds_new sccn, work_order_chd woc 
                                        WHERE sccn.uuc_e_id = woc.eq_standard AND
                                        woc.order_mst_id='".$_POST['order_no']."' AND
                                        woc.eq_uuc='".$_POST['uuc_e_id']."' AND
                                        woc.service_id='".$_POST['service_id']."'");
			    ?>
			    <tr>
				<td colspan="6">
				    <?php
				        while($row= $qry->fetch_assoc()):
			        ?>
				    <table width="100%" cellspacing="0" cellpadding="0">
				        <tr>
				            
					        <td class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:178px;">
					            <table width="178px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['calibration_point']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['calibration_point']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['calibration_point']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['error']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:150px;">
					            <table width="150px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['resolution']; ?>
					            </td></tr>
				                </table>
					        </td>
					        <td class="text-center" style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;width:100px;">
					            <table width="100px" cellspacing="0" cellpadding="0"><tr><td align="center">
					            <?php echo $row['uncertainty']; ?>
					            </td></tr>
				                </table>
					        </td>
					    </tr>
					 </table>
					 <?php endwhile ?>
				</td>
				</tr>
			</table><br>
			<!-- end of Fourth one -->
			
</div>
<?php
 //}
?>
</div>
<div style="height:15px"></div>
<div class="col-lg-12">
	<div class="row">
	    <div class="col-md-12"><input type="button" value="Print Now!!!" onclick="printDiv()" class="btn btn-flat  bg-gradient-primary mx-2"> </div>
	</div>
</div>
<script>
    $(document).ready(function() {
    $('#order_no').on('change', function() {
    var order_no = this.value;
    $.ajax({
    url: "fetch_ITEM_by_ORDERNO.php",
    type: "POST",
    data: {
    order_no: order_no
    },
    cache: false,
    success: function(result){
    $("#cc").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#cc').on('change', function() {
    var cc = this.value;
    $.ajax({
    url: "fetch_serviceID_by_UUC.php",
    type: "POST",
    data: {
    cc: cc
    },
    cache: false,
    success: function(result){
    $("#service_id").html(result);
    }
    });
    });
    });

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