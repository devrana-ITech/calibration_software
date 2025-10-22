<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM element_master where element_id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
if($_GET['action']=='del'){
$sql="DELETE from element_master where element_id =".$_GET['id'] ; 
$res=mysqli_query($conn,$sql);
}
?>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-element">
		 <?php if(empty($_GET['id'])){ }else{?>
		<input type="hidden" name="element_id" id="element_id" class="form-control" value="<?php echo $_GET['id']; ?>" >
		<?php } ?>
		<input type="hidden" name="work_sheet_id" value="<?php echo isset($_GET['wid']) ? $_GET['wid']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Element</label>
					<input type="text" class="form-control" name="element" value="<?php echo isset($meta['element']) ? $meta['element'] : '' ?>">
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Content Type</label>
					<SELECT type="text" class="form-control" name="content_type">
					    <option value="<?= isset($meta['content_type']) ?>"><?= $meta['content_type'] ?></option>
					    <option value="D">D - Dynamic</option>
					    <option value="S">S - Static</option>
					    <option value="DM">DM - Dinamic Multi-Points</option>
					    <option value="DMU">DMU - Dinamic Multi-Points/Unit</option>
					    <option value="DMP">DMP - Dinamic Multi-Points/Parameter</option>
					    <option value="DMPU">DMPU - Dinamic Multi-Points/Parameter/Unit</option>
					    <option value="DMRU">DMRU - Dinamic Multi-Points/Resolution/Unit</option>
					    <option value="DMPT">DMPT - Dinamic Multi-Points/Parameter Text</option>
					    <option value="DMPTU">DMPTU - Dinamic Multi-Points/Parameter Text/Unit</option>
					    <option value="DMMSPT">DMMSPT - Dinamic Multi-Points/Parameter Text/Master ID</option>
					    <option value="DP">DP - Dynamic Multi-Parameters</option>
					    <option value="DMS">DMS - Dynamic Points/Specific</option>
					    <option value="DMPRU">DMPRU - Dynamic Points/Params/Ranges/Unit</option>
					    <option value="PRESSURE">PRESSURE - Format for Pressure entry</option>
					    <option value="BALANCE_REPEAT">BALANCE_REPEAT - Format for Balance Repeatability entry</option>
					    <option value="BALANCE_LINEARITY">BALANCE_LINEARITY - Format for Balance Linearity entry</option>
					    <option value="BALANCE_OFF_CENTER">BALANCE_OFF_CENTER - Format for Balance Off center entry</option>
					    <option value="IRRADI">IRRADIANCE - Format for Irradiance</option>
					    <option value="MICRO_D">MICR0PIPETTE_DATA - Format for Micropipette Data</option>
					    <option value="MIC_D">MICR0METER_DATA - Format for Micropipette Data</option>
					    <option value="VOL_D">VOLUME_DATA - Format for Volume Data</option>
					</SELECT>
				</div>
			</div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-element">Update</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_elements'">Cancel</button>
    		</div>
    	</div>
	    </div>
    </div>
    <hr>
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
					    $qry = $conn->query("SELECT * from element_master where work_sheet_id='".$_GET['wid']."' order by element_id ASC");
					//echo $qry;
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td>Worksheet Id.: <?php echo ucwords($row['work_sheet_id']) ?>  | Element <?php echo ucwords($row['element_id']) ?> : <?php echo ucwords($row['element']) ?>, Type: <?php echo ucwords($row['content_type']) ?></td>
						<td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item" href="./welcome.php?page=create_element&id=<?php echo $row['element_id'] ?>&wid=<?php echo $_GET['wid'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item" href="./welcome.php?page=create_element&id=<?php echo $row['element_id'] ?>&wid=<?php echo $_GET['wid'] ?>&action=del"   onClick="alert('Are you sure to delete this item?')">Delete</a>
		                      
		                    </div>
						</td>
					</tr>
				<?php endwhile; ?>
				</tbody>
			</table>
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
    $(document).ready(function() {
    $('#cc').on('change', function() {
    var cc = this.value;
    $.ajax({
    url: "fetch_subcat_by_cat.php",
    type: "POST",
    data: {
    cc: cc
    },
    cache: false,
    success: function(result){
    $("#branch").html(result);
    }
    });
    });
    });
    </script>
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
</script>
<!--
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
-->
<script>
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<script>
	$('#manage-element').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_element',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved',"success");
					setTimeout(function(){
					    location.reload()
						//location.href = 'welcome.php?page=list_of_elements'
					},100)
				}
			}
		})
	})
</script>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_customer').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Customer Details","view_customer.php?id="+$(this).attr('data-id'))
	})
	$('.delete_element').click(function(){
	_conf("Are you sure to delete this Element?","delete_element",[$(this).attr('data-id')])
	})
	})
	function delete_element($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_element',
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
</script>