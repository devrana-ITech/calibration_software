<?php include'config/db.php' ?>
<!--Report Head -->
<?php
 //$u="SELECT * FROM raw_data_t where order_no='".$_GET['work_order_id']."' AND order_child_no ='".$_GET['id']."'"; echo $u;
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
$lid=$_SESSION['login_id']; //echo $_SESSION['login_id'];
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
    
 
    <table style="border-top:1px solid #ccc; width:800px" cellspacing="0" cellpadding="0">
        <tr>
        <td style="border-right:0px solid #ccc;border-left:1px solid #ccc;padding: 2px 0;width:600px;text-align:left;font-weight:bold;">&nbsp;Form </td>
        <td style="border-right:1px solid #ccc;padding: 2px 0;width:200px;text-align:left"></td>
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
    // masud's query
       // $d="SELECT * from work_order_chd where customer_id='".$_GET['cusID']."' AND id='".$_GET['id']."'"; //echo $d;
       
// john this is what it should be ( limmited to one row       
//        $d="SELECT woc.*, cust.cus_company_name, cust.address
//            from work_order_chd  woc, customer cust
//            where 
//            woc.customer_id= cust.cus_company_code AND
//            woc.order_mst_id='".$_GET['work_order_id']."' and woc.eq_uuc= '".$_GET['uuc']."' limit 1"; //echo $d;
            
        $d="SELECT woc.*, cust.cus_company_name, cust.address
            from work_order_chd  woc, customer cust
            where 
            woc.customer_id= cust.cus_company_code AND woc.id = '".$_GET['id']."'    and 
            woc.order_mst_id='".$_GET['work_order_id']."' and woc.eq_uuc= '".$_GET['uuc']."' limit 1"; //echo $d;
            
            
        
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
            $receipt_no=$d_r['receipt_no'];
            
            $order_mst_id=$d_r['order_mst_id'];
            $eq_uuc=$d_r['eq_uuc'];
            $approved_status=$d_r['approved_status'];

            $order_recv=$d_r['order_recv'];
            $location=$d_r['location'];
            $contidion_on_rept=$d_r['contidion_on_rept'];
            
            $customer_id=$d_r['customer_id'];
            
            
        } //echo $order_recv;
    ?>
   
    <table style="border:1px solid #ccc; width:800px;padding: 10px 10;">
        <tr>
            <td style="border-right:1px solid #ccc;padding: 10px 10;width:400px;text-align:left">
                <?php
                $add="SELECT cus_company_name,address from customer where cus_company_code='".$customer_id."'";
                $resa=mysqli_query($conn,$add);
                while($a_r=mysqli_fetch_array($resa)){
                    echo'&nbsp;';echo'<b>';echo $a_r['cus_company_name'];echo'</b>';echo'<br>';echo'&nbsp;';echo $a_r['address']; 
                }
                ?>
            </td>
            <td style="border-right:0px solid #ccc;padding: 10px 10;width:400px;text-align:left; vertical-align:top">
                <table cellspacing="0" cellpadding="0" width="100%" style="padding: 10px 10;border:0px solid #ccc;">
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Date of Receipt</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                            <?php 
                            echo date("j-M-Y", strtotime($order_recv));
                            echo "   TEMP"
                            ?>
                            
                        </td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Condition of Recp.</td>
                        <td style="border-right:0px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                        <?php echo $contidion_on_rept; ?></td>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Location</td>
                        <td style="border-right:0px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                        <?php echo $location; ?></td>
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
    <table style="border:1px solid #ccc; width:800px">
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Instrument Name </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_name'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Serial No</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_serial'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Model No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_model'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Identification No.</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_itentification_no'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Manufacturer </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_manufacturer'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Range</td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_range']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        <tr>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Work Instruction No. </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['work_instruction_no'];
                ?>
            </td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;Resolution in <?php echo $neta['eq_unit']; ?></td>
            <td style="border-right:1px solid #ccc;border-bottom:1px solid #ccc;padding: 10px 10;width:200px;text-align:left">&nbsp;
                <?php
                    echo $neta['eq_resolution']; echo '&nbsp;';echo $neta['eq_unit'];
                ?>
            </td>
        </tr>
        </table>
    <br>
    <?php
    $en = $conn->query("SELECT * FROM work_order_chd where id='".$_GET['id']."'");
    foreach($en->fetch_array() as $e =>$f){
	$environ[$e] = $f;
    }
    ?> 
   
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
	    <input type="hidden" name="user" value="<?php echo $_SESSION['login_id'] ?>">
	    <input type="hidden" name="reviewed_by" value="<?php echo $_SESSION['login_id'] ?>">
	    
	    <input type="hidden" name="order_mst_id" value="<?php echo $order_mst_id?>">
	    <input type="hidden" name="eq_uuc" value="<?php echo $eq_uuc?>">
	    
	    
	    
	    <div class="col-md-3">
	        <div class="form-group">
				<!--<label for="" class="control-label">Issue Date</label>-->
				<input class="form-control" type="hidden" name="issue_date" value="<?php echo $issue_date?>" >
			</div>
	    </div>
	    <div class="col-md-3">
	        <div class="form-group">
				<!--<label for="" class="control-label">Due Date</label> -->
				<input class="form-control" type="hidden" name="due_date" value="<?php echo $due_date ?>" >
			</div>
	    </div>
	    
	    <div class="col-md-3">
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
				    <option value="<?php echo $approved_status ?>"> <?php echo $approved_status ?></option>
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
		    $p="SELECT prefix from company_msts where Company_Code='100'"; //echo $p;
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
		    $cusC="SELECT count(id) as m from work_order_chd where approved_status='Approved' AND customer_id='".$meta['Company_Code']."'"; //echo $cusC;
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
            $pre=$pr.'/'.$month.'/'.$year.'/'.$meta['Company_Code'].'/'.'DIL'.'/'.$maxid1;  
            
		?>
		<input class="form-control" type="hidden" name="certificate" value="<?php echo $pre; ?>" readonly />
		</form>
		 <?php if( $app_status['approved_status'] == 'Approved'){}else{?>
		<div class="col-md-3">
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
					})
				}
			}
		})
	})
</script>