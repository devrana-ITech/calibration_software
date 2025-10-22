<?php 
include('../config/db.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM users where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<style>
    .rootTask {
    background-color: honeydew;
 }
</style>
<div class="col-lg-12">
	<div class="row">
		<?php
			$i = 1;
			$sql="SELECT * from communication where RecvId='".$_SESSION['login_id']."' order by id DESC";
			$res=mysqli_query($conn,$sql);
			while($row=mysqli_fetch_array($res)):
				$TaskId=$row['TaskId'];
				$message=$row['message'];
				//$sts=$row['status'];
				$SenderId=$row['SenderId'];				
			
		?>
		<div class="col-12 col-sm-4 col-md-4">
            <div class="small-box <?php echo $row['status']==0 ? 'rootTask' : 'bg-light';?> shadow-sm border">
              <div class="inner">
			  <?php if ($row['status']==0 ){ ?><h6 style="font-weight:bold; color:blue">
			  <?php }else{?><h6><?php } ?>                
				<?php
					if(strlen($message)>50){
						$message=substr($message,0,20).'...';
					}
					echo $message; 
				?>
				</h6>
				Sender:
				<?php 
					$sder1="select concat(firstname,' ',lastname) as name FROM users where id='$SenderId'";
					$sder_res1=mysqli_query($conn,$sder1);
					while($sder_row1=mysqli_fetch_array($sder_res1)){
						$name1=$sder_row1['name'];
					}
					echo $name1; 
					
				?>
                <p>
				Task ID: <b><?php echo $row['TaskId']; ?></b><br>
				<small style="color:#03177D">Date: <b><?php echo $row['dte']; ?></b></small>
				</p>
				
				<p><?php //echo $row['ProjectName']; ?>
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=read_notification&MasterKey=<?php echo $id; ?>" data-id="<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">Read</a>
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=reply_sender&replyto=<?php echo $SenderId; ?>&MasterKey=<?php echo $id; ?>&f_action=&TaskId=<?php echo $TaskId; ?>" data-id="<?php echo $row['id'] ?>">Reply</a>
				
				</p>
              </div>
			  
              <div class="icon">
                <i class="fa fa-layer-group"></i>
              </div>
            </div>
        </div>
		<?php endwhile; ?>
	</div>
</div>



<div class="col-lg-12">
	<div class="card card-outline card-success">
	<!--	
		<div class="card-header">
			<div class="card-tools" style="height:30px">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=new_user"><i class="fa fa-plus"></i> Add New User</a>	
			</div>
		</div>
	-->
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Name</th>
						<th>TaskI D</th>
						<th>Sender</th>
						<th>Date</th>
						<th>Message</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					/*$i = 1;
					$type = array('',"Admin","Project Manager","Employee");
					$qry = $conn->query("SELECT *,concat(firstname,' ',lastname) as name FROM users order by concat(firstname,' ',lastname) asc");
					while($row= $qry->fetch_assoc()):
					*/
					?>
					<?php
					$i = 1;
					$sql_1="SELECT * from communication where RecvId='".$_SESSION['login_id']."' order by id DESC";
					//$sql_1="SELECT * from communication where RecvId='".$_SESSION['login_id']."' and status=0 ";
					  //var_dump($sql_1);
					  $res_1=mysqli_query($conn,$sql_1);
					  while($row_1=mysqli_fetch_array($res_1)):
						  $id=$row_1['id'];
						  $comp=$row_1['ComId'];
						  $TaskId=$row_1['TaskId'];
						  $SenderId=$row_1['SenderId'];
						  $RecvId=$row_1['RecvId'];
						  $dte=$row_1['dte'];
						  $message=$row_1['message'];
						  $sts=$row_1['status'];
					?>
					<?php
						if($sts=='0'){
					?>
					<tr style="background-color:#ebebeb; font-weight:bold">
					<?php }else{ ?>
					<tr>
					<?php } ?>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row_1['ComId']) ?></b></td>
						<td><b><?php echo $TaskId ?></b></td>
						<td>
							<?php 
								$sder="select concat(firstname,' ',lastname) as name FROM users where id='$SenderId'";
								$sder_res=mysqli_query($conn,$sder);
								while($sder_row=mysqli_fetch_array($sder_res)){
									$name=$sder_row[0];
								}
							echo $name; 
							?>
						</td>
						<td ><?php echo $dte; ?></td>
						<td>
						<?php 
							if(strlen($message)>50){
								$message=substr($message,0,30).'...';
							}
							echo $message; 
						?>
						</td>	
						
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_user" href="./welcome.php?page=read_notification&MasterKey=<?php echo $id; ?>">Read</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=reply_sender&replyto=<?php echo $SenderId; ?>&MasterKey=<?php echo $id; ?>&f_action=&TaskId=<?php echo $TaskId; ?>">Reply</a>
		                      
		                    </div>
						</td>
					</tr>	
				<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>


<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_user').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> User Details","view_user.php?id="+$(this).attr('data-id'))
	})
	$('.delete_user').click(function(){
	_conf("Are you sure to delete this user?","delete_user",[$(this).attr('data-id')])
	})
	})
	function delete_user($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_user',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>
