<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM tucon_expenses_bookings where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<div class="col-12">
    <div class="card">
        <div class="card-body">
              Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
        </div>
    </div>
    
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="exp">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
	<div class="row">
		<div class="col-md-3">
    		<div class="form-group">
    			<label for="name">Head</label>
    			<input type="text" name="head" id="head" class="form-control form-control-sm" value="<?php echo isset($meta['head']) ? $meta['head']: '' ?>" required>
    		</div>
        </div>
        <div class="col-md-3">
    		<div class="form-group">
    			<label for="name">Sub-Head</label>
    			<input type="text" name="sub_head" id="sub_head" class="form-control form-control-sm" value="<?php echo isset($meta['sub_head']) ? $meta['sub_head']: '' ?>" required>
    		</div>
        </div>
        <div class="col-md-3">
    		<div class="form-group">
    			<label for="name">Description</label>
    			<input type="text" name="description" id="description" class="form-control form-control-sm" value="<?php echo isset($meta['description']) ? $meta['description']: '' ?>">
    		</div>
    	</div>
    	<div class="col-md-3">
			<div class="form-group">
				<label for="name">Expense Code</label>
				<input type="text" name="account_code" id="account_code" class="form-control form-control-sm" value="<?php echo isset($meta['account_code']) ? $meta['account_code']: '' ?>" required>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Amount</label>
				<input type="text" name="amount" id="amount" class="form-control form-control-sm" value="<?php echo isset($meta['amount']) ? $meta['amount']: '' ?>" required>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Date</label>
				<input type="date" name="date" id="date" class="form-control form-control-sm" value="<?php echo isset($meta['date']) ? $meta['date']: '' ?>" required>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Reference</label>
				<input type="text" name="reference_number" id="reference_number" class="form-control form-control-sm" value="<?php echo isset($meta['reference_number']) ? $meta['reference_number']: '' ?>" required>
			</div>
		</div>
		</form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="exp" value="Save">
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_account_head'">Cancel</button>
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
$(document).ready(function() {
$('#head-dropdown').on('change', function() {
var id = this.value;
$.ajax({
url: "fetch-subhead-by-head-store.php",
type: "POST",
data: {
id: id
},
cache: false,
success: function(result){
$("#sub-head-dropdown").html(result);
}
});
});
});
</script>

<script>
$(document).ready(function() {
$('#sub-head-dropdown').on('change', function() {
var description = this.value;
$.ajax({
url: "fetch-account-code-by-subhead-store.php",
type: "POST",
data: {
description: description
},
cache: false,
success: function(result){
$("#ac_code").html(result);
}
});
});
});
</script>

<script>
$(document).ready(function() {
$('#ac_code').on('change', function() {
var account_code = this.value;
$.ajax({
url: "fetch-hid-by-account-code-store.php",
type: "POST",
data: {
account_code: account_code
},
cache: false,
success: function(result){
$("#hid").html(result);
}
});
});
});
</script>


<script>
	$('#exp').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_exp',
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
						location.href = './welcome.php?page=list_of_expense_booking'
						//location.href = './welcome.php?page=list_of_expenses_booking&st=<?php echo $st_code ?>'
					},750)
				}
			}
		})
	})
</script>