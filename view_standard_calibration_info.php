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
              <b>Instrument Name: <?php echo $meta['eq_name'];?> : <?php echo $_GET['eqid'];?> </b>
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
                      <th scope="col">Download</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from std_cal_msts where eq_id='".$_GET['eqid']."'"; echo $q;
					    //$qry = $conn->query("SELECT * from std_cal_msts where customer_id='".$_GET['id']."' order by id DESC");
					    $qry = $conn->query("SELECT * from std_cal_msts where eq_id='".$_GET['eqid']."' order by year DESC");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo ucwords($row['year']) ?></td>
                      <td><?php echo ucwords($row['issue_date']) ?></td>
                      <td><?php echo ucwords($row['issued_to']) ?></td>
                      <td><a href="<?php echo $baseref;?>uploads/<?php echo $row['path'] ?>"><i><font color="blue">Download</font></i></td>
                      <!--<td><a class="delete_std_cal_info" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a></td>-->
                      <td class="text-center" style="color:blue">
                          <a href="./welcome.php?page=calibration_reading_standard&id=<?php echo $row['id']?>&cusID=<?php echo $_GET['cid']; ?>&eqid=<?php echo $_GET['eqid']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>&r=c" data-id="<?php echo $row['id'] ?>">Std. Calibration Reading</a>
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