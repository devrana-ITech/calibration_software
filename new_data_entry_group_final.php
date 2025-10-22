
    
    <?php
    $en = $conn->query("SELECT * FROM work_order_chd where id='".$_GET['id']."'");
    foreach($en->fetch_array() as $e =>$f){
	$environ[$e] = $f;
    }
    ?>
    
    </div>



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
                            					<label for="" class="control-label">Group Item</label>
                            					<Select class="form-control" name="eq_uuc" id="eq_uuc">
                            					    <option ></option>
                            					<?php
                            					//include('class.cryptor.php');
                            					//$crypt = new Cryptor();
                            					    $o = $_GET["oid"]; 
                            					    //$oid1 = $_GET["oid"];  
                                                   // $decryptedOID = $crypt->decryptId($oid1); //echo 'Masud';echo $decryptedOID;
                                                   $oid = encryptor('decrypt',$o);
                            					    $group="SELECT o.id,o.eq_uuc,o.service_id, o.qty,g.group_name 
                            					    FROM offer_chd o, equipment_group g
                            					    WHERE 
                            					    o.eq_uuc=g.id AND
                            					    o.offer_id='$oid' order by o.id ASC"; //echo $group;
                            					    $group_res=mysqli_query($conn,$group);
                            					    while($group_row=mysqli_fetch_array($group_res)){
                            					        $gname=$group_row['group_name'];
                            					        $gid=$group_row['id'];
                            					        $q=$group_row['qty'];
                            					?>
                            					<option value="<?php echo $gid ?>"><?php echo $gid ?> : <?php echo $gname ?></option>
                            					
                            					<?php } ?>
                            					
                            					</Select>
                            				</div>
                            			</div>
                            			
                            			<div class="col-md-2">
                            				<div class="form-group">
                            					<label for="" class="control-label">Quantity</label>
                            					<select class="form-control" name="qty" id="qty" required></select>
                            				</div>
                            			</div>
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
                            					<select class="form-control" name="service_id" id="service_id" required></select>
                            					<!--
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
                            					-->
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
    url: "fetch_qty_by_groupID.php",
    type: "POST",
    data: {
    eq_uuc: eq_uuc
    },
    cache: false,
    success: function(result){
    $("#qty").html(result);
    }
    });
    });
    });
    $(document).ready(function() {
    $('#eq_uuc').on('change', function() {
    var eq_uuc = this.value;
    $.ajax({
    url: "fetch_parameter_by_groupID.php",
    type: "POST",
    data: {
    eq_uuc: eq_uuc
    },
    cache: false,
    success: function(result){
    $("#service_id").html(result);
    }
    });
    });
    });
    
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
    