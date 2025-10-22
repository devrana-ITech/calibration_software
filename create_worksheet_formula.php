<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM worksheet_formula where id =".$_GET['id'] );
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
		<form action="" id="manage-wf">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service</label>
					<Select type="text" class="form-control" name="service_id" id="sid">
					    <?php if(isset($_GET['id'])){ ?>
					    <option value="<?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?>"><?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?></option>
					    <?php 
					        }else{
					    ?>
					    <option ></option>
					    <?php
					    }
					        $c="SELECT id,service_name from service order by id ASC";
					        $c_res=mysqli_query($conn,$c);
					        while($c_row=mysqli_fetch_array($c_res)){
					    ?>
					    <option value="<?php echo $c_row['id']?>"> <?php echo $c_row['id'] ?> : <?php echo $c_row['service_name'] ?></option>
					    <?php } ?>
					 </select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Worksheet No</label>
					<select class="form-control" name="ws_no" id="wf" required></select>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Sources Uncertinty</label>
					<input type="text" class="form-control" name="sources_uncertinty" value="<?php echo isset($meta['sources_uncertinty']) ? $meta['sources_uncertinty'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Divisor</label>
					<input type="text" class="form-control" name="divisor" value="<?php echo isset($meta['divisor']) ? $meta['divisor'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">SC</label>
					<input type="text" class="form-control" name="sc" value="<?php echo isset($meta['sc']) ? $meta['sc'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Source Map</label>
					<input type="text" class="form-control" name="val_source_map" value="<?php echo isset($meta['val_source_map']) ? $meta['val_source_map'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Short Code</label>
					<input type="text" class="form-control" name="short_code" value="<?php echo isset($meta['short_code']) ? $meta['short_code'] : '' ?>">
				</div>
			</div>
			
		<!--	<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Element</label>
					<input type="text" class="form-control" name="element" value="<?php echo isset($meta['element']) ? $meta['element'] : '' ?>">
				</div>
			</div>
		-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Element</label>
					<select class="form-control" name="element" id="element" required></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Probability</label>
					<input type="text" class="form-control" name="Probability_Dsitribution_Factor" value="<?php echo isset($meta['Probability_Dsitribution_Factor']) ? $meta['Probability_Dsitribution_Factor'] : '' ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Constant Value</label>
					<input type="text" class="form-control" name="val" value="<?php echo isset($meta['val']) ? $meta['val'] : '' ?>">
				</div>
			</div>
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-wf">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_worksheet_formulas'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<script>
    $(document).ready(function() {
    $('#sid').on('change', function() {
    var sid = this.value;
    $.ajax({
    url: "fetch_WorksheetNo_by_ServiceID.php",
    type: "POST",
    data: {
    sid: sid
    },
    cache: false,
    success: function(result){
    $("#wf").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#wf').on('change', function() {
    var wf = this.value;
    $.ajax({
    url: "fetch_Element_by_WorkshitID.php",
    type: "POST",
    data: {
    wf: wf
    },
    cache: false,
    success: function(result){
    $("#element").html(result);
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

<script>
	$('#manage-wf').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_wf',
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
						location.href = 'welcome.php?page=list_of_worksheet_formulas'
					},150)
				}
			}
		})
	})
</script>