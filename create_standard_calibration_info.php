<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    //$q="SELECT * FROM customer where cus_company_code ='".$_GET['id']."'"; echo $q;
    $user = $conn->query("SELECT * FROM equipment where eq_id  =".$_GET['eqid'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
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
    <div class="card">
        <div class="card-body">
              <b>Instrument Name: <?php echo $meta['eq_name'];?> : <?php echo $meta['eq_itentification_no'];?> </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-std-cal-info">
		<!--    
		<input type="text" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
        -->
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<!--<input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo $_GET['id'] ?>" >-->
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<!--<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
		    <!--
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service ID</label>
					<SELECT class="form-control" name="service_id" id="service_id">
					    <option>Select Any</option>
					<?php
					    
					    $service="SELECT woc.service_id, s.service_name from work_order_chd as woc, service as s 
					    where 
					    s.id=woc.service_id AND
					    s.delete_cd='Y' order by s.id DESC"; //echo $service;
					    $service_res=mysqli_query($conn,$service);
					    while($service_row=mysqli_fetch_array($service_res)){
					        //$sid=$service_row['id'];
					        //$sname=$service_row['service_name'];
					?>
					    <option value="<?php echo $service_row['service_id'] ?>"><?php echo $service_row['service_id'] ?> : <?php echo $service_row['service_name'] ?></option>
					<?php } ?>
					</SELECT>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Issued to</label>
					<input type="text" id="issued_to" class="form-control" name="issued_to" value="<?php echo $_SESSION['company_name']; ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Address</label>
					<input type="text" id="address" class="form-control" name="address" value="<?php echo $_SESSION['Company_Address']; ?>">
				</div>
			</div>
			-->
			<input type="hidden" id="address" class="form-control" name="address" value="<?php echo $_SESSION['Company_Address']; ?>">
			<input type="hidden" id="issued_to" class="form-control" name="issued_to" value="<?php echo $_SESSION['company_name']; ?>">
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Issue Date</label>
					<!--<select id="issue_date" class="form-control" name="issue_date"></select>-->
					<input type="date" id="issue_date" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : date('Y-m-d'); ?>">
				</div>
			</div>
			
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Next Calibration Date</label>
					<?php
					    $now = date('Y-m-d', time());
                        $nextY = date('Y-m-d', strtotime($now .'+1 years')); 
					?>
					<input type="date" id="RecommendedDateforNextCalibration" class="form-control" name="RecommendedDateforNextCalibration" value="<?php echo isset($meta['RecommendedDateforNextCalibration']) ? $meta['RecommendedDateforNextCalibration']  : $nextY;  '' ?>">
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Instrument ID</label>
					<input type="text" id="eq_id" class="form-control" name="eq_id" value="<?php echo $meta['eq_id']; ?>">
				</div>
			</div>
			-->
			<input type="hidden" id="eq_id" class="form-control" name="eq_id" value="<?php echo $_GET['id'] ?>">
			
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Used Standard Instrument</label>
					<SELECT class="form-control" name="uuc_e_id" id="uuc_e_id">
					    <option>Select Any</option>
					<?php
					    //$d=date('dmY');$d1=$d.'001' ;//echo $d1;
					    $instrument1="SELECT eq_id,eq_name from equipment where delete_cd='Y' AND eq_type='UUC' order by id DESC"; //echo $service;
					    $instrument1_res=mysqli_query($conn,$instrument1);
					    while($instrument1_row=mysqli_fetch_array($instrument1_res)){
					?>
					    <option value="<?php echo $instrument1_row['eq_id'] ?>"><?php echo $instrument1_row['eq_id'] ?> : <?php echo $instrument1_row['eq_name'] ?></option>
					<?php } ?>
					</SELECT>
				</div>
			</div>
			-->
			
			<input type="hidden" id="eq_model" class="form-control" name="eq_model" value="<?php echo $meta['eq_model']; ?>">
			<input type="hidden" id="eq_serial" class="form-control" name="eq_serial" value="<?php echo $meta['eq_serial']; ?>">
			<input type="hidden" id="contidion_on_rept" class="form-control" name="contidion_on_rept" value="<?php echo $meta['contidion_on_rept']; ?>">
			<input type="hidden" id="humidity" class="form-control" name="humidity" value="<?php echo $meta['humidity']; ?>">
			<input type="hidden" id="temperature" class="form-control" name="temperature" value="<?php echo $meta['temperature']; ?>">
			
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Model</label>
					<select id="eq_model" class="form-control" name="eq_model"></select>
					<input type="text" id="eq_model" class="form-control" name="eq_model" value="<?php echo $meta['eq_model']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Serial</label>
					<!--<select id="eq_serial" class="form-control" name="eq_serial"></select>
					<input type="text" id="eq_serial" class="form-control" name="eq_serial" value="<?php echo $meta['eq_serial']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Range</label>
					<select id="eq_range" class="form-control" name="eq_range"></select>
					<input type="text" id="eq_range" class="form-control" name="eq_range" value="<?php echo $meta['eq_range']; ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Condition</label>
					<input type="text" id="contidion_on_rept" class="form-control" name="contidion_on_rept" value="<?php echo $meta['contidion_on_rept']; ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Humidity</label>
					<select id="humidity" class="form-control" name="humidity"></select>
					<input type="text" id="humidity" class="form-control" name="humidity" value="<?php echo $meta['humidity']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Temperature</label>
					<select id="temperature" class="form-control" name="temperature"></select>
					<input type="text" id="temperature" class="form-control" name="temperature" value="<?php echo $meta['temperature']; ?>">
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Location</label>
					<input type="text" id="location" class="form-control" name="location" value="<?php echo $meta['location']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Support Instrument</label>
					<input type="text" id="support_instrument" class="form-control" name="support_instrument" value="<?php echo $meta['support_instrument']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Support Instrument Model</label>
					<input type="text" id="support_instrument_model" class="form-control" name="support_instrument_model" value="<?php echo $meta['support_instrument_model']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Support Instrument Serial</label>
					<input type="text" id="support_instrument_serial" class="form-control" name="support_instrument_serial" value="<?php echo $meta['support_instrument_serial']; ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Methology Used</label>
					<input type="text" id="methology_used" class="form-control" name="methology_used" value="<?php echo $meta['methology_used']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Receipt Date</label>
					<input type="date" id="date_receipt" class="form-control" name="date_receipt" value="<?php echo $meta['date_receipt']; ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Calibration Date</label>
					<input type="date" id="date_calibration" class="form-control" name="date_calibration" value="<?php echo $meta['date_calibration']; ?>">
				</div>
			</div>
			
			<!--	
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Provided By</label>
					<select id="provided_by" class="form-control" name="provided_by"></select>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Provided By (Mobile) </label>
					<select id="provided_by_mobile" class="form-control" name="provided_by_mobile"></select> 
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Equipment </label>
					<select id="eq_standard" class="form-control" name="eq_standard"></select> 
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">calibrated By </label>
					<select id="calibrated_by" class="form-control" name="calibrated_by"></select> 
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Reviewed By</label>
					<select id="reviewed_by" class="form-control" name="reviewed_by"></select> 
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Approved By</label>
					<select id="approved_by" class="form-control" name="approved_by"></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Trial Reapeat</label>
					<select id="trial_repeat" class="form-control" name="trial_repeat"></select>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Approve Status</label>
					<select id="approved_status" class="form-control" name="approved_status"></select>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Work Status</label>
					<select id="work_status" class="form-control" name="work_status"></select>
				</div>
			</div>
			
			
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Environmental Details</label>
					<select id="environmental_details" class="form-control" name="environmental_details"></select>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Relative Humidity</label>
					<select id="relative_humidituy" class="form-control" name="relative_humidituy"></select>
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Certificate No</label>
					<input type="text" class="form-control" name="certificate_no" value="<?php echo isset($meta['certificate_no']) ? $meta['certificate_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Year</label>
					<SELECT class="form-control" name="year" >
					    <option>Select Year</option>
					    <option selected Value="2025">2025</option>
					    <option Value="2024">2024</option>
					    <option Value="2023">2023</option>
					    <option Value="2022">2022</option>
				        <option Value="2021">2021</option>
				        <option Value="2020">2020</option>
				    </SELECT>
				</div>
			</div>
			<div class="col-md-3"> 
    			<div class="form-group">
    				<label for="" class="control-label">Image</label>
    				<div class="custom-file">
                      <input type="file" class="custom-file-input" id="customFile" name="path" onchange="displayImg(this,$(this))">
                      <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
    			</div>
    		</div>
    		<div class="col-md-3"> 
    			<div class="form-group d-flex justify-content-center align-items-center">
    				<img src="<?php echo isset($path) ? 'uploads/'.$path :'' ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
    			</div>
		    </div>
		    <div class="col-md-12">
    		<div class="form-group">
    			<label for="" class="control-label">Standard Used Detail</label>
    			<input type="text" class="form-control" name="standard_used_details" value="<?php echo isset($meta['standard_used_details']) ? $meta['standard_used_details'] : '' ?>">
    		</div>
    	</div>
    	
    	<div class="col-md-12">
    		<div class="form-group">
    			<label for="" class="control-label">Standard Traceability</label>
    			<input type="text" class="form-control" name="standard_traceability" value="<?php echo isset($meta['standard_traceability']) ? $meta['standard_traceability'] : '' ?>">
    		</div>
    	</div>
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-std-cal-info">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_standard_calibration'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		    <div class="row">
		        <table class="table table-success table-striped">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Year</th>
                      <th scope="col">Issue Date</th>
                      <th scope="col">Issued To</th>
                      <!--<th scope="col">Condition</th>-->
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from std_cal_msts where eq_id='".$_GET['eqid']."'"; echo $q;
					    //$qry = $conn->query("SELECT * from std_cal_msts where customer_id='".$_GET['id']."' order by id DESC");
					    $qry = $conn->query("SELECT * from std_cal_msts where eq_id='".$_GET['id']."'");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo ucwords($row['id']) ?> | <?php echo ucwords($row['year']) ?></td>
                      <td><?php echo ucwords($row['issue_date']) ?></td>
                      <td><?php echo ucwords($row['issued_to']) ?></td>
                      <!--<td><?php echo ucwords($row['contidion_on_rept']) ?></td>-->
                      <!--<td><a class="delete_std_cal_info" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a></td>-->
                      <td class="text-center" style="color:blue">
                          <a href="./welcome.php?page=calibration_reading_standardCOPY&id=<?php echo $row['id']?>&cusID=<?php echo $_GET['cid']; ?>&eqid=<?php echo $_GET['id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Std. Calibration Reading</a>
					    <!--	
						<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
	                      Action
	                    </button>
	                    <div class="dropdown-menu" style="">
	                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_reading_standard&id=<?php echo $row['id']?>&cusID=<?php echo $_GET['cid']; ?>&eqid=<?php echo $_GET['eqid']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Std. Calibration Reading</a>
	                      <div class="dropdown-divider"></div>
	                      <a class="dropdown-item view_customer" href="./welcome.php?page=calibration_report&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>&service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Calibration Report</a>
	                      <div class="dropdown-divider"></div>
	                      <a class="dropdown-item delete_std_cal_info" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
	                    </div>
	                    -->
					</td>
                    </tr>
                    <?php endwhile ?>
                   </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>
    <script>
    function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
    
    $(document).ready(function() {
    $('#eq_id').on('change', function() {
    var eq_id = this.value;
    $.ajax({
    url: "fetch_model_by_eq_id.php",
    type: "POST",
    data: {
    eq_id: eq_id
    },
    cache: false,
    success: function(result){
    $("#eq_model").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#eq_id').on('change', function() {
    var eq_id = this.value;
    $.ajax({
    url: "fetch_serial_by_eq_id.php",
    type: "POST",
    data: {
    eq_id: eq_id
    },
    cache: false,
    success: function(result){
    $("#eq_serial").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#eq_id').on('change', function() {
    var eq_id = this.value;
    $.ajax({
    url: "fetch_range_by_eq_id.php",
    type: "POST",
    data: {
    eq_id: eq_id
    },
    cache: false,
    success: function(result){
    $("#eq_range").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#eq_id').on('change', function() {
    var eq_id = this.value;
    $.ajax({
    url: "fetch_humidity_by_eq_id.php",
    type: "POST",
    data: {
    eq_id: eq_id
    },
    cache: false,
    success: function(result){
    $("#humidity").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#eq_id').on('change', function() {
    var eq_id = this.value;
    $.ajax({
    url: "fetch_temperature_by_eq_id.php",
    type: "POST",
    data: {
    eq_id: eq_id
    },
    cache: false,
    success: function(result){
    $("#temperature").html(result);
    }
    });
    });
    });
    
    
    
    
    
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_issueDate_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#issue_date").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_dueDate_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#due_date").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_provideBy_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#provided_by").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_provideByMobile_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#provided_by_mobile").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_eqStd_by_serviceId.php",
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
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_calibratedBy_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#calibrated_by").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_reviewed_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#reviewed_by").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_approved_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#approved_by").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_trialRepeat_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#trial_repeat").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_approvedStatus_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#approved_status").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_workStatus_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#work_status").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_conditionRepeat_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#contidion_on_rept").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_environmentalDetails_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#environmental_details").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_relative_humidituy_by_serviceId.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#relative_humidituy").html(result);
    }
    });
    });
    });
    
    
    </script>
    <script>
	$('#manage-std-cal-info').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_std_cal_info',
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
						//location.href = 'welcome.php?page=list_of_equipments'
						location.reload()
					},750)
				}
			}
		})
	})
	</script>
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
	    /*if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }*/
	}
</script>

<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<script>
$(document).ready(function(){
		$('#list').dataTable()
	$('.view_date').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Date Details","view_date.php?id="+$(this).attr('data-id'))
	})
	$('.delete_std_cal_info').click(function(){
	_conf("Are you sure to delete this Standard Info?","delete_std_cal_info",[$(this).attr('data-id')])
	})
	})
	function delete_equipment($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_std_cal_info',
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