<?php include('config/db.php') ?>
<?php 
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM video where newsId =".$_GET['id'] );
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
		<form action="" id="manage-video">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		<div class="col-md-6">
			<div class="form-group">
				<label for="" class="control-label">Title</label>
				<input type="text" class="form-control" name="vname" value="<?php echo isset($meta['vname']) ? $meta['vname'] : '' ?>">
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label for="" class="control-label">Video Link</label>
				<input type="text" class="form-control" name="vlink" value="<?php echo isset($meta['vlink']) ? $meta['vlink'] : '' ?>">
			</div>
		</div>
        
		<div class="col-md-6">
			<div class="form-group">
				<label for="" class="control-label">Image</label>
				<div class="custom-file">
                  <input type="file" class="custom-file-input" id="customFile" name="path[]" onchange="displayImg(this,$(this))" multiple>
                  <label class="custom-file-label" for="customFile">Choose file</label>
                </div>
			</div>
		</div>			
		<div class="col-md-6">
		    <label for="">Image</label>
		    <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center" style="height:70px; border:0px solid #dddddd">
		        <img src="<?php echo isset($meta['path']) ? 'https://tgn24.com/backend/'.$meta['path'] :'' ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
			</div>
		</div>
	</div>
    </form>
    </div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-video">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_video'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<style>
img#cimg, .circularImage{
	height: 10vh;
	width: 10vh;
	object-fit: cover;
	border-radius: 5% 5%;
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
	    
	}
</script>

<script>
	$('#manage-video').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_video',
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
						location.href = 'welcome.php?page=list_of_video'
					},750)
				}
			}
		})
	})
</script>