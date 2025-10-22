<?php include('config/db.php') ?>
<?php 
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM tbl_news_1 where newsId =".$_GET['id'] );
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
		<form action="" id="manage-news">
		<input type="hidden" name="id" value="<?php echo isset($meta['newsId']) ? $meta['newsId']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    <div class="col-md-3">
			<div class="form-group">
				<label for="name">Category Name</label>
				<select name="catName" id="cc" class="form-control" required>
				    <option value="<?php echo $meta['catName'] ?>"><?php echo $meta['catId'] ?> : <?php echo $meta['catName'] ?></option>
				    <?php
				    if($level=='1' || $level=='2'){
                        $user_1 = "SELECT * FROM category order by catId ASC" ;
                    }else{
                        $user_1 = "SELECT * FROM category order by catId ASC" ;
                    }
                    //echo $user_1;
                    $res=mysqli_query($conn,$user_1);
                    while($r=mysqli_fetch_array($res)){
                    ?>
				    <option value="<?php echo $r['catName'] ?>"><?php echo $r['catId'] ?> : <?php echo $r['catName'] ?></option>
				    <?php }  ?>
				</select>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Subcat ID</label>
				<select name="subcatId" id="branch" class="form-control" required>
				    <?php if(isset($_GET['id'])){ ?>
        		    <option value="<?php echo $meta['subcatId'] ; ?>"><?php echo $meta['subcatId'] ; ?></option>
        		    <?php } ?>
				</select>
			</div>
		</div>
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label">Title</label>
					<input type="text" class="form-control" name="newsTitle" value="<?php echo isset($meta['newsTitle']) ? $meta['newsTitle'] : '' ?>">
				</div>
			</div>
		
          
        </div>
		<div class="row">
		    <div class="col-md-2">
		        <div class="form-group">
				<label for="name">News Type</label>
				<select name="type" class="form-control" required>
				    <?php if(isset($_GET['id'])){ ?>
        		    <option value="<?php echo $meta['type'] ; ?>"><?php echo $meta['type'] ; ?></option>
        		    <?php } ?>
                    <option value="0">News</option>
				</select>
			    </div>
            </div>
            <div class="col-md-2">
		        <div class="form-group">
				<label for="name">Date</label>
				<?php 
			        $today=date('Y-m-d');
			        $d="SELECT dte from dte where created_at like '$today%'";
			    ?>
				<select name="bdate" class="form-control" required>
				    <?php
				        $bdate_res=mysqli_query($conn,$d);
				        while($meta=mysqli_fetch_array($bdate_res)){
				    ?>
        		    <option value="<?php echo $meta['dte'] ; ?>"><?php echo $meta['dte'] ; ?></option>
        		    <?php } ?>
				</select>
			    </div>
            </div>
			<div class="col-md-4">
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
				
				<div class="form-group">
					<label for="" class="control-label">Image</label>
					<div class="custom-file">
                      <input type="file" class="custom-file-input" id="customFile" name="image[]" onchange="displayImg(this,$(this))" multiple>
                      <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
				</div>
			</div>			
    		<div class="col-md-4">
    		    <label for="">Image</label>
    		    <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center" style="height:70px; border:0px solid #dddddd">
    		        <img src="<?php echo isset($meta['image']) ? 'https://tgn24.com/backend/'.$meta['image'] :'' ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
				</div>
    		</div>
    	</div>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Description</label>
					<textarea name="body" id="" cols="10" rows="10" class="summernote form-control" style="height:120px">
						<?php echo isset($meta['body']) ? $meta['body'] : '' ?>
					</textarea>
				</div>
			</div>
		</div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-news">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_news'">Cancel</button>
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
	$('#manage-news').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_news',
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
						location.href = 'welcome.php?page=list_of_news'
					},750)
				}
			}
		})
	})
</script>