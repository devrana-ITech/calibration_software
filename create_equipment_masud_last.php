<?php include('config/db.php') ?>
<?php

if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM equipment where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>


<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-eq">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<!--<input type="hidden" name="customer_id" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<!--<input type="hidden" name="customer_id" id="Company_Code" class="form-control" value="<?php // echo isset($_SESSION['Company_Code']) ? htmlspecialchars($_SESSION['Company_Code']) : ''; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
		    <!--
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Instrument ID</label>
					<?php
					    $d=date('dmY'); 
					    $order="SELECT eq_id from equipment where delete_cd='Y'"; //echo $order;
					    $order_res=mysqli_query($conn,$order);
					    while($order_row=mysqli_fetch_array($order_res)){
					        $on=$order_row['eq_id'];
					    }
					    if(empty($on)){
					        $on=$d;
					    }else{
					       $on=$on+1; 
					    }
					?>
					<?php
					    if(isset($_GET['id'])){
					?>
					    <input type="text" class="form-control" name="eq_id" value="<?php echo $meta['eq_id'] ?>" readonly>
					    <?php }else{ ?>
					    <input type="text" class="form-control" name="eq_id" value="<?php echo $on ?>" readonly>
					    <?php } ?>
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Identification Number</label>
					<input type="text" class="form-control" name="eq_itentification_no" value="<?php echo isset($meta['eq_itentification_no']) ? $meta['eq_itentification_no'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Name</label>
					<input type="text" class="form-control" name="eq_name" value="<?php echo isset($meta['eq_name']) ? $meta['eq_name'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Origin</label>
					<input type="text" class="form-control" name="eq_origin" value="<?php echo isset($meta['eq_origin']) ? $meta['eq_origin'] : '' ?>">
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Price</label>
					<input type="text" class="form-control" name="eq_price" value="<?php echo isset($meta['eq_price']) ? $meta['eq_price'] : '' ?>">
				</div>
			</div>
			-->
			<input type="hidden" class="form-control" name="eq_type" value="Standard">
			<!--
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Type</label>
					<input type="text" class="form-control" name="eq_type" value="Standard">
					
					<?php
					    if(isset($_GET['id'])){
					?>
					<?php }else{ ?>
					<SELECT class="form-control" name="eq_type" >
					    <option>Select Type</option>
					    <option value="UUC">UUC</option>
					    <option value="Standard">Standard</option>
					</SELECT>
					<?php } ?>
					
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Manufacturer</label>
					<input type="text" class="form-control" name="eq_manufacturer" value="<?php echo isset($meta['eq_manufacturer']) ? $meta['eq_manufacturer'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Model</label>
					<input type="text" class="form-control" name="eq_model" value="<?php echo isset($meta['eq_model']) ? $meta['eq_model'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Serial</label>
					<input type="text" class="form-control" name="eq_serial" value="<?php echo isset($meta['eq_serial']) ? $meta['eq_serial'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Name</label>
					<input type="text" class="form-control" name="eq_standard_name" value="<?php echo isset($meta['eq_standard_name']) ? $meta['eq_standard_name'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Range</label>
					<input type="text" class="form-control" name="eq_range" value="<?php echo isset($meta['eq_range']) ? $meta['eq_range'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Resolution</label>
					<input type="text" class="form-control" name="eq_resolution" value="<?php echo isset($meta['eq_resolution']) ? $meta['eq_resolution'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Unit</label>
					<SELECT type="text" class="form-control" name="eq_unit" value="<?php echo isset($meta['eq_unit']) ? $meta['eq_unit'] : '' ?>">
					    <?php if(isset($meta['id'])!= ''){ ?>
                		<option value="<?php echo $meta['eq_unit']; ?>" ><?php echo $meta['eq_unit']; ?></option>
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
				</div>
			</div>
			<!--<div class="col-md-3">-->
			<!--	<div class="form-group">-->
			<!--		<label for="" class="control-label">Company Code</label>-->
			<!--			<input type="text" name="Company_Code" id="Company_Code" class="form-control" value="<?php // echo isset($_SESSION['Company_Code']) ? htmlspecialchars($_SESSION['Company_Code']) : ''; ?>" >-->
			<!--	</div>-->
			<!--</div>-->
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Temparature</label>
					<input type="text" class="form-control" name="eq_temparature" value="<?php echo isset($meta['eq_temparature']) ? $meta['eq_temparature'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Relative Humidity</label>
					<input type="text" class="form-control" name="eq_relative_humidity" value="<?php echo isset($meta['eq_relative_humidity']) ? $meta['eq_relative_humidity'] : '' ?>">
				</div>
			</div>
        </div>
        -->
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-eq">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_equipments'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<script>
    $(document).ready(function() {
    $('#cc').on('change', function() {
    var cc = this.value;
    $.ajax({
    url: "fetch_subcat_by_cat.php",
    type: "POST",
    data: {
    cc: cc
    },
    cache: false,
    success: function(result){
    $("#branch").html(result);
    }
    });
    });
    });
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
<!--
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
-->
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script> 
<script>
	$('#manage-eq').submit(function(e){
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
						location.href = 'welcome.php?page=create_equipment_details_commercial&id=<?php echo $meta['customer_id']?>'
					},550)
				}
			}
		})
	})
</script>