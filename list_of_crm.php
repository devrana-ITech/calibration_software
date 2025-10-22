<?php include'config/db.php' ?>
<?php
    require_once("class.cryptor.php");
?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">CRM</h2>
		    <!--<h1 class="m-0"><?php echo isset($_GET['page']) ? ucwords(str_replace("_", ' ', $_GET['page'])) : 'Home'; ?></h1>-->
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-header">
			<div class="card-tools">
				<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./welcome.php?page=create_crm"><i class="fa fa-plus"></i> Add CRM</a>
			</div>
		</div>
		<div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Description</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$level=$_SESSION['role_id'];
					    $qry = $conn->query("SELECT * from tbl_crm where delete_cd='Y' order by id DESC"); 
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					    $mid=$row['id'];
					    $mid = encryptor('encrypt', $row['id']);
					?>
					
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><b><?php echo ucwords($row['Company_Name']) ?></b>, Contact: <?php echo ucwords($row['point_of_contact']) ?>,<?php echo ucwords($row['mobile']) ?>, <?php echo ucwords($row['address']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item" href="./welcome.php?page=create_crm&id=<?php echo $mid ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_crm" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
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
	$('.view_crm').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> CRM Details","view_crm.php?id="+$(this).attr('data-id'))
	})
	$('.delete_crm').click(function(){
	_conf("Are you sure to delete this CRM?","delete_crm",[$(this).attr('data-id')])
	})
	})
	function delete_crm($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_crm',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					})

				}
			}
		})
	}
</script>