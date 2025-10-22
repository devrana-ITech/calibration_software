<?php include'config/db.php' ?>
<!--Report Head -->
<?php
if(isset($_POST['id'])){
    //$u="SELECT * FROM work_order_chd where order_mst_id =".$_POST['id']; echo $u;
    $user = $conn->query("SELECT * FROM work_order_chd where eq_id='1032044' AND order_mst_id =".$_POST['id']);
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
 $testMachine = $conn->query("SELECT eq_name,eq_serial FROM equipment where eq_id='1032044'");
    foreach($testMachine->fetch_array() as $l =>$m){
	$leta[$l] = $m;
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
        <div class="col-md-12">
			<div class="form-group">
				<label for="" class="control-label">Order ID</label>
				<SELECT name="id" class="form-control" >
				    <option>Select Order Id</option>
				    <?php
                        $order = $conn->query("SELECT DISTINCT order_mst_id, id FROM work_order_chd ORDER BY id DESC");
                        foreach($order->fetch_array() as $m =>$n){
                    	$keta[$m] = $n;
                    ?>
                    <option value="<?php echo $keta['order_mst_id'] ?>"><?php echo $keta['id'] ?> : <?php echo $keta['order_mst_id'] ?></option>
                    <?php } ?>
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
        <td style="border-right:1px solid #ccc;padding: 30px 0;width:200px;text-align:center"><h4>Calibration Certificate</h4></td>
        <td style="border-right:1px solid #ccc;padding: 10px 0;width:150px;text-align:center"><img src="uploads/dysin_logo.gif" height="100px"></td>
        <td ><h3>DYSIN Internation Ltd</h3>Calibration Laboratory<br>2/K, Road-04,Plot-19, Rupnagar I/A<br>Mirpur, Dhaka-1216</td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
        <td style="border-right:1px solid #ccc;padding: 10px 10;width:600px;text-align:left">Form </td>
        <td style="border-right:0px solid #ccc;padding: 10px 0;width:200px;text-align:left"></td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Certificate No </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left"></td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Date of Issue</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    $orgDate = $meta['issue_date'];  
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
                $orgDate1 = $meta['due_date'];  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
            ?>
            </td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Reco Due Date</td>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                $orgDate1 = $meta['due_date'];  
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
                <?php
                    
                ?>
            </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px;padding: 10px 10;">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:400px;text-align:left">
                <?php
                $add="SELECT address from customer where cus_company_code='".$meta['customer_id']."'";
                $resa=mysqli_query($conn,$add);
                while($a_r=mysqli_fetch_array($resa)){
                    echo $a_r['address']; 
                }
                ?>
            </td>
            <td style="border-right:0px solid #ccc;padding: 10px 10;width:400px;text-align:left; vertical-align:top">
                <table cellspacing="0" cellpadding="0" width="100%" style="padding: 10px 10;border:0px solid #ccc;">
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Date of Receipt</td>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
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
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:0px solid #ccc;padding: 10px 10;width:800px;text-align:left">Details of Test Instrument </td>
        </tr>
    </table>
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_name'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_serial'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_model'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_itentification_no'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_manufacturer'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_range'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Work Instruction No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['work_instruction_no'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Resolution in 0C</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_resolution'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Environmental Details </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['environment'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">Relative Humidity</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">
                <?php
                    echo $leta['eq_relative_humidity'];
                ?>
            </td>
        </tr>
    </table>
    </div>
<div style="height:15px"></div>
<!-- End of Head -->

<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-body">
		    <table class="table tabe-hover table-bordered" id="list">
		        <tr>
					<th class="text-center">Traceability Statement</th>
				</tr>
				<tr>
					<th class="text-center">Standard Used for Calibration are traceable to Accrediated Calibration Laboratory DYSIN Internation Ltd.</th>
				</tr>
			</table>
			<table class="table table-bordered" id="list">
				<tr>
					<th class="text-center">Standard Instrument</th>
					<th class="text-center">ID/Serial</th>
					<th class="text-center">Certificate Number</th>
					<th class="text-center">Record Due Date</th>
				</tr>
				<?php
				    $qry = $conn->query("SELECT * from raw_data where delete_cd='Y' order by id DESC");
				    while($row1= $qry->fetch_assoc()){
				        $raw_data_id=$row1['raw_data_id'];
				        $order_child_no=$row1['order_child_no'];
				        $parameter_name=$row1['parameter_name'];
				        $service_id=$row1['raw_data_id'];
				    }
				?>
				<tr>
					<td class="text-center"><?php echo $raw_data_id; ?></th>
					<td class="text-center"><?php echo $order_child_no; ?></th>
					<td class="text-center"><?php echo $parameter_name; ?></th>
					<td class="text-center"><?php echo $service_id; ?></th>
				</tr>
			</table>
			<table class="table table-bordered" id="list">
				<tr>
					<th class="text-center">Calibration Result</th>
				</tr>
				<tr>
					<th class="text-center">Parameter</th>
					<th class="text-center">Standard Value</th>
					<th class="text-center">UUC Value</th>
					<th class="text-center">Error</th>
					<th class="text-center">Expanded Uncertainty</th>
				</tr>
				<?php
				    $qry = $conn->query("SELECT * from raw_data where delete_cd='Y' order by id DESC");
				    while($row= $qry->fetch_assoc()):
				?>
				<tr>
					<td class="text-center"><?php echo $row['parameter_name']; ?></th>
					<td class="text-center"><?php echo $row['std_e_id']; ?></th>
					<td class="text-center"><?php echo $row['uuc_e_id']; ?></th>
					<td class="text-center"><?php echo '0'; ?></th>
					<td class="text-center"><?php echo '1.1 Degree Cel.'; ?></th>
				</tr>
				<?php endwhile ?>
			</table>
			
		</div>
	</div>
</div>
<?php
 }
?>
</div>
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