<?php include('config/db.php') ?>
<?php

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $id = encryptor('decrypt',$id);
    //$q="SELECT * FROM tbl_crm where id =$decryptedid"; echo $q;
    $user = $conn->query("SELECT * FROM tbl_crm where id =".$id );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
} 
$status = $conn->query("SELECT * FROM work_status where id =".$meta['CRM_status'] );
    foreach($status->fetch_array() as $s =>$t){
	$st[$s] = $t;
    }
$industry= $conn->query("SELECT * FROM industry where industry_id =".$meta['industry_id'] );
    foreach($industry->fetch_array() as $i =>$j){
	$ind[$i] = $j;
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
			    <h2 class="m-0">CRM Entry</h2>
		        <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-crm">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="communicated_by" id="user" class="form-control" value="<?php echo $lid ?>" >
		
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	    <!--<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    
		    
				    
					<?php
					    $ccode="SELECT MAX(Company_Code) as c from tbl_crm where delete_cd='Y'"; echo $order;
					    $ccode_res=mysqli_query($conn,$ccode);
					    while($ccode_row=mysqli_fetch_array($ccode_res)){
					        $on=$ccode_row['c'];
					    }
					    if(empty($on)){
					        $on=20001;
					    }else{
					       $on=$on+1; 
					    }
				
					?>
					<?php 
					    if(empty($_GET['id'])){
					?>
					<input type="hidden" class="form-control" name="Company_Code" value="<?php echo $on ?>" readonly>
					<?php }else{ ?>
					<input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($meta['Company_Code']) ? $meta['Company_Code'] : '' ?>" readonly>
					<?php }?>
				
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Company Name</label>
					<input type="text" class="form-control" name="Company_Name" value="<?php echo isset($meta['Company_Name']) ? $meta['Company_Name'] : '' ?>" required>
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Branch</label>
					<input type="text" class="form-control" name="branch" value="<?php echo isset($meta['branch']) ? $meta['branch'] : '' ?>" required>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Area</label>
					<input type="text" class="form-control" name="area" value="<?php echo isset($meta['area']) ? $meta['area'] : '' ?>" required>
				</div>
			</div>
			-->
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
					    <?php 
					    if(empty($_GET['id'])){
					    ?>
					    <option></option>
					    <?php }else{ ?>
					    <option value="<?php echo $meta['industry_id'] ?>"><?php echo $ind['industry_id'] ?> : <?php echo $ind['industry_name'] ?></option>
					    <?php } ?>
					    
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
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Service Type</label>
					<SELECT class="form-control" name="service_type">
					    <?php 
					    if(empty($_GET['id'])){
					    ?>
					    <option></option>
					    <?php }else{ ?>
					    <option value="<?php echo $meta['service_type'] ?>"><?php echo $meta['service_type'] ?></option>
					    <?php } ?>
					    <option value="Restaurant">Restaurant</option>
					 </SELECT>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Owner Type</label>
					<SELECT class="form-control" name="owner_type">
					    <?php 
					    if(empty($_GET['id'])){
					    ?>
					    <option></option>
					    <?php }else{ ?>
					    <option value="<?php echo $meta['owner_type'] ?>"><?php echo $meta['owner_type'] ?></option>
					    <?php } ?>
					    <option value="Individual">Individual</option>
					    <option value="Group">Group</option>
					 </SELECT>
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Email</label>
					<input type="email" class="form-control" name="email" value="<?php echo isset($meta['email']) ? $meta['email'] : '' ?>" required>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Point of Contact</label>
					<input type="text" class="form-control" name="point_of_contact" value="<?php echo isset($meta['point_of_contact']) ? $meta['point_of_contact'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Mobile</label>
					<input type="number" class="form-control" name="mobile" value="<?php echo isset($meta['mobile']) ? $meta['mobile'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Contact Date</label>
					<input type="date" class="form-control" name="contact_date" value="<?php echo isset($meta['contact_date']) ? $meta['contact_date'] : date('Y-m-d');'' ?>">
				</div>
			</div>
			<!--
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Communicated By</label>
					<input type="text" class="form-control" name="communicated_by" value="<?php echo isset($meta['communicated_by']) ? $meta['communicated_by'] : '' ?>">
				</div>
			</div>
			-->
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">CRM Status</label>
					<SELECT class="form-control" name="CRM_status">
					   <?php 
					    if(empty($_GET['id'])){
					    ?>
					    
					    <?php }else{ ?>
					    <option value="<?php echo $meta['CRM_status'] ?>"><?php echo $st['value'] ?> : <?php echo $st['work_status'] ?></option>
					    <?php } ?>
					    <?php
					        $st     ="SELECT * from work_status where Company_Code='100'";
					        $st_res =mysqli_query($conn,$st);
					        while($st_r=mysqli_fetch_array($st_res)){
					    ?>
					    <option value="<?php echo $st_r['id'] ?>"><?php echo $st_r['value'] ?> : <?php echo $st_r['work_status'] ?></option>
					    <?php } ?>
					 </SELECT>
				</div>
			</div>
			
			
			<div class="col-md-9">
				<div class="form-group">
					<label for="" class="control-label">Note</label>
					<input type="text" class="form-control" name="note" value="<?php echo isset($meta['note']) ? $meta['note'] : '' ?>">
				</div>
			</div>
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-crm">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_crm'">Cancel</button>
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
	$('#manage-crm').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_crm',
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
						location.href = 'welcome.php?page=crm_workshop'
					})
				}
			}
		})
	})
</script>