<?php
if(isset($_GET['MasterKey'])){
    	$MasterKey=$_GET['MasterKey'];
    }
$update="update communication set status='1' where id='$MasterKey'";
$res_update=mysqli_query($conn,$update);
$sql="SELECT * from communication where id='$MasterKey'";
	//var_dump($sql_1);
	$res_1=mysqli_query($conn,$sql);
		while($row_1=mysqli_fetch_array($res_1)){
			//$id=$row_1['id'];
			$comp=$row_1['ComId'];
			$TaskId=$row_1['TaskId'];
			$SenderId=$row_1['SenderId'];
			$RecvId=$row_1['RecvId'];
			$dte=$row_1['dte'];
			$message=$row_1['message'];
		}
if($_GET['page'] == 'reply_user') {
		$id = '';
	}



//echo $MasterKey;

?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_reply">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				<div class="row">
					<div class="col-md-6 border-right">
						<div class="form-group">
							Reply To: <b>
							<?php 
							$replyto="SELECT *,concat(firstname,' ',lastname) as name FROM users where id='$SenderId' ";
							$replyto_result=mysqli_query($conn,$replyto);
							while($replyto_row=mysqli_fetch_array($replyto_result)){
								$SenderName=$replyto_row['name'];
							}
							echo $SenderName; 
							$dte = date("d-m-Y");
							$t=date('h:i:s', time());
							?></b><br>
							Reply to TaskId: <b><?php echo $TaskId; ?></b>
							<p><?php echo $message; ?></p>
							<input type="hidden" name="TaskId" value="<?php echo $TaskId ?>">
							<input type="hidden" name="SenderId" value="<?php echo $SenderId ?>">
							<input type="hidden" name="RecvId" value="<?php echo $RecvId ?>">
							<input type="hidden" name="RecvId" value="<?php echo $RecvId ?>">
							<input type="hidden" name="status" value="0">
							<input type="hidden" name="dte" value="<?php echo $dte ?>">
							<input type="hidden" name="time" value="<?php echo $t ?>">
							<input type="hidden" name="ComId" value="<?php echo $comp ?>">
							
						</div>
					</div>
					<div class="col-md-6">						
						<div class="form-group">
							<label for="" class="control-label">Send Message</label>							
							<textarea name="message" cols="100%" rows="5" class="form-control form-control-sm"></textarea>
						</div>
					
						<div class="form-group">
							<label for="" class="control-label">Avatar</label>
							<div class="custom-file">
								<input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
								<label class="custom-file-label" for="customFile">Choose file</label>
							</div>
						</div>
						<div class="form-group d-flex justify-content-center align-items-center">
								<img src="<?php echo isset($avatar) ? 'assets/uploads/'.$avatar :'' ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail ">
						</div>
					</div>
				<hr>
				<div style="height:10px"></div>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2">Save</button>
					<button class="btn btn-secondary" type="button" onclick="location.href = 'welcome.php?page=user_list'">Cancel</button>
				</div>
			</form>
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
	$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val()
		var cpass = $('[name="cpass"]').val()
		if(cpass == '' ||pass == ''){
			$('#pass_match').attr('data-status','')
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
			}
		}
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
	$('#manage_reply').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		
		$.ajax({
			url:'ajax.php?action=save_reply',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('welcome.php?page=notifications')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
					$('[name="email"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>