<?php 
    include'config/db_connect.php' ;
    $company=$_SESSION['company_name'];
?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
           <h2 class="m-0">Employees</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=new_user"><i class="fa fa-plus"></i> Add New User</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr >
						<th class="text-center">#</th>
						<th>Name</th>
						<th>Email</th>
						<th class="text-center">Role ID</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$type = array('',"Admin","Manager","Asst. Manager","Staff");
					//$q="SELECT * FROM users where Company_Code='".$_SESSION['company_session']."'"; echo $q;
					$qry = $conn->query("SELECT * FROM users where Company_Code='".$_SESSION['company_session']."' order by id asc");
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row['name']) ?></b></td>
						<td><b><?php echo $row['email'] ?></b></td>
						<td align="center">
						    <?php
						    $role=$row['role_id']; //echo $role;
    					        $depN="SELECT DeptName,Subsidiary,id from department where Company_Code='".$_SESSION['company_session']."' AND id='".$role."'"; //echo $depN;
    					        $dep_resN=mysqli_query($conn,$depN);
    					        while($dep_rowN=mysqli_fetch_array($dep_resN)){
    					    ?>
						    <b><?php echo $role ?></b>
						    <?php } ?>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_user" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=edit_user&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this user?');" href="./welcome.php?page=delete_user&id=<?php echo $row['id'] ?>">Delete</a>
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
			url:'delete_user.php',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},100)
				}
			}
		})
	}
	/*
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
					},500)
				}
			}
		})
	}*/
</script>