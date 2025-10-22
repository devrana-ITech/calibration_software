<?php 
include('config/db.php');
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM subcategory where subcatId =".$_GET['id'] );

/*else{
    //$q="SELECT * FROM tbl_cat where Company_Code='$ccode'";echo $q;
    $user = $conn->query("SELECT * FROM tbl_subcategory where Company_Code='$ccode' order by priority ASC" );
}
*/
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>

<div class="container-fluid">
	<div id="msg"></div>	
	<form action="" id="manage-subcat">
		<input type="hidden" name="id" value="<?php echo isset($meta['subcatId']) ? $meta['subcatId']: '' ?>">
				<?php 
				    $ip=$_SERVER['REMOTE_ADDR']; 
				    $t=date("Y-m-d h:i:s");
				    $user=$_SESSION['login_id'];
				    $level=$_SESSION['type'];
				?>
				
				<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $user ?>" >
				<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
				<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
				<?php if(isset($meta['id'])!= ''){ ?>
				<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
				<?php } ?>
    <div class="row">
        
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Category Name</label>
				<select name="catName" id="catName" class="form-control" required>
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
				<label for="name">Subcat Name</label>
				<input type="text" name="subcatName" id="subcatName" class="form-control" value="<?php echo isset($meta['subcatName']) ? $meta['subcatName']: '' ?>">
			</div>
		</div>
		
		<div class="col-md-3">
			<div class="form-group">
				<label for="name">Active?</label>
				<select name="flag" id="flag" class="form-control">
				    <?php if(isset($id)){?>
				    <option selected value="<?php echo $meta['flag']?>"><?php echo $meta['flag']?> </option>
				    <?php }?>
				    <option value="Y">Y</option>
				    <option value="N">N</option>
				</select>
			</div>
		</div>
		
	</div>
	</form>
    <div class="col-md-12">
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<input type="submit" class="btn btn-flat  bg-gradient-primary mx-2" form="manage-subcat" value="Save">
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_category'">Cancel</button>
    		</div>
    	</div>
	</div>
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
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
        	$('#cimg').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}
$('#manage-subcat').submit(function(e){
		e.preventDefault();
		start_load()
		$.ajax({
			url:'ajax.php?action=save_subcat',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp ==1){
					alert_toast("Data successfully saved",'success')
					setTimeout(function(){
						location.replace('welcome.php?page=list_of_subcategory')
					},500)
				}
			}
		})
	})
</script>
