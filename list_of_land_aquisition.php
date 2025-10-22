<?php include'config/db_connect.php' ?>
<?php
if($_GET['MKey']=='del'){
    $del="DELETE from subcategory where subcatId='".$_GET['id']."'";
    $res=mysqli_query($conn,$del);
    if($res){echo '<font color="red">Delete Success</font>';}
}
?>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_land_aquisition"><i class="fa fa-plus"></i> Add Land Aquition</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Customer Name</th>
						<!--<th>Sub-Category Name</th>
						<th>Code</th>
						<th>Priority</th>-->
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$user=$_SESSION['login_id'];
				    $level=$_SESSION['type'];
					if($level=='1' || $level=='2'){
					    $qry = $conn->query("SELECT * from subcategory WHERE flag='Y' order by subcatId DESC");
					}else{
					    //$q="SELECT * from tbl_subcategory where Company_Code='$ccode' order by subcatId asc";echo $q;
					    $qry = $conn->query("SELECT * from subcategory WHERE flag='Y' order by subcatId DESC");
					}
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['catName']) ?>-<?php echo ucwords($row['subcatName']) ?></td>
						
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_project" href="./welcome.php?page=view_subcategory&id=<?php echo $row['subcatId'] ?>" data-id="<?php echo $row['subcatId'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_subcategory&id=<?php echo $row['subcatId'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=list_of_subcategory&MKey=del&id=<?php echo $row['subcatId'] ?>">Delete</a>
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
	$('.view_subcategory').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Sub-Category Details","view_subcategory.php?subId="+$(this).attr('data-id'))
	})

	
	$('.delete_subcat').click(function(){
	_conf("Are you sure to delete this Sub-Category?","delete_subcat",[$(this).attr('data-id')])
	})
	})
	function delete_subcat($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_subcat',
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