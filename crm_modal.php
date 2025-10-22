<?php include('config/db.php') ?>
<?php
//$q="SELECT * FROM tbl_crm where id =".$_GET['id']; echo $q;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM tbl_crm where id =".$_GET['id'] );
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
$Company_Name=$meta['Company_Name'];
?>
<script>
function convertCompany(thisObj, rowId, Company_Code,Company_Name) {
        //event.preventDefault();
        if(confirm('Are you sure to Convert Company?')) {
        //if(confirm('Are you sure to Pay?' + rowId + " " + cam + " "+ TaskId + " " + send_vendor)) {
    	    $.ajax({
              type: 'POST',
              url: 'save_convert_customer.php',
              data: {			  
                  link          : $(this).attr('href'),
    			  id			:rowId,
				  com   		:Company_Code,
				  cname         :Company_Name,
    			  
              },
              success:function(resp){
    				var jObj = JSON.parse(resp);
    				if(jObj.status==true){
    					alert_toast(jObj.id)
    					alert_toast('Customer Convert Update Successful!!!')
    					//$(thisObj).parent().html("<font color=green>Company Created: </font>" + jObj.cname + jObj.com );
    					location.reload()
    				end_load()
    				}
    			}
            });
    	}
    }
</script>
<!--
<div class="col-12">
    <div class="card">
        <div class="card-body">
              Welcome <?php echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
        </div>
    </div>
    
</div>

<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form id="convertnew-customer">
                <input type="hidden" class="form-control" name="com" value="<?php echo isset($meta['Company_Code']) ? $meta['Company_Code'] : '' ?>">
                <input type="hidden" class="form-control" name="crm_code" value="<?php echo isset($_GET['id']) ? $_GET['id'] : '' ?>">
            </form>
                <button class="btn btn-flat  bg-gradient-primary mx-2" form="convertnew-customer">Convert to Customer</button> <i class="fa fa-arrow-left"></i> Add to Customer Database
                
        </div>
    </div>
</div>
--> 
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <?php
            $ccode=$meta['Company_Code'];
            $c="SELECT cus_company_code from customer where cus_company_code=$ccode"; 
            $result_c=mysqli_query($conn,$c);
            while($row_c=mysqli_fetch_array($result_c)){
                $com_code=$row_c['cus_company_code'];
            }
        ?>
        <?php echo $meta['Company_Name'] ?> | 
        <?php
            //echo $com_code;
            if($ccode == $com_code){
          ?>
        <font color="green"><b>Customer already created</b></font>
        <?php }else{?>
		    <a class="link" role="button" onclick='convertCompany(this, "<?php echo $_GET['id'] ?>", "<?php echo $meta['Company_Code'] ?>", "<?php echo $meta['Company_Name'] ?>")' href="#">
		        <b>Convert To Customer</b>
		    </a>
		<?php } ?>
        </div>
    </div>
</div>


<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-crm-modal">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $meta['user'] ?>" >
		<input type="hidden" name="communicated_by" id="user" class="form-control" value="<?php echo $meta['user'] ?>" >
		
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	    <!--<input type="text" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >-->
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
					<?php 
					/*
					    $ccode="SELECT MAX(Company_Code) as c from tbl_crm where delete_cd='Y'"; //echo $order;
					    $ccode_res=mysqli_query($conn,$ccode);
					    while($ccode_row=mysqli_fetch_array($ccode_res)){
					        $on=$ccode_row['c'];
					    }
					    if(empty($on)){
					        $on=5111;
					    }else{
					       $on=$on+1; 
					    }
					    */
					?>
					
					<!--<input type="hidden" class="form-control" name="Company_Code" value="" readonly >-->
					
				</div>
			
					<input type="hidden" class="form-control" name="Company_Name" value="<?php echo isset($meta['Company_Name']) ? $meta['Company_Name'] : '' ?>" required>
					<input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($meta['Company_Code']) ? $meta['Company_Code'] : '' ?>" required>
					<input type="hidden" class="form-control" name="address" value="<?php echo isset($meta['address']) ? $meta['address'] : '' ?>">
				    
					<input type="hidden" class="form-control" name="industry_id" value="<?php echo isset($meta['industry_id']) ? $meta['industry_id'] : '' ?>" required>
					<input type="hidden" class="form-control" name="email" value="<?php echo isset($meta['email']) ? $meta['email'] : '' ?>" required>
					<input type="hidden" class="form-control" name="point_of_contact" value="<?php echo isset($meta['point_of_contact']) ? $meta['point_of_contact'] : '' ?>">
					<input type="hidden" class="form-control" name="mobile" value="<?php echo isset($meta['mobile']) ? $meta['mobile'] : '' ?>">
					<input type="hidden" class="form-control" name="contact_date" value="<?php echo isset($meta['contact_date']) ? $meta['contact_date'] : date('Y-m-d');'' ?>">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">CRM Status</label>
					<SELECT class="form-control" name="CRM_status" required>
					   <?php 
					    if(empty($_GET['id'])){
					    ?>
					    <option></option>
					    <?php }else{ ?>
					    <option></option>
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
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Next Date</label>
					<input type="date" class="form-control" name="next_date" value="<?php echo isset($meta['next_date']) ? $meta['next_date'] : date('Y-m-d');'' ?>">
				</div>
			</div>
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Note</label>
					<input type="text" class="form-control" name="note" required> 
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Assign To</label>
					<SELECT class="form-control" name="assign_to" required>
					   <?php 
					    if(empty($_GET['id'])){
					    ?>
					    <option></option>
					    <?php }else{ ?>
					    <option></option>
					    <?php } ?>
					    <?php
					        $sql_user       ="SELECT * from users where Company_Code='100'";
					        $res_sql_user   =mysqli_query($conn,$sql_user);
					        while($row_sql_user=mysqli_fetch_array($res_sql_user)){
					    ?>
					    <option value="<?php echo $row_sql_user['id'] ?>"><?php echo $row_sql_user['id'] ?> : <?php echo $row_sql_user['name'] ?></option>
					    <?php } ?>
					 </SELECT>
				</div>
			</div>
        </div>
        </form>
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

<!--
<script>
	$('#convertnew-customer').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_convert_customer.php',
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
						//location.href = 'welcome.php?page=crm_workshop'
						location.reload()
					})
				}
			}
		})
	})
</script>
-->
<script>
	$('#manage-crm-modal').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_crm_modal.php',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			
			success: function(resp) {
              if (resp == 1) {
                alert_toast('Data successfully saved.', "success");
				setTimeout(function(){
					location.replace('welcome.php?page=crm_workshop')
				    })
                }
			}
		})
	})
</script>