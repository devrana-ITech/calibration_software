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
    
    <?php
	    //$q="SELECT * from std_cal_msts where delete_cd='Y' order by id DESC"; echo $q;
	    $qry = $conn->query("SELECT * from std_cal_msts where delete_cd='Y' order by id DESC");
	    while($row1= $qry->fetch_assoc()){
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
    <!--Company Name and Address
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
    -->
    
    
    <div style="overflow-x:auto;">
    <!--
    <table style="border-top:1px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
        <tr>
            <td style="border-left:1px solid #ccc;border-right:1px solid #ccc;padding: 2px 0;width:800px;text-align:center;font-weight:bold;">Details of UUC</td>
        </tr>
    </table>
    <form id="manage-uuc">
    <?php 
	    if(empty($_GET['eqID'])){
	?>
    <table style="border:1px solid #ccc; width:100%">
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                
                <Select class="form-control-sm" id="eq_uuc" required>
					    <option value="<?php echo $meta['eq_name'] ?>"><?php echo $meta['eq_name'] ?></option>
					<?php
					    $uuc="SELECT id, eq_name,eq_itentification_no from equipment where eq_type='UUC' AND customer_id='".$_GET['cusID']."' order by id DESC";// echo $uuc;
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)){
					        $uucn=$uuc_row['eq_name'];
					?>
					<option value="<?php echo $uuc_row['id'] ?>"><?php echo $uuc_row['eq_name'] ?></option>
					<?php } ?>
				</Select>
				<select class="form-control-sm" type="hidden" name="id" id="eid" required></select>
				
                <script>
                function show_value()
                {
                    $("#eqID").val($("#list").val());
                }
                </script>
               
                <form method="get" action="">
                <input type="hidden" name="id" value="<?php echo $_GET['id']?>">
                <input type="hidden" name="cname" value="<?php echo $_GET['cname']?>">
                <input type="hidden" name="cusID" value="<?php echo $_GET['cusID']?>">
                <input type="hidden" name="r" value="c">
                <input type="hidden" name="page" value="calibration_reading_group">
                
                <select id="list" name="i_id" class="form-control-sm" onclick="show_value();" onchange="this.form.submit()">
                    <option>Select any</option>
                <?php
				    $uuc="SELECT id, eq_name,eq_itentification_no from equipment where eq_type='UUC' AND customer_id='".$_GET['cusID']."' order by id DESC";// echo $uuc;
				    $uuc_res=mysqli_query($conn,$uuc);
				    while($uuc_row=mysqli_fetch_array($uuc_res)){
				        $uucn=$uuc_row['eq_name'];
				?>
					<option value="<?php echo $uuc_row['id'] ?>"><?php echo $uuc_row['eq_name'] ?></option>
					<?php } ?>
                </select>
                <input type="hidden" id="eqID" name="eqID"  style="width:80px"/>
                <label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i></a></label>
				
                </form>
                
        </table>
        <?php } else{ ?>
        <table style="border:1px solid #ccc; width:100%">
            <input type="text" name="id" value="<?php echo $maxid ?>">
            <input type="hidden" name="eq_uuc" value="<?php echo $_GET['i_id'] ?>">
            <input type="hidden" name="ip" value="<?php echo $ip?>">
            <input type="hidden" name="created_at" value="<?php echo $t ?>">
            <input type="hidden" name="user" value="<?php echo $lid ?>">
            <input type="hidden" name="customer_id" value="<?php echo $_GET['cusID'] ?>">
            <input type="text" name="user" value="<?php echo $_SESSION['login_id'] ?>">
            <tr>
                <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;text-align:left">&nbsp;Instrument Name </td>
                <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <?php
                $uucN="SELECT * from equipment where id='".$_GET['i_id']."' ";//echo $uuc;
				    $uucN_res=mysqli_query($conn,$uucN);
				    while($uucN_row=mysqli_fetch_array($uucN_res)){
				        $N=$uucN_row['eq_name'];
				        $serial=$uucN_row['eq_serial'];
				        $model=$uucN_row['eq_model'];
				        $eq_itentification_no=$uucN_row['eq_itentification_no'];
				        $eq_manufacturer=$uucN_row['eq_manufacturer'];
				        $eq_range=$uucN_row['eq_range'];
				        $eq_unit=$uucN_row['eq_unit'];
				        $eq_unit=$uucN_row['eq_unit']; 
				        $work_instruction_no=$uucN_row['work_instruction_no']; 
				        $eq_resolution=$uucN_row['eq_resolution']; 
				        
				    
				?>
                <input type="text" class="form-control-sm" value="<?php echo isset($N) ? $N : '' ?>" required>
                <label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i></a></label>
				<script>
                 $('#create_equipment').click(function(){
                    uni_modal('Product/Item Name Entry','create_equipment_details_commercial_modal.php?id=<?php echo $_GET['id']?>&cid=<?php echo $_GET['cusID'] ?>')
                  })
                </script>
                
            </td>
            
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_serial" value="<?php echo isset($serial) ? $serial : '' ?>" required>
            </td>
        </tr>
        
        
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_model" value="<?php echo isset($model) ? $model : '' ?>" required>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_itentification_no" value="<?php echo isset($eq_itentification_no) ? $eq_itentification_no : '' ?>" required>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_manufacturer" value="<?php echo isset($eq_manufacturer) ? $eq_manufacturer : '' ?>" required>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <table cellspacing="0" cellpadding="0" width="100%">
                    <tr>
                        <td width="50%">
                            <input type="text" class="form-control-sm" name="eq_range" value="<?php echo isset($eq_range) ? $eq_range : '' ?>" required>
                        </td>
                        <td width="50%">
                            <SELECT type="text" class="form-control-sm" name="eq_unit" value="<?php echo isset($eq_unit) ? $eq_unit : '' ?>" required>
            				    <?php if(isset($_GET['id'])!= ''){ ?>
                        		<option value="<?php echo $eq_unit; ?>" ><?php echo $eq_unit; ?></option>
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
                <input type="text" class="form-control-sm" name="work_instruction_no" value="<?php echo isset($work_instruction_no) ? $work_instruction_no : '' ?>">
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">&nbsp;Resolution in <?php echo $eq_unit; ?></td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:25%;;text-align:left">
                <input type="text" class="form-control-sm" name="eq_resolution" value="<?php echo isset($eq_resolution) ? $eq_resolution : '' ?>">
            </td>
        </tr>
        </table>
        <?php }} ?>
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
    -->
    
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
            
			<br>
			<form id="manage-woc">
			    <?php
			        $maxid="SELECT MAX(id) as i FROM `work_order_chd` WHERE order_mst_id='".$_GET['id']."'"; 
			        
			        $maxid_res=mysqli_query($conn,$maxid);
			        while($maxid_r=mysqli_fetch_array($maxid_res)){
			            $mid=$maxid_r['i'];
			        }
			        $chd_id="select * from work_order_chd where id='".$mid."' "; //echo $chd_id;
			        $chd_id_res=mysqli_query($conn,$chd_id);
			        while($chd_id_row=mysqli_fetch_array($chd_id_res)){
			            $maxID=$chd_id_row['id'];
			            $condition=$chd_id_row['contidion_on_rept'];
			            $standard=$chd_id_row['eq_standard'];
			            $uuc1=$chd_id_row['eq_uuc'];
			            $sid=$chd_id_row['service_id']; 
			            $assign_to=$chd_id_row['assign_to']; 
			        }
			    ?>
			    
			    <input type="hidden" class="form-control-sm" name="order_mst_id" value="<?php echo $_GET['id'];?>">
			    <input type="hidden" class="form-control-sm" name="customer_id" value="<?php echo $_GET['cusID'];?>">
			    <input type="hidden" class="form-control-sm" name="user" value="<?php echo $_SESSION['login_id'];?>">
			    <input type="hidden" class="form-control-sm" name="service_id" value="<?php echo $sid;?>">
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
                				        <div class="col-md-2">
                            				<div class="form-group">
                            					<label for="" class="control-label">UUC Equip</label>
                            					<Select class="form-control" name="eq_uuc" id="eq_uuc">
                            					    <option ></option>
                            					<?php
                            					    $uuc="SELECT id, eq_name,eq_itentification_no from equipment where eq_type='UUC' AND customer_id='".$_GET['cusID']."' order by id DESC";
                            					    $uuc_res=mysqli_query($conn,$uuc);
                            					    while($uuc_row=mysqli_fetch_array($uuc_res)){
                            					        $uucn=$uuc_row['eq_name'];
                            					?>
                            					<option value="<?php echo $uuc_row['id'] ?>"><?php echo $uuc_row['eq_itentification_no'] ?> : <?php echo $uuc_row['eq_name'] ?></option>
                            					<?php } ?>
                            					</Select>
                            					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i>New Equipment</a></label>
                            				</div>
                            			</div>
                            			<script>
                                             $('#create_equipment').click(function(){
                                                uni_modal('Create Equipment','create_equipment_details_modal.php?id=<?php echo $_GET['id']?>&cid=<?php echo $_GET['cusID'] ?>')
                                              })
                                        </script>
                                        <p hidden><Select class="form-control" name="resolution" id="resolution"></select></p>
                				        <div class="col-md-2">
                            				<div class="form-group">
                            					<label for="" class="control-label">Parameter</label>
                            					<Select class="form-control" name="service_id" id="service_id">
                            					    <option></option>
                            					    
                            					    <?php
                            					        $srv="SELECT service_name,id from service";
                            					        $srv_res=mysqli_query($conn,$srv);
                            					        while($srv_row=mysqli_fetch_array($srv_res)){
                            					    ?>
                            					    <option value="<?php echo $srv_row['id'] ?>"><?php echo $srv_row['id'] ?> : <?php echo $srv_row['service_name'] ?></option>
                            					    <?php } ?>
                            					</Select>
                            				</div>
                            			</div>
                            			<div class="col-md-2">
                            				<div class="form-group">
                            					<label for="" class="control-label">Master/Std</label>
                            					<?php
                            					    //if(!empty($standard)){
                            					        $std="SELECT eq_name from equipment where id='$standard'";
                            					        $std_res=mysqli_query($conn,$std);
                            					        while($std_row=mysqli_fetch_array($std_res)){
                            					            $stdName=$std_row['eq_name'];
                            					        }
                            					        //echo'<input type="text" class="form-control" value="'.$stdName.'">';
                            					        //echo'<input type="hidden" class="form-control" name="eq_standard" value="'.$standard.'">';
                            					    //}else{
                            					?>
                            					<select class="form-control" name="eq_standard" id="eq_standard" required></select>
                            					<?php //} ?>
                            				</div>
                            			</div>
                            		
                                        
                                        
                				        <div class="col-md-2">
                    				    <label for="" class="control-label" Details of Standard Instrument>Calibrated By</label>
                    				    <?php
                				            $uName="SELECT name from users where id='".$assign_to."'";
                				            $uRes=mysqli_query($conn,$uName);
                				            while($u_row=mysqli_fetch_array($uRes)){
                				               $uname=$u_row['name'] ;
                				            }
                				        ?>
                    				    <Select class="form-control" name="assign_to" id="assign_to" required>
                    					    <!--<option value="<?php echo $assign_to ?>"><?php echo $assign_to ?> : <?php echo $uname ?></option>-->
                    					    <option></option>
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
                    					<div class="col-md-2">
                    					    <label for="" class="control-label" >Condition</label>
                    					    <input type="text" class="form-control" name="contidion_on_rept" required>
                    					</div>
                    					<div class="col-md-2">
                    					    <label for="" class="control-label" >&nbsp;</label>
                    					    <button class="form-control btn btn-flat  bg-gradient-primary" form="manage-woc">SAVE</button>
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
			<!--
			<table style="border:0px solid #ccc; width:100%" cellspacing="0" cellpadding="0">
			    <tr><td height="10px"></td></tr>
			    <tr><td align="center"><button class="form-control btn btn-flat  bg-gradient-primary" form="manage-woc">SAVE STANDARD</button></td></tr>
			</table>
			-->
<script>
    $(document).ready(function() {
    $('#eq_uuc').on('change', function() {
    var eq_uuc = this.value;
    $.ajax({
    url: "fetch_id_by_eq_uuc.php",
    type: "POST",
    data: {
    eq_uuc: eq_uuc
    },
    cache: false,
    success: function(result){
    $("#eid").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_stdID_by_serviceID.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#eq_standard").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#eq_uuc').on('change', function() {
    var eq_uuc = this.value;
    $.ajax({
    url: "fetch_resolution_by_eq_uuc.php",
    type: "POST",
    data: {
    eq_uuc: eq_uuc
    },
    cache: false,
    success: function(result){
    $("#resolution").html(result);
    }
    });
    });
    });
    
	$('#manage-uuc').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_eq',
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
    