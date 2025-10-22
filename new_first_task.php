<?php include('config/db_connect.php') ?>
<?php 
$company=$_SESSION['company_name'];
$cc=$_SESSION['company_session'];
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
//echo $lid;
?>
<div class="col-12">
    <!--<div class="card">
        <div class="card-body">
              Welcome <?php //echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
        </div>
    </div>
    -->
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="root-task">
		<?php 
			if($page=='edit_root_task'){
				$MasterKey=$_GET['id']
		?>
		<input type="hidden" name="id" value="<?php echo $MasterKey; ?>">
		<?php } ?>
		<input type="hidden" name="dte" value="<?php $today = date("d-m-Y"); echo $today; ?>">
		<input type="hidden" name="ip" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
		<input type="hidden" name="company" value="<?php echo $company ?>">
		<input type="hidden" name="Company_Code" value="<?php echo $cc ?>">
        <!--<input type="text" name="id" value="<?php //echo isset($id) ? $id : '' ?>">-->
		<div class="row">
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Title</label>
					<input type="text" class="form-control form-control-sm" name="ProjectName" value="<?php echo isset($ProjectName) ? $ProjectName : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Task Id</label>
					<?php
						$max="select max(id) from tucon_task";
						//$max="select max(id) from task where company='$company'";
						//var_dump($max);
						$max_res=mysqli_query($conn,$max);
						while($max_r=mysqli_fetch_array($max_res)){
							$maxid=$max_r[0];
						}
						$t="select TaskRootId from tucon_task where id='$maxid'";
						//$t="select TaskRootId from task where company='$company' and id='$maxid'";
						//echo $t;
						$r=mysqli_query($conn,$t);
						while($rw=mysqli_fetch_array($r)){
						    $tid=$rw['TaskRootId'];
						}
						$taskid=$tid+1;
					?>
					<?php 
						if(empty($_GET['id'])){
					?>
					<!--
					<input type="text" class="form-control form-control-sm" name="TaskID" value="<?php echo isset($meta['TaskId']) ? $meta['TaskId'] : '';  ?>" >
					<input type="hidden" class="form-control form-control-sm" name="TaskRootId" value="<?php echo isset($meta['TaskId']) ? $meta['TaskId'] : '' ?>" >
					-->
					<input type="text" class="form-control form-control-sm" name="TaskID" value="<?php echo $taskid;  ?>" >
					<input type="hidden" class="form-control form-control-sm" name="TaskRootId" value="<?php echo $taskid ?>" >
					<?php
						}else{
					?>
					<?php
						$sql_t="select * from tucon_task where company='$company' and id='$id'";
						//$sql_t="select * from task where company='$company' and id='$id'";
						//echo $sql_t;
						$res_t=mysqli_query($conn,$sql_t);
						while($row_t=mysqli_fetch_array($res_t)){
							$tid=$row_t['TaskId'];
							$we=$row_t['weight'];
							$va=$row_t['Value'];
						}
					?>					
					<input type="text" class="form-control form-control-sm" name="TaskID" value="<?php echo $tid; ?>" > 
					<?php
						}
					?>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">[%]</label>
					<?php 
						if(empty($_GET['id'])){
					?>
					<input type="text" class="form-control form-control-sm" name="weight" value="100" disabled>
					<input type="hidden" class="form-control form-control-sm" name="weight" value="100">
					<?php }else{ ?>
					<input type="text" class="form-control form-control-sm" name="weight" value="<?php echo isset($we) ? $we : '' ?>">
					<?php } ?>
				</div>
			</div>
          	<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Value</label>					
					<input type="text" class="form-control form-control-sm" name="value" value="<?php echo isset($va) ? $va : '' ?>">
				</div>
			</div>
		</div>
		
        <div class="row">
        	<!--<?php //if($_SESSION['login_type'] == 1 ): ?>-->
		   <div class="col-md-3">
            <div class="form-group">
              <label for="" class="control-label">Start Date</label>
              <input type="date" class="form-control form-control-sm" autocomplete="off" name="StartDate" value="<?php echo isset($StartDate) ? date("Y-m-d",strtotime($StartDate)) : '' ?>">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label for="" class="control-label">End Date</label>
              <input type="date" class="form-control form-control-sm" autocomplete="off" name="EndDate" value="<?php echo isset($EndDate) ? date("Y-m-d",strtotime($EndDate)) : '' ?>">
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-group">
              <label for="" class="control-label">Job Assigned By</label>              
			  <?php 
				$assigners ="SELECT *,concat(ifnull(firstname, ''),' ',ifnull(lastname, '')) as name FROM users where id = ".$lid." and Company_Code='".$cc."' order by concat(firstname,' ',lastname) asc ";
				//var_dump($assigners);
				$assigners_res=mysqli_query($conn,$assigners);
				while($row=mysqli_fetch_array($assigners_res)):
				$tu=$row['name'];
				//$tid=$row['id'];
								
              	?>
				<?php endwhile; ?>
				<br><?php echo $tu; ?>
			  <input type="hidden" class="form-control form-control-sm" name="TaskUser" value="<?php echo $lid ?>" >
            </div>
          </div>
      <!--<?php //else: ?>-->
      	<!--<input type="hidden" name="manager_id" value="<?php echo $_SESSION['login_id'] ?>">-->
      <!--<?php //endif; ?>-->
          <div class="col-md-3">
            <div class="form-group">
              <label for="" class="control-label">Assign To</label>
              <select class="form-control form-control-sm select2" multiple="multiple" name="user_ids[]">
              	<option></option>
              	<?php 
              	$employees = $conn->query("SELECT *,firstname, lastname FROM users where Company_Code='$cc' order by firstname asc ");
              	//$employees = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users order by concat(firstname,' ',lastname) asc ");
              	while($row= $employees->fetch_assoc()):
              	?>
              	<option value="<?php echo $row['id'] ?>" <?php echo isset($user_ids) && in_array($row['id'],explode(',',$user_ids)) ? "selected" : '' ?>><?php echo ucwords($row['firstname']); echo'&nbsp;';echo $row['lastname'] ?></option>
              	<?php endwhile; ?>
              </select>
            </div>
          </div>
        </div>
		<div class="row">
			<div class="col-md-6">
				<?php
					/*$sql="select file_name from uploads where TaskId='$TaskId' and id=(select Max(id) from uploads where TaskId='$TaskId') order by id DESC LIMIT 1";
					var_dump($sql);
					$result=mysqli_query($conn, $sql);
					while($rows=mysqli_fetch_array($result)){
						$image=$rows[0];
					*/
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
					//}
				?>
				<div class="form-group">
					<label for="" class="control-label">Image</label>
					<div class="custom-file">
					    <!--To use multiple just add an attribute called multiple-->
                      <input type="file" class="custom-file-input" id="customFile" name="avatar[]" onchange="displayImg(this,$(this))" multiple>
                      <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
				</div>
				
			</div>			
    		<div class="col-md-6">
    		    <label for="">Image</label>
    		    <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center" style="height:70px; border:1px solid #dddddd">
					
				</div>
    		</div>
    	</div>
		</div>
		<!--<div class="row">
			<div class="col-md-12">
				<a href="javascript:void(0)" id="manage_image"><i class="fa fa-image"></i> Add Image</a>
				<?php //$tid=echo isset($taskid) ? $taskid : '' ?>
				<?php
					//$sql="select file_name from uploads where TaskId='$taskid'";					
					//$result=mysqli_query($conn, $sql);
					//while($rows=mysqli_fetch_array($result)){
						//$image=$rows[0];
				?>
				
				<div class="form-group d-flex justify-content-center">
					<img src="uploads/<?php //echo $image; ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail">
				</div>
				<style>
				img#cimg{
					height: 15vh;
					width: 15vh;
					object-fit: cover;
					border-radius: 5% 6%;
				}
				</style>
				<?php
					//}
				?>
			</div>
		</div>
		-->
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Description</label>
					<textarea name="Description" id="" cols="10" rows="10" class="summernote form-control" style="height:120px">
						<?php echo isset($Description) ? $Description : '' ?>
					</textarea>
				</div>
			</div>
		</div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="root-task">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=project_list'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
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
        uni_modal('','upload_images.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company_name']?>')
      })
</script>
-->
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company_name']?>')
      })
</script>
<script>
	$('#root-task').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_first_task',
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
						location.href = 'welcome.php?page=my_home'
					},700)
				}
			}
		})
	})
</script>