<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM equipment_group where id =".$_GET['id'] );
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
		<form action="" id="manage-eq-gr">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >
		<input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id']: '' ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
		    
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label">Group Name</label>
					<input type="text" class="form-control" name="group_name" value="<?php echo isset($meta['group_name']) ? $meta['group_name'] : '' ?>">
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label">Customer</label>
					<SELECT  class="form-control" name="customer_id">
					    <?php
					        $csql="SELECT cus_company_name from customer Where cus_company_code='".$meta['customer_id']."'";
    					    $cres=mysqli_query($conn,$csql);
    					    while($crow=mysqli_fetch_array($cres)){
    					        $cname=$crow['cus_company_name'];
    					    }
					    ?>
					    <?php if(isset($_GET['id'])){ ?>
					    <option value="<?php echo $meta['customer_id']?>"><?php echo $meta['customer_id']?> : <?php echo $cname?></option>
					    <?php }else{ ?>
					    <option >Select Group</option>
					    <?php } ?>
					    <?php
					    $sql="SELECT cus_company_code,cus_company_name from customer order by id ASC";
					    $res=mysqli_query($conn,$sql);
					    while($row=mysqli_fetch_array($res)){
					    ?>
					    <option value="<?php echo $row['cus_company_code']?>"><?php echo $row['cus_company_code']?> : <?php echo $row['cus_company_name']?>
					    <?php } ?>
					 </SELECT>
				</div>
			</div>
			
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-eq-gr">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_equipment_groups'">Cancel</button>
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
	   
	}
</script>

<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script> 
<script>
	$('#manage-eq-gr').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_eq_gr',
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
						location.href = 'welcome.php?page=list_of_equipment_groups'
					})
				}
			}
		})
	})
</script>