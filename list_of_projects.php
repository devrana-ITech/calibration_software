<?php include'config/db_connect.php' ?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <?php echo $_GET['c']?>
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_project"><i class="fa fa-plus"></i> Add Project</a>
			</div>
		</div>
		<div class="card-body">
			<table  class="table tabe-hover table-bordered"id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Image</th>
						<th>Project Name</th>
						<th>Project Location</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$level=$_SESSION['type'];
					if($level=='1' || $level=='2'){
					    //$qry = $conn->query("SELECT * from dte where flag='Y' order by id DESC");
					    
					    $qry = $conn->query("SELECT * from tucon_project");
					}else{
					    $qry = $conn->query("SELECT * from tucon_project");
					}
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td>
						  <div id="imageWrapper" class="form-group d-flex justify-content-center align-items-center" style="width:80px;height:50px;">
    		                <img src="<?php echo isset($row['img']) ? './uploads/'.$row['img'] :'' ?>" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
				            </div>  
						</td>
						<td><?php echo ucwords($row['project_name']) ?></td>
						<td><?php echo ucwords($row['project_location']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_project" href="./welcome.php?page=view_project&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_project&id=<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_project" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_project').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Date Details","view_project.php?id="+$(this).attr('data-id'))
	})
	$('.delete_project').click(function(){
	_conf("Are you sure to delete this Date?","delete_project",[$(this).attr('data-id')])
	})
	})
	function delete_project($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_project',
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
	}
</script>