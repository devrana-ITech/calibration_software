<?php 
include 'config/db_connect.php';
if(isset($_GET['id'])){
	$qry = $conn->query("SELECT * FROM task where id = ".$_GET['id'])->fetch_array();
	foreach($qry as $k => $v){
		$$k = $v;
	}
}
?>
<?php
//$weight=$row['weight'];
//$value=$row['Value'];
$user=$_SESSION['login_id'];
$pid=$_GET['id'];
//from Status
$query_status="select * from status where user='$user' and ProjectId='$pid'";
//var_dump($query_status);
$rs_query=mysqli_query($conn,$query_status);
while($rw_query=mysqli_fetch_array($rs_query)){
	$status=$rw_query['StatusName'];
}
if($rs_query){
	echo'';
}else{

$today = date("d-m-Y");
$ip=$_SERVER['REMOTE_ADDR'];
$user=$_SESSION['login_id'];
$insert="insert into status (ProjectId, StatusName, StatusWeight, StatusValue,dte,ip,user)
values($pid, 'Viewed','$weight','$Value','$today','$ip','$user')";
$rs_insert=mysqli_query($conn, $insert);
}
?>
<div class="container-fluid">
	<dl>
		<dt><b class="border-bottom border-primary">Task</b></dt>
		<dd><?php echo ucwords($TaskId) ?></dd>
	</dl>
	<dl>
		<dt><b class="border-bottom border-primary">Task Assigned By</b></dt>
		<?php
			$assignedBy="SELECT TaskUser FROM task where id = ".$_GET['id'];
			//var_dump($assignedBy);
			$result=mysqli_query($conn,$assignedBy);
			while($rs=mysqli_fetch_array($result)){
				$masterid=$rs['0'];
			}
			$u="select concat(firstname,' ',lastname) as name from users where id='$masterid'";
			$re=mysqli_query($conn, $u);
			while($rw=mysqli_fetch_array($re)){
				$n=$rw['name'];				
			}
		?>
		<dd><?php echo ucwords($n) ?></dd>
		
		<dt><b class="border-bottom border-primary">Task Assigned To</b></dt>
		<?php $tid=($TaskId) ?>
		<?php
			$team_members = "SELECT user_ids from task where TaskId='$tid'";
			//var_dump($team_members);
			$res=mysqli_query($conn, $team_members);
			while($row=mysqli_fetch_array($res)){
				$users=$row[0];
				//echo $users;
												
				$uimg="select concat(firstname,' ',lastname) as name from users where id IN ($users)";													
				//var_dump($uimg);
				$ures=mysqli_query($conn,$uimg);
					while($urow=mysqli_fetch_array($ures)){
						$names=$urow['0'];
						?><dd>
						<?php echo ucwords($names) ?></dd>
						<?php
					}
			}
		?>
		
	</dl>
	<dl>
		<dt><b class="border-bottom border-primary">Status</b></dt>
		<dd>
			<?php 
			$sql="select StatusName, user from status where ProjectId='$id' order by id DESC";
			$result=mysqli_query($conn,$sql);
			while($rw=mysqli_fetch_array($result)){
				$sts=$rw['StatusName'];
				$job_user=$rw['user'];
			
			echo 'User ID: ';echo isset($sts) ? $job_user : '';echo'&nbsp;and&nbsp;';
			echo 'Done Job: ';echo'<font color="blue">';echo isset($sts) ? $sts : ''; echo'%';echo'<br>';echo'</font>';
			}
        	/*if($status == "Viewed"){
		  		echo "<span class='badge badge-secondary'>Pending</span>";
        	}elseif($status == 2){
		  		echo "<span class='badge badge-primary'>On-Progress</span>";
        	}elseif($status == 3){
		  		echo "<span class='badge badge-success'>Done</span>";
        	}*/
        	?>
		</dd>
	</dl>
	<dl>
		<dt><b class="border-bottom border-primary">Description</b></dt>
		<dd><?php echo html_entity_decode($Description) ?></dd>
	</dl>	
</div>
<div class="col-md-12">
	<div class="card">
		<div class="card-header">
			<b>Members Progress/Activity</b>
				<div class="card-tools">
					<a class="btn btn-primary bg-gradient-primary btn-sm" href="./welcome.php?page=manage_task&id=<?php echo $pid; ?>&f_action"><i class="fa fa-plus"></i>Manage Task</a>
				</div>
		</div>
	</div>
</div>