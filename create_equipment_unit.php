<?php 
include('config/db.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM eq_unit where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$company=$_SESSION['company_name'];
$ccode=$_SESSION['company_session'];
$d=date("Y-m-d");
$t=date("Y-m-d h:i:s"); //echo $t;
?>

<div class="container-fluid">
	<div id="msg"></div>	
	<form action="" id="manage-eq-unit">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<div class="row">
	    <!--
		<div class="col-md-4">
			<div class="form-group">
				<?php $ip=$_SERVER['REMOTE_ADDR']; ?>
				<?php $t=date("F d, Y h:i:s A"); ?>
				<?php
				    $d=date('dmY'); 
				    $di="SELECT DeptId from department where delete_cd='Y'";
				    $di_res=mysqli_query($conn,$di);
				    while($di_row=mysqli_fetch_array($di_res)){
				        $deptId=$di_row['DeptId'];
				    }
				    if(empty($deptId)){
				        $deptId=1;
				    }else{
				       $deptId=$deptId+1; 
				    }
				?>
				<label for="name">Department Id</label>
				<input type="text" name="DeptId" id="DeptId" class="form-control" value="<?php echo $deptId ?>" readonly>
				
			</div>
		</div>
		-->
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php $t=date("Y-m-d h:i:s"); echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="col-md-6">
			<div class="form-group">
				<label for="name">Parameter Name</label>
				<?php if(isset($meta['id'])!= ''){ ?>
            		<input type="text" value="<?php echo $meta['service_id']; ?>" name="service_id" class="form-control" >
            	<?php } else{?>
            	<SELECT name="service_id" id="service_id" class="form-control" value="<?php echo isset($meta['service_id']) ? $meta['service_id']: '' ?>" required>
            	    
            	<?php
            	    $sn="SELECT id, service_name from service order by id ASC";
            	    $sn_res=mysqli_query($conn,$sn);
            	    while($sn_row=mysqli_fetch_array($sn_res)){
            	?>
            	<option value="<?php echo $sn_row['id']?>"><?php echo $sn_row['id']?> : <?php echo $sn_row['service_name']?>
            	<?php }} ?>
            	</SELECT>
            	<!--
				<SELECT name="parameter" id="parameter" class="form-control" value="<?php echo isset($meta['parameter']) ? $meta['parameter']: '' ?>" required>
				    <option>Select Name</option>
				    <option value="Temperature">Temperature</option>
				    <option value="Temperature & RH">Temperature & RH</option>
				    <option value="Thermo-Hygrometer">Thermo-Hygrometer</option>
				    <option value="Lux Meter">Lux Meter</option>
				    <option value="Time (Stopwatch, Counter & Timer)">Time (Stopwatch, Counter & Timer)</option>
				    <option value="Pressure">Pressure</option>
				    <option value="Angle">Angle</option>
				    <option value="Sound">Sound</option>
				    <option value="Force">Force</option>
				    <option value="Irradiance">Irradiance</option>
				    <option value="Thickness Gauge">Thickness Gauge</option>
				    <option value="Micrometer">Micrometer</option>
				    <option value="Vernier Caliper">Vernier Caliper</option>
				    <option value="Length (Steel Scale & Measuring Tape)">Length (Steel Scale & Measuring Tape)</option>
				    <option value="Electronic Balance/ Weight Scale">Electronic Balance/ Weight Scale</option>
				    <option value="Mass">Mass</option>
				    <option value="RPM">RPM</option>
				    <option value="Volume">Volume</option>
				    <option value="Micropipette">Micropipette</option>
				    <option value="DC Current">DC Current</option>
				    <option value="Frequency">Frequency</option>
				    <option value="DC Voltage">DC Voltage</option>
				    <option value="Resistance">Resistance</option>
				    <option value="Velocity">Velocity</option>
				    <option value="Flow (Liquid, Gas & Steam)">Flow (Liquid, Gas & Steam)</option>
				    <option value="AC Voltage">AC Voltage</option>
				    <option value="PH">PH</option>
				    <option value="Conductivity ">Conductivity </option>
				    <option value="ORP">ORP</option>
				    <option value="Metal Detector">Metal Detector</option>
				    <option value="Needle detector">Needle detector</option>
				    <option value="Hand Held Metal Detector">Hand Held Metal Detector</option>
				    <option value="Do/ Zero Oxygen Meter">Do</option>
				    <option value="Do/ Zero Oxygen Meter">Zero Oxygen Meter</option>
				</SELECT>
				-->
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label for="name">Unit Name</label>
				<?php if(isset($meta['id'])!= ''){ ?>
            		<input type="text" value="<?php echo $meta['eq_unit_name']; ?>" name="eq_unit_name" class="form-control" >
            	<?php } else{?>
				<SELECT name="eq_unit_name" id="eq_unit_name" class="form-control" value="<?php echo isset($meta['parameter']) ? $meta['parameter']: '' ?>" required>
				    <option>Select Name</option>
				    <option value="°C">°C</option>
				    <option value="%RH">%RH</option>
				    <option value="Lux">Lux</option>
				    <option value="sec">sec</option>
				    <option value="bar">bar</option>
				    <option value="PSI">PSI</option>
				    <option value="kg/cm2">kg/cm2</option>
				    <option value="Pa">Pa</option>
				    <option value="kPa">kPa</option>
				    <option value="hPa">hPa</option>
				    <option value="mmH20">mmH20</option>
				    <option value="inHG">inHG</option>
				    <option value="mmHg">mmHg</option>
				    <option value="mbar">mbar</option>
				    <option value="MPa">MPa</option>
				    <option value="atm">atm</option>
				    <option value="°">°</option>
				    <option value="minutes of arc">minutes of arc</option>
				    <option value="dB">dB</option>
				    <option value="N">N</option>
				    <option value="KN">KN</option>
				    <option value="KG">KG</option>
				    <option value="kgf">kgf</option>
				    <option value="w/m2">w/m2</option>
				    <option value="mm">mm</option>
				    <option value="inch">inch</option>
				    <option value="g">g</option>
				    <option value="Kg">Kg</option>
				    <option value="RPM">RPM</option>
				    <option value="µl">µl</option>
				    <option value="ml">ml</option>
				    <option value="mA">mA</option>
				    <option value="HZ">HZ</option>
				    <option value="VDC">VDC</option>
				    <option value="Ω">Ω</option>
				    <option value="m/s">m/s</option>
				    <option value="l/h">l/h</option>
				    <option value="m3/hr">m3/hr</option>
				    <option value="l/s">l/s</option>
				    <option value="USGPM">USGPM</option>
				    
				    <option value="VAC">VAC</option>
				    <option value="pH">pH</option>
				    <option value="ms/cm2">ms/cm2</option>
				    <option value="µs/cm2">µs/cm2</option>
				    <option value="mV">mV</option>
				    <option value="Detected">Detected</option>
				    <option value="Not Detected">Not Detected</option>
				    
				    <option value="mg/l">mg/l</option>
				    <option value="mg">mg</option>
				    <option value="l">l</option>
				    <option value="V">V</option>
				</SELECT>
				<?php } ?>
			</div>
		</div>
		<!--
		<input type="hidden" name="Company" id="Company" class="form-control" value="<?php echo isset($company) ? $company: '' ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo isset($ccode) ? $ccode: '' ?>">
		
		<div class="col-md-3">
			<div class="form-group">
				<label for="email">Company</label>
				<input type="text" name="Company" id="Company" class="form-control" value="<?php echo isset($company) ? $company: '' ?>" disabled>
				
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="email">Company code</label>
				<input type="text" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo isset($ccode) ? $ccode: '' ?>" disabled>
				<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo isset($ccode) ? $ccode: '' ?>">
			</div>
		</div>
		-->
		
				
	</div>
	</form>
<div class="col-md-12">
	<div class="card-footer border-top border-info">
		<div class="d-flex w-100 justify-content-center align-items-center">
			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="manage-eq-unit" value="Save">
			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_eq_unit'">Cancel</button>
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
$('#manage-eq-unit').submit(function(e){
		e.preventDefault();
		start_load()
		$.ajax({
			url:'ajax.php?action=save_equipment_unit',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp ==1){
					alert_toast("Data successfully saved",'success')
					setTimeout(function(){
						//location.reload()
						location.replace('welcome.php?page=list_of_eq_unit')
					},500)
				}
			}
		})
	})
</script>
