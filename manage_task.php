<?php 
include '../config/db.php';
if(isset($_GET['id'])){
	$qry = $conn->query("SELECT * FROM tucon_task where id =".$_GET['id']);
	foreach($qry->fetch_array() as $k =>$v){
	$meta[$k] = $v;
    }
}

if(isset($_GET['weight'])){
    	$weight_1=$_GET['weight'];
		}
if(isset($_GET['action'])){
    $action=$_GET['action'];
}
if(isset($_GET['TaskRootId'])){
    $TaskRootId_1=$_GET['TaskRootId'];
}
if(isset($_GET['root'])){
    $root=$_GET['root'];
}
if(isset($_GET['root'])){
    $TaskRootId_1=$_GET['root'];
}
//echo $root;
?>
<?php 
    $cc=$_SESSION['company_session'];
    $company=$_SESSION['company_name']; 
?>
<style>
    .bgTitle {
        background-color: #eef3f9;
    }
	.subTask {
            border:1px solid green;
    }
</style>
<div class="col-lg-12">
	<div class="row border border-info">
	    <div class="col-md-4 p-2 bgTitle">
	        <?php
	        $query_1="select file_name from tucon_uploads where TaskId='".$meta['TaskId']."'";
        	$result_1=mysqli_query($conn, $query_1);
        	$rootProject_1 = null;
        	while($rows_1=mysqli_fetch_array($result_1)){
        	    $path=$rows_1[0];
        	    $rootProject_1 = $rows_1;
        	}
        	$img= isset($path) ? $path : '';echo'</b>';
	        ?>
	        <img src="<?php echo $baseref ?>demo_tucon/uploads/<?php echo $img?>" height="200px" width="100%">
	    </div>
	    <div class="col-md-1 bgTitle"></div>
	    <div class="col-md-7 p-2 bgTitle text-dark font-italic">
	    <h4>
        <?php 
        	$query="select ProjectName, StartDate, EndDate, Description from tucon_task where TaskId='".$meta['TaskId']."'";
        	$result=mysqli_query($conn, $query);
        	$rootProject = null;
        	while($rows=mysqli_fetch_array($result)){
        	    $ProjectName=$rows['ProjectName'];
        	    $sdate=$rows['StartDate'];
        	    $edate=$rows['EndDate'];
        	    $body=$rows['Description'];
        	    $rootProject = $rows;
        	}
        	echo '<b>';echo isset($ProjectName) ? $ProjectName : '';echo'</b>';
        ?>
        </h4>
        <?php
		$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);							  
		//$desc = strtr(html_entity_decode($body),$trans);
		//$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
		echo html_entity_decode($body);
	    ?>
	    <br>
        <b class="border-bottom border-primary">Assigned By</b> : 
		<?php
		if(isset($_GET['id'])){
    	$pid=$_GET['id'];
		}
			$assignedBy="SELECT * FROM tucon_task where id = '$pid'";//echo $assignedBy;
			$result=mysqli_query($conn,$assignedBy);
			while($rs=mysqli_fetch_array($result)){
				$masterid=$rs['TaskUser'];
				$StartDate=$rs['StartDate'];
				$EndDate=$rs['EndDate'];
				$at=$rs['user_ids'];
			}
			$u="select concat(ifnull(firstname,''),' ',ifnull(lastname,'')) as name from users where id='$masterid'";
			$re=mysqli_query($conn, $u);
			while($rw=mysqli_fetch_array($re)){
				$n=$rw['name'];				
			}
			
			$ast="select concat(ifnull(firstname,''),' ',ifnull(lastname,'')) as name1 from users where id='$at'";
			$are=mysqli_query($conn, $ast);
			while($arw=mysqli_fetch_array($are)){
				$an=$arw['name1'];				
			}
		?>
		<?php echo ucwords($n) ?><br>
		<b class="border-bottom border-primary">Assigned To</b> : 
		<?php echo ucwords($an) ?><br>
		<b class="border-bottom border-primary">Assign Date</b> : <?php echo ucwords($StartDate) ?>&nbsp;|&nbsp;<b class="border-bottom border-primary">Ending Date</b> : <?php echo ucwords($EndDate) ?>
	    </div>
    </div>
    <div style="height:15px"></div>
</div>
<div class="container-fluid">    
	
	<?php //$users= isset($user_ids) && in_array($row['id'],explode(',',$user_ids)); ?>
	<?php
	
	if(isset($_GET['f_action'])){
    	$f_action=$_GET['f_action'];
    }
	
	if(isset($_GET['Description'])){
    	$description=$_GET['Description'];
    }
	if(isset($_GET['TaskId'])){
    	$TaskId=$_GET['TaskId'];
    }
	if(isset($_GET['status'])){
    	$status=$_GET['status'];
    }
	
	if(isset($_GET['user_ids'])){
    	$user_ids=$_GET['user_ids'];
    }

	$today = date("d-m-Y");
	$t=date('h:i:s', time());
	$ip=$_SERVER['REMOTE_ADDR'];
	$user=$_SESSION['login_id'];
	if($f_action=='save'){
	    //check the status of job is not smaller
	    $check_job_done="select * from tucon_job_percent where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
	    $check_job_done_res=mysqli_query($conn,$check_job_done);
	        while($check_job_done_row=mysqli_fetch_array($check_job_done_res)){
		        $job_done=$check_job_done_row['job_done'];
	        }
	        //echo $job_done;
	        //echo $status;
		if($job_done>$status){
	?>
	<script> window.location="./welcome.php?page=manage_task&TaskRootId=<?php echo $TaskRootId_1; ?>&TaskId=<?php echo $TaskId ?>&action=003&f_action=&id=<?php echo $pid; ?>"</script>
	<?php
	exit;
	}
	//end of check the status of job is not smaller

	
		$sql="insert into tucon_taskproject (ProjId, TaskId, EmpId, Description, value, ip, Status, user)
		values('$pid','$root','$TaskId','$masterid','$description','$Value', '$ip','$status', '$user')";
		//var_dump($sql);
		$result=mysqli_query($conn,$sql);
		if($result){
			// insert into communication
			//$u=$_SESSION['login_id'];
			$today = date("d-m-Y");
			//echo $cu;
			if($com=='Turret Global'){
				$com=101;
			}
			for($i=0; $i < count($user_ids); $i++){
			    $c_sql="insert into communication (ComId,rootId,TaskId,SenderId,RecvId,dte,time,message) values ('$com','$root','$TaskId','$user','$user_ids[$i]','$today','$t','$description')";
			    $c_result=mysqli_query($conn, $c_sql);
			}
			
			//echo'Insertion Success';
			$u=$_SESSION['login_id'];
			$today = date("d-m-Y");
			$check="select * from tucon_status where user='$u' and ProjectId='$pid' and TaskId='$TaskId'";
			var_dump($check);
			$result_check=mysqli_query($conn,$check);
			$num_row = mysqli_num_rows($result_check);
			if($num_row){
				$update="update tucon_status set StatusName='$status' where user='$u' and ProjectId='$pid' and TaskId='$TaskId'";
				$result=mysqli_query($conn,$update);
			}else{
				$insert="insert into tucon_status (ProjectId,TaskId,StatusName,StatusWeight,StatusValue,dte,ip,user)
				values('$pid','$TaskId','$status','$weight','$Value','$today','$ip','$user');";
				$result=mysqli_query($conn,$insert);
			}
			//Job Percent insert 
			$total_task_1=$weight_1*$status/100;
			$check_job_percent="select * from tucon_job_percent where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
			//var_dump($check_job_percent);
			$check_job_percent_re=mysqli_query($conn,$check_job_percent);
			$num_rows = mysqli_num_rows($check_job_percent_re);
			if($num_rows){
				$update_1="update tucon_job_percent set job_done='$status', total_job_done='$total_task_1'  where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
				$result_1=mysqli_query($conn,$update_1);
			}else{
				$insert_1="insert into tucon_job_percent (TaskRootId, TaskId, job_done, total_job_done, user, ip, dte)
				values('$TaskRootId_1','$TaskId','$status','$total_task_1','$user','$ip','$today');";
				$result=mysqli_query($conn,$insert_1);
			}
			if($status=='100')
			{
				$query="update tucon_task set delete_cd=1 where TaskRootId='$TaskRootId_1' and TaskId='$TaskId'";
				$result=mysqli_query($conn,$query);
			}
			//End Job Percent insert
			//var_dump($update_1);
			//var_dump($$update);
			//$result_up=mysqli_query($conn,$update);
			//if($result){
			?>
				<script> window.location="./welcome.php"</script>
			<?php
			//}
		}
	}
	?>
	<!-- Upload data and image -->
	<!-- end of Upload Image and Data -->
	
	<form action="" id="manage-task" method="post" enctype="multipart/form-data">
	<!--<form method="post" name="manage-task" id="upload_form" enctype="multipart/form-data" action=""> -->
	<input type="hidden" name="f_action" value="save">
		<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : '' ?>">
		<input type="hidden" name="page" value="manage_task">
		<input type="hidden" name="TaskId" value="<?php echo isset($meta['TaskId']) ? $meta['TaskId'] : '' ?>">	
		<input type="hidden" name="weight" value="<?php echo isset($meta['weight']) ? $meta['weight'] : '' ?>">			
		<input type="hidden" name="TaskRootId" value="<?php echo isset($TaskRootId_1) ? $TaskRootId_1 : '' ?>">
		<input type="hidden" name="pid" value="<?php echo $pid; ?>">
		<input type="hidden" name="company" value="<?php echo $company; ?>">
		<input type="hidden" name="Company_Code" value="<?php echo $cc; ?>">
		<input type="hidden" name="uid" value="<?php echo $user; ?>">
		<input type="hidden" name="root" value="<?php echo $root; ?>">		
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
				<label for="">Title</label>
					<input type="text" class="form-control form-control-sm" name="task" value="<?php //echo isset($ProjectName) ? $ProjectName : '' ?>" required>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
				  <label for="" class="control-label">Sending To</label>
				  <select class="form-control form-control-sm select2" multiple="multiple" name="user_ids[]" required>
					<option></option>
					
					<?php
					$employees = $conn->query("SELECT *,concat(ifnull(firstname, ''), ' ', ifnull(lastname, '')) as name FROM users where Company_Code='$cc' order by firstname asc ");					
					//$employees = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users order by concat(firstname,' ',lastname) asc ");
					while($row= $employees->fetch_assoc()):
					?>
					<option value="<?php echo $row['id'] ?>" <?php echo isset($user_ids) && in_array($row['id'],explode(',',$user_ids)) ? "selected" : '' ?>><?php echo ucwords($row['name']);  ?></option>
					<?php endwhile; ?>
				  </select>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<div class="form-group">
					<label for="">Status</label>
					<?php
					$TaskId=$meta['TaskId'];
					    $statusVal = 0;
					    $sql="select job_done from tucon_job_percent where TaskId='$TaskId'";// and user='$masterid'";
					    $result=mysqli_query($conn,$sql);
					    while($row=mysqli_fetch_array($result)){
					        $statusVal = $status=$row['job_done'];
					    }
					    
					    //var_dump($sql);
					?>
					<?php
						$query="select * from tucon_task_complete where com_code='$cc'";
						$q_res=mysqli_query($conn,$query);
						
					?>
					<select name="status" id="status" class="custom-select custom-select-sm" required>
					<option value="<?php echo isset($status)?$status:''; ?>" >Pending</option>
					<?php
						while($q_raw=mysqli_fetch_array($q_res)){
						$prs=$q_raw['percent'];
						$sts=$q_raw['status'];
					?>						
						<option value="<?php echo $prs; ?>" <?php echo isset($status) && $status == $q_raw['percent']  ? 'selected' : '' ?>><?php echo $sts ; ?></option>						
					<?php } ?>
					</select>			
				</div>
			</div>
			<div class="col-md-6">
				<?php
					$sql="select file_name from tucon_uploads where TaskId='$TaskId' and id=(select Max(id) from tucon_uploads where TaskId='$TaskId') order by id DESC LIMIT 1";
					//var_dump($sql);
					$result=mysqli_query($conn, $sql);
					while($rows=mysqli_fetch_array($result)){
						$image=$rows[0];
				?>
				
				<style>
				img#cimg, .circularImage{
					height: 10vh;
					width: 10vh;
					object-fit: cover;
					border-radius: 5% 5%;
				}
				</style>
				<?php
					}
				?>
				<div class="form-group">
					<label for="" class="control-label">Image</label>
					<div class="custom-file">
					    <!--To use multiple just add an attribute called multiple-->
                      <input type="file" class="custom-file-input" id="customFile" name="avatar[]" onchange="displayImg(this,$(this))">
                      <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
				</div>
				
			</div>
		</div>
		
		<div class="row">
			<div class="col-md-6">
			    <label for="">Message</label>
			      <textarea name="Description" class="form-control">
				    <?php //echo isset($Description) ? $Description : '' ?>
			       </textarea>
			      <!--
			       <input type="text" class="form-control form-control-sm" name="Description" value="<?php echo isset($Description) ? $Description : '' ?>" required style="height:50">
			      -->
			</div>
    		<div class="col-md-6">
    		    <label for="">Image</label>
    		    <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center" style="height:70px; border:1px solid #dddddd">
					<!--<img src="<?php //echo isset($avatar) ? 'assets/uploads/'.$avatar :'' ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail ">-->
				</div>
    		</div>
    	</div>
		
		
		<!--
		<div class="form-group">
			<label for="">Message</label>
			<input type="text" class="form-control form-control-sm" name="Description" value="<?php echo isset($Description) ? $Description : '' ?>" required>
			
			<textarea name="description" class="form-control">
				<?php //echo isset($Description) ? $Description : '' ?>
			</textarea>
		
			<textarea name="description" id="" cols="10" rows="10" class="summernote form-control">
				<?php //echo isset($Description) ? $Description : '' ?>
			</textarea>
			
		</div>
		-->
		
		<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="manage-task" value="Save">
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=root_task'">Cancel</button>
    		</div>
    	</div>
		
	</form>
</div>
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $TaskId; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<script>
     $('#add_value').click(function(){
        uni_modal('','add_value.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $TaskId; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<script>
     $('#add_check').click(function(){
        uni_modal('','add_check_box.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $TaskId; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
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
    $(document).ready(function() {
        var statusVal = "<?php echo $statusVal;?>";
        var updatedVal = "<?php echo $statusVal;?>";
        $("#status").on("change", function(e) {
            updatedVal = $(this).val();
        })
        $("#manage-task").on("submit", function(e) {
            e.preventDefault();
            //let formData = new FormData($(this)[0]);
            start_load();
            $.ajax({
                url: 'manage_task_ajax.php',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                success: function(resp) {
                  if (resp == 1) {
                    statusVal = updatedVal;
                    alert_toast('Data successfully saved.', "success");
					setTimeout(function(){
						location.replace('welcome.php?page=my_home')
					},550)
					
                  } else if (resp == 2) {
                    alert_toast('Data not saved.', "error");
                  } else if (resp == 3) {
                    alert_toast(' Status can not be less than ' + statusVal + '%', "error");
                  } 
                  end_load();
                }
            })
        })
    });
</script>
