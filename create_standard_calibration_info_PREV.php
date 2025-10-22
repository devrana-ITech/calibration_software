<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    //$q="SELECT * FROM customer where cus_company_code ='".$_GET['id']."'"; echo $q;
    $user = $conn->query("SELECT * FROM customer where cus_company_code =".$_GET['id'] );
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
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-std-cal-info">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<!--<input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo $_GET['id'] ?>" >-->
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<!--<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service ID</label>
					<SELECT class="form-control" name="service_id" id="service_id">
					    <option>Select Any</option>
					<?php
					    //$d=date('dmY');$d1=$d.'001' ;//echo $d1;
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
					<label for="" class="control-label">Issue Date</label>
					<select id="issue_date" class="form-control" name="issue_date"></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Due Date</label>
					<select id="due_date" class="form-control" name="due_date"></select>
				</div>
			</div>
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
					<label for="" class="control-label">Condition</label>
					<select id="contidion_on_rept" class="form-control" name="contidion_on_rept"></select>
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
			
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Certificate No</label>
					<input type="text" class="form-control" name="certificate_no" value="<?php echo isset($meta['certificate_no']) ? $meta['certificate_no'] : '' ?>">
				</div>
			</div>
			
			<div class="form-group">
				<label for="" class="control-label">Image</label>
				<div class="custom-file">
                  <input type="file" class="custom-file-input" id="customFile" name="path" onchange="displayImg(this,$(this))">
                  <label class="custom-file-label" for="customFile">Choose file</label>
                </div>
			</div>
			<div class="form-group d-flex justify-content-center align-items-center">
				<img src="<?php echo isset($path) ? 'uploads/'.$path :'' ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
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
                      <th scope="col">Service No</th>
                      <th scope="col">Issue Date</th>
                      <th scope="col">Due Date</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from equipment where customer_id='".$_GET['id']."' order by id DESC"; echo $q;
					    //$qry = $conn->query("SELECT * from std_cal_msts where customer_id='".$_GET['id']."' order by id DESC");
					    $qry = $conn->query("SELECT * from std_cal_msts order by id DESC");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo ucwords($row['service_id']) ?></td>
                      <td><?php echo ucwords($row['issue_date']) ?></td>
                      <td><?php echo ucwords($row['due_date']) ?></td>
                      <td><a class="delete_std_cal_info" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a></td>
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