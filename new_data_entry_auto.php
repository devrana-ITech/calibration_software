    <?php
    //$u="SELECT * FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'"; //echo $u;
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
    
    
    $ltype=$_SESSION['login_type']; //echo $ltype; 
    $lid=$_SESSION['login_id']; //echo $_SESSION['login_id'];
    $ip=$_SERVER['REMOTE_ADDR']; 
    $t=date("Y-m-d h:i:s");
    $com=$_SESSION['company_session'];
    ?>
    <!--
    <table style="border-top:1px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
        <tr>
        <td style="border-right:0px solid #ccc;border-left:1px solid #ccc;padding: 2px 0;width:600px;text-align:left;font-weight:bold;">&nbsp;Form </td>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left"></td>
        </tr>
    </table>
    -->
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
        $d="SELECT * from work_order_chd where customer_id='".$_GET['cusID']."' AND id='".$_GET['id']."'"; //echo $d;
        $resd=mysqli_query($conn,$d);
        while($d_r=mysqli_fetch_array($resd)){
            $issue_date=$d_r['issue_date'];
            $due_date=$d_r['due_date'];
            $reviewed_by=$d_r['reviewed_by']; 
            $approved_by=$d_r['approved_by'];
            $signature=$d_r['signature'];
            $woid=$d_r['id'];
            $receipt_no=$d_r['receipt_no'];
            $certificate=$d_r['certificate'];
            $unit=$d_r['unit'];
            $issue_date=$d_r['issue_date'];
            $due_date=$d_r['due_date'];
            $order_recv=$d_r['order_recv'];
            $eq_uuc=$d_r['eq_uuc'];
            $eq_standard=$d_r['eq_standard'];
            $contidion_on_rept=$d_r['contidion_on_rept'];
            $location=$d_r['location'];
        } //echo $order_recv;
    ?>
    <?php
        $uuc = $conn->query("SELECT * FROM equipment where id='".$eq_uuc."'");
        foreach($uuc->fetch_array() as $n =>$o){
    	$neta[$n] = $o;
        }
    ?>
    <?php
        $std = $conn->query("SELECT * FROM equipment where id='".$eq_uuc."'");
        foreach($std->fetch_array() as $l =>$t){
    	$leta[$l] = $t;
        }
    ?>
    <!--
    <table style="border:1px solid #ccc; width:100%">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Certificate No </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left"><?php echo $certificate ?></td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Date of Issue</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;
                <?php
                
                //echo $issue_date;
                    $orgDate = $issue_date;  
                    $newDate = date("j-M-Y", strtotime($orgDate));
                    //$newDate = date("d-m-Y", strtotime($orgDate));  
                    echo $newDate;
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:100%">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Date of Calibration </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">
             <?php
                $orgDate4 = $issue_date;  
                //$newDate = date("d-m-Y", strtotime($orgDate));  
                //echo $newDate1;
                $newDate4 = date("j-M-Y", strtotime($orgDate4)); 
                echo '&nbsp;';echo $newDate4;
            ?>
            </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Reco Due Date</td> 
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;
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
    -->
    <table style="border:1px solid #ccc; width:100%">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:50%;text-align:left">&nbsp;Customer Name and  Address </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Receipt No.</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;
                <?php echo $receipt_no ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:100%;padding: 10px 10;">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:50%;text-align:left">
                <?php
                $add="SELECT cus_company_name,address from customer where cus_company_code='".$_GET['cusID']."'";
                $resa=mysqli_query($conn,$add);
                while($a_r=mysqli_fetch_array($resa)){
                    echo'&nbsp;';echo'<b>';echo $a_r['cus_company_name'];echo'</b>';echo'<br>';echo'&nbsp;';echo $a_r['address']; 
                }
                ?>
            </td>
            <td style="border-right:0px solid #ccc;padding: 10px 10;width:50%;text-align:left; vertical-align:top">
                <table cellspacing="0" cellpadding="0" width="100%" style="padding: 10px 10;border:0px solid #ccc;">
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Date of Receipt</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                            <?php 
                                $orgDate2 = $order_recv;  
                                $newDate2 = date("j-M-Y", strtotime($orgDate2));  
                                echo $newDate2;
                            ?>
                            
                        </td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Condition of Recp.</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;<?php echo $contidion_on_rept ?></td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Location</td>
                        <td style="border-right:0px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;<?php echo isset($location) ? $location :'' ?></td>
                    </tr>
                </table>
            </td>
                <?php
                    
                ?>
            </td>
        </tr>
    </table>
    <br>
    <div style="overflow-x:auto;">
    <table style="border-top:1px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:800px;text-align:center;font-weight:bold;">Details of UUC</td>
        </tr>
    </table>
    <form id="manage-uuc">
    <input type="hidden" name="eq_uuc" value="<?php echo isset($eq_uuc) ? $eq_uuc: '' ?>">
    <input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id']: '' ?>">
    <table style="border:1px solid #ccc; width:100%">
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_name" value="<?php echo $neta['eq_name'] ?>" readonly>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_serial" value="<?php echo isset($neta['eq_serial']) ? $neta['eq_serial'] : '' ?>" required>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_model" value="<?php echo isset($neta['eq_model']) ? $neta['eq_model'] : '' ?>" required>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_itentification_no" value="<?php echo isset($neta['eq_itentification_no']) ? $neta['eq_itentification_no'] : '' ?>" required>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_manufacturer" value="<?php echo isset($neta['eq_manufacturer']) ? $neta['eq_manufacturer'] : '' ?>" required>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <table cellspacing="0" cellpadding="0" width="100%">
                    <tr>
                        <td width="50%">
                            <input type="text" class="form-control-sm" name="eq_range" value="<?php echo isset($neta['eq_range']) ? $neta['eq_range'] : '' ?>" required>
                        </td>
                        <td width="50%">
                            <SELECT type="text" class="form-control-sm" name="eq_unit" value="<?php echo isset($meta['eq_unit']) ? $meta['eq_unit'] : '' ?>" required>
            				    <?php if(isset($meta['id'])!= ''){ ?>
                        		<option value="<?php echo $neta['eq_unit']; ?>" ><?php echo $neta['eq_unit']; ?></option>
                        		<?php }else{ ?>
            				    <option>Select Name</option>
            				    <?php } ?>
            				    <?php
            				    $unit="SELECT distinct eq_unit_name from eq_unit where delete_cd='Y' order by id ASC"; //echo $unit;
            				    $unit_res=mysqli_query($conn,$unit);
            				    while($unit_row=mysqli_fetch_array($unit_res)){
            				    ?>
            				    <option value="<?php echo $unit_row['eq_unit_name']?>"><?php echo $unit_row['eq_unit_name']?></option>
            				    <?php } ?>
            				 </SELECT>
            			</td>
            		</tr>
            	</table>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Work Instruction No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="work_instruction_no" value="<?php echo isset($neta['work_instruction_no']) ? $neta['work_instruction_no'] : '' ?>" required>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Resolution in <?php echo $neta['eq_unit']; ?></td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_resolution" value="" required>
                <!--
                <input type="text" class="form-control-sm" name="eq_resolution" value="<?php echo isset($neta['eq_resolution']) ? $neta['eq_resolution'] : '' ?>" required>
                -->
            </td>
        </tr>
        </table>
        </div>
        </form>
        <table style="border-top:0px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
            <tr><td height="10px"></td></tr>
            <tr>
                <td align="center">
                    <button class="form-control btn btn-flat  bg-gradient-primary" form="manage-uuc">SAVE INSTRUMENT</button>
                </td>
            </tr>
        </table>
    
    
    <?php
    $en = $conn->query("SELECT * FROM work_order_chd where id='".$_GET['id']."'");
    foreach($en->fetch_array() as $e =>$f){
	$environ[$e] = $f;
    }
    ?>
    <!--
    <table style="border-top:1px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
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
    -->
    </div>

<!-- End of Head -->

<div class="col-lg-12">
            <!--
		    <table style="border:1px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
		        <tr style="border:1px solid #ccc; width:100%">
					<th class="text-center">Traceability Statement</th>
				</tr>
				
				<tr>
					<td class="text-center" style="border-left:1px solid #ccc;border-right:1px solid #ccc;">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory FARE LABS Private Limited</td>
				</tr>
			</table>
			-->
			<br>
			<form id="manage-woc">
			    <input type="hidden" class="form-control-sm" name="id" value="<?php echo $_GET['id'];?>">
			<table style="border:1px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
				<tr>
					<th class="text-center" style="border-right:1px solid #ccc;">Details of Standard </th>
					<!--
					<th class="text-center" style="border:1px solid #ccc;">ID/Serial</th>
					<th class="text-center" style="border:1px solid #ccc;">Certificate Number</th>
					<th class="text-center" style="border:1px solid #ccc;">Reco. Due Date</th>
					-->
				</tr>
				
				<?php
				    //$q="SELECT * from std_cal_msts where delete_cd='Y' order by id DESC"; echo $q;
				    $qry = $conn->query("SELECT * from std_cal_msts where delete_cd='Y' order by id DESC");
				    while($row1= $qry->fetch_assoc()){
				        $raw_data_id=$row1['raw_data_id'];
				        $order_child_no=$row1['order_child_no'];
				        $parameter_name=$row1['parameter_name'];
				        $service_id=$row1['raw_data_id'];
				        $certificate1=$row1['certificate_no'];
				    }
				?>
				<tr>
					<td style="border:1px solid #ccc;text-align:center">
					    <?php //echo $leta['eq_name']; ?>
				    	<table style="border:0px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
				    	    <tr>
                				<td width="100%"  style="border-right:1px solid #ccc;text-align:left; padding:5px">
                				    <div class="row">
                				        <div class="col-md-4">
                    				    <label for="" class="control-label" style="text-align:left">Standard Instrument</label>
                    				    <SELECT class="form-control" name="eq_standard" value="<?php echo $eq_n;?>" required>
                    				        <?php
                    				            $stdName="SELECT eq_name, eq_itentification_no from equipment where eq_type='Standard' AND id='$eq_standard'"; echo $stdName;
                    				            $stdRes=mysqli_query($conn,$stdName);
                    				            while($std_row=mysqli_fetch_array($stdRes)){
                    				               $eq_name=$std_row['eq_name'] ;
                    				               $identy=$std_row['eq_itentification_no'] ;
                    				            }
                    				        ?>
                    				        <option value="<?php echo $eq_standard ?>"><?php echo $identy ?> : <?php echo $eq_name ?></option>
                    				    <?php
                                        $service_id=$_GET['service_id'];
                                        $sql="SELECT e.id, e.eq_name, e.eq_itentification_no,se.equipment_id from equipment e, `service_equipment` se   
                                        	where e.eq_type='Standard' and 
                                            e.eq_id=se.equipment_id AND
                                            se.service_id = '$service_id'  
                                            order by id DESC ";
                                        //echo $sql;
                                        $result = mysqli_query($conn,$sql);
                                         while($row = mysqli_fetch_array($result)) {
                                        ?>
                                           <option value="<?php echo $row['id'];?>"><?php echo $row['eq_itentification_no'] ;?> : <?php echo $row['eq_name'];?></option>
                                        <?php }  ?>
                                        </SELECT>
                                        <?php
                                            while($row = mysqli_fetch_array($result)) {
                                                $eq_std_id=$row['eq_standard'];
                                            }
                                        ?>
                                    
                                    <!--
                                        <input type="text" class="form-control-sm" value="<?php echo $eq_n;?>" style="width:200px">
                                        <input type="hidden" class="form-control-sm" name="eq_standard" value="<?php echo $eq_std_id;?>">
                                    -->
                                        <input type="hidden" class="form-control-sm" name="service_id" value="<?php echo $_GET['service_id'];?>">
                                        <input type="hidden" class="form-control-sm" name="resolution" value="<?php echo isset($leta['eq_resolution']) ? $leta['eq_resolution'] : '' ?>">
                                        </div>
                				        <div class="col-md-4">
                    				    <label for="" class="control-label" Details of Standard Instrument>Calibrated By</label>
                    				    <?php
                				            $uName="SELECT name from users where id='".$meta['assign_to']."'";
                				            $uRes=mysqli_query($conn,$uName);
                				            while($u_row=mysqli_fetch_array($uRes)){
                				               $uname=$u_row['name'] ;
                				            }
                				        ?>
                    				    <Select class="form-control" name="assign_to" id="assign_to" required>
                    					    <option value="<?php echo $meta['assign_to'] ?>"><?php echo $meta['assign_to'] ?> : <?php echo $uname ?></option>
                    					<?php
                    					    $d=date('dmY'); 
                    					    $emp="SELECT id, name from users where Company_Code='$com'";
                    					    $emp_res=mysqli_query($conn,$emp);
                    					    while($emp_row=mysqli_fetch_array($emp_res)){
                    					?>
                    					<option value="<?php echo $emp_row['id'] ?>"><?php echo $emp_row['id'] ?> : <?php echo $emp_row['name'] ?></option>
                    					<?php } ?>
                    					</Select>
                    					</div>
                    					<div class="col-md-4">
                    					    <label for="" class="control-label" >Condition of Instrument</label>
                    					    <input type="text" class="form-control" name="contidion_on_rept" value="<?php echo isset($meta['contidion_on_rept']) ? $meta['contidion_on_rept'] : '' ?>" required>
                    					</div>
                    				</div>
                				</td>
                		    </tr>
                		 </table>
					</td>
					<!--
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
					-->
				</tr>
			</table>
			</form>
			<table style="border:0px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
			    <tr><td height="10px"></td></tr>
			    <tr><td align="center"><button class="form-control btn btn-flat  bg-gradient-primary" form="manage-woc">SAVE STANDARD</button></td></tr>
			</table>
<script>
	$('#manage-uuc').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_eq_auto',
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
					})
				}
			}
		})
	})
	
	$('#manage-woc').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_woc',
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
					})
				}
			}
		})
	})
</script>
</script>