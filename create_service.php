<?php include('config/db.php') ?>
<?php
//$q="SELECT * FROM service where id =".$_GET['id'] ; echo $q;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM service where id =".$_GET['id'] );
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
		<form action="" id="manage-service">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Service Name</label>
					<input type="text" class="form-control" name="service_name" value="<?php echo isset($meta['service_name']) ? $meta['service_name'] : '' ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Worksheet Ref.</label>
					<Select type="text" class="form-control" name="worksheet_ref">
					    <?php if(isset($_GET['id'])){ ?>
					    <option value="<?php echo isset($meta['worksheet_ref']) ? $meta['worksheet_ref'] : '' ?>"><?php echo isset($meta['worksheet_ref']) ? $meta['worksheet_ref'] : '' ?></option>
					    <?php 
					    }
					        $c="SELECT id,ws_name from work_sheet order by id DESC";
					        $c_res=mysqli_query($conn,$c);
					        while($c_row=mysqli_fetch_array($c_res)){
					    ?>
					    <option value="<?php echo $c_row['id']?>"> <?php echo $c_row['id'] ?> : <?php echo $c_row['ws_name'] ?></option>
					    <?php } ?>
					 </select>
				</div>
			</div>
			<!--
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Charge</label>
					<input type="text" class="form-control" name="service_charge" value="<?php echo isset($meta['service_charge']) ? $meta['service_charge'] : '' ?>">
				</div>
			</div>
			-->
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-service">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_industries'">Cancel</button>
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

<script>
	$('#manage-service').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_service',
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
						location.href = 'welcome.php?page=list_of_services'
					},750)
				}
			}
		})
	})
</script>