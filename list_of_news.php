<?php include'config/db_connect.php' ?>
<?php
if($_GET['MKey']=='del'){
    $del="DELETE from news where newsId='".$_GET['id']."'";
    $res=mysqli_query($conn,$del);
    if($res){echo '<font color="red">Delete Success</font>';}
}
?>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_news"><i class="fa fa-plus"></i> Add News</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>News</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$user=$_SESSION['login_id'];
				    $level=$_SESSION['type'];
					if($level=='1' || $level=='2'){
					    $qry = $conn->query("SELECT * from tbl_news_1 WHERE flag='Y' order by newsId DESC");
					}else{
					    $qry = $conn->query("SELECT * from tbl_news_1 WHERE flag='Y' order by newsId DESC");
					}
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['newsTitle']) ?> | <font color="green"><?php echo ucwords($row['catName']) ?></font> | <font color="blue"><?php echo ucwords($row['subcatName']) ?></font></td>
						
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_project" href="./welcome.php?page=view_news&id=<?php echo $row['newsId'] ?>" data-id="<?php echo $row['newsId'] ?>">View</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_news&id=<?php echo $row['newsId'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=list_of_news&MKey=del&id=<?php echo $row['newsId'] ?>">Delete</a>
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
	$('.view_news').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> News Details","view_news.php?newsId="+$(this).attr('data-id'))
	})

	
	$('.delete_news').click(function(){
	_conf("Are you sure to delete this News?","delete_news",[$(this).attr('data-id')])
	})
	})
	function delete_news($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_news',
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