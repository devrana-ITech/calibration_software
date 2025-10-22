<?php if(!isset($conn)){ include 'config/db_connect.php'; } ?>
<?php 
if(isset($_GET['TaskId'])){
	$tid=$_GET['TaskId'];
}

if(isset($_GET['MasterKey'])){
	$qry = $conn->query("SELECT * FROM tucon_task where ParentTaskId = 0 OR ParentTaskId = '".$_GET['TaskId']."'  and id = ".$_GET['MasterKey'])->fetch_array();
	foreach($qry as $k => $v){
		$k = $v;
	}
}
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
	        $query_1="select file_name from tucon_uploads where TaskId='".$_GET['TaskId']."'";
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
        	$query="select ProjectName, StartDate, EndDate, Description from tucon_task where TaskId='".$_GET['TaskId']."'";
        	$result=mysqli_query($conn, $query);
        	$rootProject = null;
        	while($rows=mysqli_fetch_array($result)){
        	    $ProjectName=$rows[0];
        	    $sdate=$rows[1];
        	    $edate=$rows[2];
        	    $body=strip_tags($rows[3]);
        	    $rootProject = $rows;
        	}
        	echo '<b>';echo isset($ProjectName) ? $ProjectName : '';echo'</b>';
        ?>
        </h4>
        <?php
		$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);							  
		$desc = strtr(html_entity_decode($body),$trans);
		$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
	    ?>
	    <?php echo $body ?>
        <?php //echo isset($body) ? $body : ''; ?><br>
        <b class="border-bottom border-primary">Assigned By</b> : 
		<?php
		if(isset($_GET['MasterKey'])){
    	$pid=$_GET['MasterKey'];
		}
			$assignedBy="SELECT * FROM tucon_task where id = '$pid'";
			$result=mysqli_query($conn,$assignedBy);
			while($rs=mysqli_fetch_array($result)){
				$masterid=$rs['TaskUser'];
				$StartDate=$rs['StartDate'];
				$EndDate=$rs['EndDate'];
				$at=$rs['user_ids'];
			}
			$u="select concat(firstname,' ',lastname) as name from users where id='$masterid'";
			$re=mysqli_query($conn, $u);
			while($rw=mysqli_fetch_array($re)){
				$n=$rw['name'];				
			}
			
			$ast="select concat(firstname,' ',lastname) as name1 from users where id='$at'";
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
	<form action="#" id="sub-task-creation" method="post">
		<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : '' ?>">
		<input type="hidden" name="MasterKey" value="<?php echo isset($_GET['MasterKey']) ? $_GET['MasterKey'] : '' ?>">
		<input type="hidden" name="ParentTaskId" value="<?php echo isset($_GET['TaskId']) ? $_GET['TaskId'] : '' ?>">
		<input type="hidden" name="dte" value="<?php $today = date("d-m-Y"); echo $today; ?>">
		<input type="hidden" name="ip" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
		<input type="hidden" name="TaskUser" value="<?php echo $_SESSION['login_id']; ?>">
		<input type="hidden" name="Company_Code" value="<?php echo $cc ?>">
		<input type="hidden" name="company" value="<?php echo $company ?>">
		<div class="row">
			<div class="col-md-4">
            <div class="form-group">
              <label for="" class="control-label">Title</label>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="ProjectName" placeholder="New Title" required>
            </div>
          </div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="">New Task Id</label>	
					<?php
						$sql="select TaskRootId from tucon_task where id='".$_GET['MasterKey']."'"; //echo $sql;
						$res=mysqli_query($conn,$sql);
						while($rws=mysqli_fetch_array($res)){
							$RootTaskId=$rws['TaskRootId'];
						}
						//echo $RootTaskId;
					?>
					<input type="hidden" class="form-control form-control-sm" name="TaskRootId" value="<?php echo $RootTaskId; ?>">
					<?php 
					//echo rand(0, 15); 
					$ntid= $_GET['noyaTaskId'];
					$r=1;
					
					if(isset($_GET['action'])){
						$action=$_GET['action'];
					}
					
					if($action==0){
						$tsql="select ParentTaskId, record from tucon_task where TaskId='".$ntid."'";
					}else{
						$tsql="select ParentTaskId, record from tucon_task where TaskId='".$tid."'";
					}
					//var_dump($tsql);
						$tres=mysqli_query($conn,$tsql);
						while($trw=mysqli_fetch_array($tres)){
							$ptid=$trw['ParentTaskId'];
							$rcd=$trw['record'];
						}
						//echo $ptid;
						//echo $ptid; echo '&nbsp;'; echo $rcd;echo '&nbsp;'; echo $RootTaskId;
						//$ptid_1=isset($ptid)?$ptid:'';
						//$rcd_1=isset($rcd)?$rcd:'';
						$rec="select record from tucon_task where id=(SELECT MAX(id) from tucon_task where ParentTaskId='".$_GET['TaskId']."')"; //echo $rec;
						$rec_res=mysqli_query($conn, $rec);
						while($rec_row=mysqli_fetch_array($rec_res)){
							$rcd=$rec_row['record'];
						}
						//echo $rcd;
						//echo $ptid;
						if($ptid==0){
							$r=1;						
						}else{
							$r=$rcd+1;
						}
						$r=$rcd+1;
					echo $r;
					?>
					<?php 
						//echo $rcd;
						//$ntid=isset($_GET['TaskId']) ? $_GET['TaskId'] : ''.'"-"'.$r;
						$t=$_GET['TaskId'];
						$ntid=$t.'-'.$r;
					?>
					<input type="hidden" class="form-control form-control-sm" name="record" value="<?php echo $r; ?>">					
					<input type="hidden" class="form-control form-control-sm" name="TaskId" value="<?php echo $ntid; ?>"	required>
					<input type="text" class="form-control form-control-sm" name="TaskId" value="<?php echo $ntid; ?>"	disabled>
				</div>
			</div>
			<div class="col-md-1">
				<div class="form-group">
					<label for="">Weight</label>
					<?php 					
						$weight="select weight from tucon_task where TaskId='$tid'";
						//var_dump($weight);
						$weight_result=mysqli_query($conn,$weight);
						while($weight_row=mysqli_fetch_array($weight_result)){
							$rweight=$weight_row[0];
						}
						//echo $rweight;
						$tweight_1="select sum(weight) as weii from tucon_task where ParentTaskId='$tid' and flag=1";
						//var_dump($tweight_1);
						$tres_1=mysqli_query($conn, $tweight_1);
						while($trow_1=mysqli_fetch_array($tres_1)){
							$djob1=$trow_1['weii'];
						}
						
						$tweight="select sum(weight_1) as wei from tucon_task where ParentTaskId='$tid'";
						$tres=mysqli_query($conn, $tweight);
						while($trow=mysqli_fetch_array($tres)){
							$djob=$trow['wei'];
						}
						$restjob=100- $djob;
					?>
					<input type="text" class="form-control form-control-sm" name="weight_1" value="<?php echo isset($restjob) ? $restjob : '' ?>" required>
					<?php 		
						if ($restjob==0){
							echo"<script> window.location='./welcome.php'</script>";
						}
					?>
					<?php if (isset($_GET['weight']) >> 0) { $restj=$rweight-$djob1; ?>					
					<input type="hidden" class="form-control form-control-sm" name="weight" value="<?php echo isset($restj) ? $restj : '' ?>" required>
					<?php }else{?>
					<?php } ?>
				</div>
			</div>
			<div class="col-md-1">
				<div class="form-group">
					<label for="">Value</label>
					<input type="text" class="form-control form-control-sm" name="value" required>
				</div>
			</div>
			<div class="col-md-2">
            <div class="form-group">
              <label for="" class="control-label">Start Date</label>
              <input id="startingDate" type="date" class="form-control form-control-sm" autocomplete="off" name="StartDate" min="<?php echo $rootProject['StartDate'];?>" max="<?php echo $rootProject['EndDate'];?>" value="<?php echo isset($rootProject['StartDate']) ? $rootProject['StartDate'] : '' ?>">
            </div>
          </div>
          <div class="col-md-2">
            <div class="form-group">
              <label for="" class="control-label">End Date</label>
              <input id="endingDate" type="date" class="form-control form-control-sm" autocomplete="off" name="EndDate" min="<?php echo $rootProject['StartDate'];?>" max="<?php echo $rootProject['EndDate'];?>" value="<?php echo isset($rootProject['EndDate']) ? $rootProject['EndDate'] : '' ?>" 
                
                />
            </div>
          </div>
		</div>
		<div class="row">
			<div class="col-md-6">				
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
    		    <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center img" style="height:70px; border:1px solid #dddddd">
					
				</div>
    		</div>
    	</div>
		<!--
		<div class="row">
			<div class="col-md-12">
				<a href="javascript:void(0)" id="manage_image"><i class="fa fa-cog"></i> Add Image</a>
				<?php
					/*$sql="select file_name from uploads where TaskId='$ntid'";
					//var_dump($sql);
					$result=mysqli_query($conn, $sql);
					while($rows=mysqli_fetch_array($result)){
						$image=$rows[0];
						*/
				?>
				
				<style>
				img#cimg{
					height: 15vh;
					width: 15vh;
					object-fit: cover;
					border-radius: 100% 100%;
				}
				</style>
				<?php
					//}
				?>
			</div>
		</div>
		-->
		<div class="row">
			<div class="col-md-9">
				<div class="form-group">
					<label for="">Description</label>
					<input type="text" class="form-control form-control-sm" name="Description" value="<?php echo isset($Description) ? $Description : '' ?>" required>					
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					  <label for="" class="control-label">Assign To</label>
					  <select class="form-control form-control-sm select2" name="user_ids">
						<option></option>
						<?php 
						$employees = $conn->query("SELECT *,concat(ifnull(firstname, ''),' ',ifnull(lastname, '')) as name FROM users where Company_Code='".$cc."' order by concat(firstname,' ',lastname) asc ");
						//$employees = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users order by concat(firstname,' ',lastname) asc "); 
						while($row= $employees->fetch_assoc()):
						?>
						<option value="<?php echo $row['id'] ?>" <?php echo isset($user_ids) && in_array($row['id'],explode(',',$user_ids)) ? "selected" : '' ?>><?php echo ucwords($row['firstname']); echo'&nbsp;';echo $row['lastname'] ?></option>
						<?php endwhile; ?>
					  </select>
				</div>
			</div>
		</div>
		<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button id="submitButton" class="btn btn-flat  bg-gradient-primary mx-2" type="submit">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=root_task'">Cancel</button>
    		</div>
    	</div>
		
	</form>
</div>
<div class="container-fluid">
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>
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
        $(document).on("change", "#startingDate", function(e){
            let startingDate = $("#startingDate").val();
            $("#endingDate").attr('min', startingDate);
            /*let endingDate = $("#endingDate").val();
            if(endingDate < startingDate) {
                alert('Ending date can\'t be smaller than starting date');
                $("#endingDate").val('');
                return;
            }*/
            
        })
    })
</script>
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $ntid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<!--
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $ntid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
-->
<script>
	$(document).ready(function(){
		$(document).on("submit", "#sub-task-creation", function(e) {
            e.preventDefault();
			//console.log(1111);
			//alert(111111111111111);
			//return;
            start_load();
            $.ajax({
                url: 'sub_task_save.php',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                success: function(resp) {
					if(resp == 1){
						alert_toast('Data successfully saved',"success");
						setTimeout(function(){
							location.reload()
						},10)
						
					}
					end_load();
				}
			})
		})
	})
</script>

<script>

	$('.summernote').summernote({
        height: 200,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontname', [ 'fontname' ] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'color', [ 'color' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'table', [ 'table' ] ],
            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
        ]
    })
     })
    
    
	
	
	
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script>