<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM customer where id =".$_GET['id'] );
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
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">Customer Entry</h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-customer">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	<!--	<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Customer Company Code</label>
					<?php 
					    $ccode="SELECT MAX(cus_company_code) as c from customer where delete_cd='Y' order by id DESC LIMIT 1"; //echo $order;
					    $ccode_res=mysqli_query($conn,$ccode);
					    while($ccode_row=mysqli_fetch_array($ccode_res)){
					        $on=$ccode_row['c'];
					    }
					    if(empty($on)){
					        $on=111;
					    }else{
					       $on=$on+1; 
					    }
					?>
					<?php 
					    if(empty($_GET['id'])){
					?>
					<input type="text" class="form-control" name="cus_company_code" value="<?php echo $on ?>" readonly>
					<?php }else{ ?>
					<input type="text" class="form-control" name="cus_company_code" value="<?php echo isset($meta['cus_company_code']) ? $meta['cus_company_code'] : '' ?>" readonly>
					<?php }?>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Customer Company Name</label>
					<input type="text" class="form-control" name="cus_company_name" value="<?php echo isset($meta['cus_company_name']) ? $meta['cus_company_name'] : '' ?>" required>
				</div>
			</div>
			
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label">Address</label>
					<input type="text" class="form-control" name="address" value="<?php echo isset($meta['address']) ? $meta['address'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Industry</label>
					<SELECT class="form-control" name="industry_id">
					    
					    <option value="<?php echo $meta['industry_id'] ?>"><?php echo $meta['industry_id'] ?>  <?php echo $meta['industry_name'] ?></option>
					    <?php 
					    $in="SELECT industry_id, industry_name  from industry where delete_cd='Y' order by industry_id DESC"; //echo $order;
					    $in_res=mysqli_query($conn,$in);
					    while($in_row=mysqli_fetch_array($in_res)){
					    ?>
					    <option value="<?php echo $in_row['industry_id'] ?>"><?php echo $in_row['industry_id'] ?> : <?php echo $in_row['industry_name'] ?></option>
					    <?php } ?>
					 </SELECT>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Email</label>
					<input type="email" class="form-control" name="email" value="<?php echo isset($meta['email']) ? $meta['email'] : '' ?>" required>
				</div>
			</div>
			
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Contact Person</label>
					<input type="text" class="form-control" name="poc" value="<?php echo isset($meta['poc']) ? $meta['poc'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Mobile</label>
					<input type="text" class="form-control" name="mobile" value="<?php echo isset($meta['mobile']) ? $meta['mobile'] : '' ?>">
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Bank Account No</label>
					<input type="text" class="form-control" name="bank_ac_no" value="<?php echo isset($meta['bank_ac_no']) ? $meta['bank_ac_no'] : '' ?>">
				</div>
			</div>
			-->
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-customer">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_customers'">Cancel</button>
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
	$('#manage-customer').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_customer',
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
						location.href = 'welcome.php?page=list_of_customers'
					},750)
				}
			}
		})
	})
</script>