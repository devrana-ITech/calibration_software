<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $id = encryptor('decrypt',$id); //echo $id;
    //$q="SELECT * FROM work_order where id =$id"; echo $q;
    $user = $conn->query("SELECT * FROM offer_msts where id =$id" );
    //$user = $conn->query("SELECT * FROM work_order where id =$id" );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];
?>
<!--
<div class="col-12">
    <div class="card">
        <div class="card-body">
              Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
        </div>
    </div>
</div>
-->
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Offer Entry</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-wom">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	    <input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id']: '' ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    <!--
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Order No</label>
					<?php
					    //$d=date('dmY'); 
					    $order="SELECT order_no from work_order where delete_cd='Y'";
					    $order_res=mysqli_query($conn,$order);
					    while($order_row=mysqli_fetch_array($order_res)){
					        $on=$order_row['order_no'];
					    }
					    if(empty($on)){
					        $on=$d;
					    }else{
					       $on=$on+1; 
					    }
					?>
					<input type="text" class="form-control" name="order_no" value="<?php echo $on ?>" readonly>
				</div>
			</div>
			-->
			<?php
			    //$d=date('dmY'); 
			    $order="SELECT MAX(id) as m from offer_msts where delete_cd='Y'"; //echo $order;
			    $order_res=mysqli_query($conn,$order);
			    while($order_row=mysqli_fetch_array($order_res)){
			        $on=$order_row['m'];
			    }
			    if(empty($on)){
			        $on=$on+1; 
			    }else{
			       $on=$on+1; 
			    }
			?>
			<input type="hidden" class="form-control" name="offer_id" value="<?php echo $on ?>" readonly>
			<!--Receipt ID Creation -->
		        <?php
				    $d=date('dmY'); 
				    $p="SELECT prefix from company_msts where Company_Code='$com'"; //echo $p;
				    $p_res=mysqli_query($conn,$p);
				    while($p_row=mysqli_fetch_array($p_res)){
                        $pr=$p_row['prefix'];
				    }
				?>
				<?php 
				    $cus="SELECT count(id) as m from work_order_chd where customer_id='".$cid."'"; //echo $cus; 
				    //$cus="SELECT max(id) as m from work_order_chd where customer_id='".$_GET['cid']."'"; //echo $cus; 
				    $cus_res=mysqli_query($conn,$cus);
				    while($cus_row=mysqli_fetch_array($cus_res)){
                        $maxid=$cus_row['m'];
				    }
				    $maxid=$maxid+1;
				?>
				<?php
				    $date = date('d-m-Y'); //echo $date;
				    $month = date('m', strtotime($date));  
                    $year = date('Y', strtotime($date)); 
                    $pre=$pr.'/'.$month.'/'. $year.'/'; 
                    // $pre=$pr.'/'.$month.'/'. $year.'/'.$id;  ORIGINAL
				?>
			<input class="form-control" type="hidden" name="receipt_no" value="<?php echo $pre; ?>" readonly />
		    <!--End of Receipt ID Creation -->
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Customer ID</label>
					<select id="account_id" name="customer_id" class="from-control form-control-border select2" required>
					    <option value="" disabled selected></option>
					    <?php
					        $cus="SELECT cus_company_code,cus_company_name,id from customer";
					        $cus_res=mysqli_query($conn,$cus);
					        while($cus_row=mysqli_fetch_array($cus_res)):
					    ?>
                        
                        <option value="<?= $cus_row['cus_company_code'] ?>"><?= $cus_row['cus_company_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
					
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_customer"><i class="fa fa-plus"></i>Customer Entry</a></label>
				</div>
			</div>
			<script>
                 $('#create_customer').click(function(){
                    uni_modal('Create Customer','create_customer_modal.php')
                  })
            </script>
            <!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Customer ID</label>
					<input class="form-control" name="customer_id" list="customer_id1" id="customer_id_1" value="<?php echo $meta['customer_id'] ?>" required/> 
					<datalist id="customer_id1">
					    <?php
					        $cus="SELECT cus_company_code,cus_company_name,id from customer";
					        $cus_res=mysqli_query($conn,$cus);
					        while($cus_row=mysqli_fetch_array($cus_res)){
					    ?>
					   <option data-id="<?php echo $cus_row['cus_company_code'] ?>" value="<?php echo $cus_row['cus_company_name'] ?>">
					   <?php } ?>
					 </datalist>
                    <input type="hidden" id="selectedId" name="customer_id">
                    
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_customer"><i class="fa fa-plus"></i>Customer Entry</a></label>
				</div>
			</div>
			<script>
                 $('#create_customer').click(function(){
                    uni_modal('Create Customer','create_customer_modal.php')
                  })
            </script>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Offer Receive</label>
					<!--<input type="text" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv'] : '' ?>">-->
					<input type="date" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv']  : date('Y-m-d');  '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Issue Date</label>
					<input type="date" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : date('Y-m-d'); ?>">
				</div>
			</div>
			<!-- john
			<div class="col-md-3">
                <div class="form-group">
                <label for="" class="control-label">Issue Date</label>
                <input type="date" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : date('Y-m-d'); ?>">
                </div>
            </div>
			 john
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Reco. Due Date</label>
					<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date']  : date('Y-m-d');  '' ?>">
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Reco. Due Date</label> 
					<?php
					    $now = date('Y-m-d', time());
                        $nextY = date('Y-m-d', strtotime($now .'+1 years')); 
					?>
					<input type="date" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date']  : $nextY;  '' ?>">
				</div>
			</div>
			<!--
			<div class="col-md-9">
				<div class="form-group">
					<label for="" class="control-label">Address</label>
					<select class="form-control"  id="adr" value="<?php echo $meta['address'] ?>" required/> 
					</select>
				</div>
			</div>
			
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_address"><i class="fa fa-plus"></i>Address Entry</a></label>
				</div>
			</div>
			-->
			
			<?php if (empty($id)) {?>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Offer Letter Header</label>
					<textarea name="offer_header" id=""  cols="10" rows="10" class="summernote form-control" style="height:50px">We take this opportunity to thank you for interest of taking Calibration services from Dysin International Ltd. as your service provider for machine 
                        Calibration. We are pleased to offer you our price proposal herewith and thanks for your kind considerations to use our facilities for Calibration.
						<?php //echo isset($meta['offer_header']) ? $meta['offer_header'] : '' ?>
					</textarea>
				</div>
			</div>
			<?php }else{ ?>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Offer Letter Header</label>
					<textarea name="offer_header" id=""  cols="10" rows="10" class="summernote form-control" style="height:50px">
						<?php echo isset($meta['offer_header']) ? $meta['offer_header'] : '' ?>
					</textarea>
				</div>
			</div>
			<?php } ?>
			<?php if (empty($id)) {?>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Offer Letter Footer</label>
					<textarea name="offer_footer" id="" cols="10" rows="10" class="summernote form-control" style="height:50px">
					<b>Feature Services: </b>
                        <ul>
                        <li>Our Laboratory Follows ISO/IEC 17025: 2017 Standards & We Are Accredited From Bangladesh Accreditation Board (BAB)
                        <li>We Are Accredited For Thermal, Mechanical, Electro-technical & Flow Parameters.
                        <li>For In-house Equipment Calibration, DYSIN Shall Give Pick & Drop Service.
                        <li>Regular Re-cal Notice Will Be Sent One Month In Advance With Respect To Due Date Of Calibration.
                        </li>
                        </ul>
                        <b>The Above Prices Are Quoted As Per The Following Commercial Terms:</b>
                        
                        <ul>
                        <li>Payment : 50% Advance Before Calibration & 50 % After Report Delivery By  Account Payee Check (A/C Payee Cheque / On Line Banking In Favor Of " Dysin International Ltd.")
                        <li>Price : The Rates Are Indicated Only For Calibration. For Repair / Servicing, It Will Be Charged/rated Extra. 
                        <li>The Offer Price Is Submitted As Per Customer Requirements. Final Invoice Will Be Provided As Per CRF (Calibration Request Form)
                        <li>This Offer Is Given Only For Three Points Calibration.
                        <li>Validity : This Offer Is Valid For 30 Days.
                        <li>This Price Offer Is Excluded AIT. AIT Will Be Added With The  Final Invoice As Per Government Policy.
                        <li>Delivery :</li>
                        </ul>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(a) Immediately After Received Of Work Order & Payment.<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(b) Calibration Certificates Will Be Provided After Seven Working Days From The Date Of Job Completion.<br><br>
                        Please Confirm Your Acceptance.
					</textarea>
				</div>
			</div>
			<?php }else{ ?>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Offer Letter Footer</label>
					<textarea name="offer_footer" id="" cols="10" rows="10" class="summernote form-control" style="height:50px">
						<?php echo isset($meta['offer_footer']) ? $meta['offer_footer'] : '' ?>
					</textarea>
				</div>
			</div>
			<?php } ?>
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-wom">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_offer'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<script>
  const input = document.getElementById('customer_id_1');
  const hiddenInput = document.getElementById('selectedId');
  const datalist = document.getElementById('customer_id1');

  input.addEventListener('input', function() {
    const selectedOption = Array.from(datalist.options).find(option => option.value === input.value);
    if (selectedOption) {
      hiddenInput.value = selectedOption.getAttribute('data-id');
    }
  });
</script>
<script type="text/javascript">
        $(document).ready(function(){
                $("#customer_id"). autocomplete({
                        source: 'eq_uuc.php',
                        minLength: 0,
                });
        });
</script>


<script>
    $(document).ready(function() {
    $('#customer_id_1').on('change', function() {
    var customer_id = this.value;
    $.ajax({
    url: "fetch_address_by_com_id.php",
    type: "POST",
    data: {
    customer_id: customer_id
    },
    cache: false,
    success: function(result){
    $("#adr").html(result);
    }
    });
    });
    });
</script>
<!--    
     $(document).ready(function() {
    $('#customer_id').on('change', function() {
    var customer_id = this.value;
    $.ajax({
    url: "fetch_industry_id_by_com_id.php",
    type: "POST",
    data: {
    customer_id: customer_id
    },
    cache: false,
    success: function(result){
    $("#industry_id").html(result);
    }
    });
    });
    });
</script>
-->
<script>
	function displayImg(input,_this) {
	    if (input.files && input.files.length > 0) {
	        for(let i = 0; i < input.files.length; i++){
	            let reader = new FileReader();
    	        reader.onload = function (e) {
    	            let imgElement = document.createElement('img');
    	            imgElement.setAttribute("class", "img-fluid img-thumbnail circularImage");
    	            imgElement.setAttribute("src", e.target.result);
    	            $("#imageWrapper").append(imgElement);
    	        	//$('#cimg').attr('src', e.target.result);
    	        }
    	        reader.readAsDataURL(input.files[i]);
	        }
	        
	    }
	}
</script>

<script>
	$('#manage-wom').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_offer',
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
						location.href = 'welcome.php?page=list_of_offer'
					},50)
				}
			}
		})
	})
</script>