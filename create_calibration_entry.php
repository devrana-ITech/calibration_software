<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_order_chd where order_mst_id =".$_GET['work_order_id'] );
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
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3"></div><div class="col-md-3"><h4>Calibration Certificate</h4></div>
        <div class="col-md-3"><img src="uploads/dysin_logo.gif" height="100px"></div><div class="col-md-3"><h3>DYSIN Internation Ltd</h3>Calibration Laboratory</div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3">Certificate No: </div><div class="col-md-3"></div>
        <div class="col-md-3">Date of Issue</div><div class="col-md-3"><?php echo $meta['issue_date'];?></div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-raw-data">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="entry_by" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
			<input type="hidden" class="form-control" name="order_no" value="<?php echo isset($meta['order_mst_id']) ? $meta['order_mst_id'] : '' ?>">
			<input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($meta['id']) ? $meta['id'] : '' ?>">
			<input type="hidden" class="form-control" name="service_id" value="<?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?>">
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Parameter</label>
					<input type="text" class="form-control" name="parameter_name" value="<?php echo isset($meta['parameter_name']) ? $meta['parameter_name'] : '' ?>">
				</div>
			</div>
			
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Value</label>
					<input type="text" class="form-control" name="std_e_id" value="<?php echo isset($meta['std_e_id']) ? $meta['std_e_id'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">UUC Value</label>
					<input type="text" class="form-control" name="uuc_e_id" value="<?php echo isset($meta['uuc_e_id']) ? $meta['uuc_e_id'] : '' ?>">
				</div>
			</div>
			<input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id'] : '' ?>">
			<input type="hidden" class="form-control" name="work_instruction_no" value="<?php echo isset($meta['work_instruction_no']) ? $meta['work_instruction_no'] : '' ?>">
			<input type="hidden" class="form-control" name="checked_by" value="<?php echo isset($meta['checked_by']) ? $meta['checked_by'] : '' ?>">
			<input type="hidden" class="form-control" name="reading_frequence_no" value="<?php echo isset($meta['reading_frequence_no']) ? $meta['reading_frequence_no'] : '' ?>">
			<input type="hidden" class="form-control" name="value" value="<?php echo isset($meta['value']) ? $meta['value'] : '' ?>">
			
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_account_head'">Cancel</button>
    		</div>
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
                      <th scope="col">UUC</th>
                      <th scope="col">Standard</th>
                      <th scope="col">Assign Date</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC"; echo $q;
					$qry = $conn->query("SELECT * from raw_data where order_mst_id='".$meta['work_order_id']."' order by id DESC");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td>
                      <?php 
                        $ename="SELECT eq_name from equipment where id ='".$row['eq_uuc']."' "; //echo $ename;
                        $ename_res=mysqli_query($conn,$ename);
                        while($ename_row=mysqli_fetch_array($ename_res)){
                            $un=$ename_row['eq_name'];
                        }
                       echo ucwords($row['eq_uuc']) ;echo':';  echo ucwords($un) ;
                      ?>
                      </td>
                      <td>
                            <?php 
                            $ename="SELECT eq_name from equipment where id ='".$row['eq_standard']."' "; //echo $ename;
                            $ename_res=mysqli_query($conn,$ename);
                            while($ename_row=mysqli_fetch_array($ename_res)){
                                $us=$ename_row['eq_name'];
                            }
                           echo ucwords($row['eq_standard']) ;echo':';  echo ucwords($us) ;
                          ?>
                          
                      </td>
                      <td><?php echo ucwords($row['assign_date']) ?></td>
                      <td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_calibration_entry&id=<?php echo $row['id']?>&cusID=<?php echo $row['customer_id']; ?>service_id=<?php echo $row['service_id']?>&work_order_id=<?php echo $_GET['work_order_id'] ?>&c=<?php echo $conName ?>" data-id="<?php echo $row['id'] ?>">Calibration Reading</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_woc_d" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
						</td>
                    </tr>
                    <?php endwhile ?>
                   </tbody>
                </table>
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
	$('#manage-raw-data').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_raw_data',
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
						location.reload()
					},750)
				}
			}
		})
	})
</script>