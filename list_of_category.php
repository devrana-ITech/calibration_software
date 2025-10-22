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
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_category"><i class="fa fa-plus"></i> Add Category</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Category</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$user=$_SESSION['login_id'];
				    $level=$_SESSION['type'];
					if($level=='1' && $level=='2'){
					    $qry = $conn->query("SELECT * from category WHERE flag='Y' order by catId asc");
					}else{
					    //$q="SELECT * from tbl_cat where Company_Code='$ccode' order by catId asc";echo $q;
					    $qry = $conn->query("SELECT * from category WHERE flag='Y' order by catId asc");
					}
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row['catName']) ?></b></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_project" href="./welcome.php?page=view_category&id=<?php echo $row['catId'] ?>" data-id="<?php echo $row['catId'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_category&id=<?php echo $row['catId'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_cat" href="javascript:void(0)" data-id="<?php echo $row['catId'] ?>">Delete</a>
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
	$('.view_category').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Category Details","view_branch.php?id="+$(this).attr('data-id'))
	})
	$('.delete_cat').click(function(){
	_conf("Are you sure to delete this Category?","delete_cat",[$(this).attr('data-id')])
	})
	})
	function delete_cat($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_cat',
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