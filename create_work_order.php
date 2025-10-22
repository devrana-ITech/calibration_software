<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_order where id =".$_GET['id'] );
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
              <!--Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! -->
            <b>
			    <h2 class="m-0">Offer Preparation: Customer Selection</h2>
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
					    $d=date('dmY'); 
					    $order="SELECT order_no from work_order where delete_cd='Y'";
					    $order_res=mysqli_query($conn,$order);
					    while($order_row=mysqli_fetch_array($order_res)){
					        $on=$order_row['order_no'];
					    }
					    if(empty($on)){
					        $on=$d;
					    }else{
					       //$dmy=date("dmY");
					       $on=$on+1; 
					    }
					?>
					<input type="text" class="form-control" name="order_no" value="<?php echo $on ?>" readonly>
				</div>
			</div>
			-->
			<?php
			    $d=date('dmY'); 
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
			<input type="hidden" class="form-control" name="order_no" value="<?php echo $on ?>" readonly> 
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Customer ID</label>
					<Select class="form-control" name="customer_id" id="customer_id">
					    <option value="<?php echo $cus_row['id'] ?>"><?php echo $meta['id'] ?></option>
					    <?php
					        $cus="SELECT cus_company_code,cus_company_name,id from customer";
					        $cus_res=mysqli_query($conn,$cus);
					        while($cus_row=mysqli_fetch_array($cus_res)){
					    ?>
					    <option value="<?php echo $cus_row['cus_company_code'] ?>"><?php echo $cus_row['cus_company_code'] ?> : <?php echo $cus_row['cus_company_name'] ?></option>
					    <?php } ?>
					</Select>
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
					<label for="" class="control-label">Address</label>
					<select class="form-control" name="address" id="adr" required></select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Industry ID</label>
					<select class="form-control" name="industry_id" id="industry_id" required></select>
				</div>
			</div>
		
			
			
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order Receive</label>
					<input type="text" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv'] : '' ?>">
					<input type="date" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv'] : '' ?>">
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order Charge</label>
					<input type="text" class="form-control" name="order_charge" value="<?php echo isset($meta['order_charge']) ? $meta['order_charge'] : '' ?>">
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Order Receive</label>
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
			 john-->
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
			
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-wom">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_work_order'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<script>
    $(document).ready(function() {
    $('#customer_id').on('change', function() {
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
			url:'ajax.php?action=save_wom',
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
						location.href = 'welcome.php?page=list_of_work_order_new'
					},750)
				}
			}
		})
	})
</script>