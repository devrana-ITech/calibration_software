<?php include('config/db.php') ?>
<?php
//$q="SELECT * FROM equipment where id =".$_GET['id']; echo $q;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM equipment where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-service-eq">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
		    
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label"><?php echo $meta['eq_name']; ?></label>
					<input type="text" class="form-control" name="equipment_id" value="<?php echo $meta['eq_id'] ?>" readonly>
				</div>
			</div>
			<!--
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Customer Code</label>
					<input type="text" class="form-control" name="Company_Code" value="<?php echo $_GET['cus_id'] ?>">
				</div>
			</div>
			-->
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label">Service</label>
					<Select type="text" class="form-control" name="service_id">
					    <?php if(isset($_GET['id'])){ ?>
					    <option value="<?php echo isset($meta['equipment_id']) ? $meta['equipment_id'] : '' ?>"><?php echo isset($meta['equipment_id']) ? $meta['equipment_id'] : '' ?></option>
					    <?php 
					    }
					        $e="SELECT id,service_name from service order by id DESC";
					        $e_res=mysqli_query($conn,$e);
					        while($e_row=mysqli_fetch_array($e_res)){
					    ?>
					    <option value="<?php echo $e_row['id']?>"> <?php echo $e_row['id'] ?> : <?php echo $e_row['service_name'] ?></option>
					    <?php } ?>
					 </select>
				</div>
			</div>
			
        </div>
        </form>
    	</div>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-service-eq">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_services'">Cancel</button>
    		</div>
    	</div>
	</div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		    <div class="row">
		        <table class="table table-success table-striped">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Equipment ID</th>
                      <th scope="col">Service ID</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from service_equipment where Company_Code='".$_GET['cid']."' AND equipment_id='".$_GET['eqid']."' order by id DESC"; echo $q;
					    $qry = $conn->query("SELECT * from service_equipment where Company_Code='".$_GET['cid']."' AND equipment_id='".$_GET['eqid']."' order by id DESC");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td>
                          <?php
                            $ser = $conn->query("SELECT id,service_name from service where id ='".$row['service_id']."'" );
                            foreach($ser->fetch_array() as $s =>$p){
	                        $seta[$s] = $p;
                            }
                            echo ucwords($row['service_id']); echo ':'; echo ucwords($seta['service_name']);
                          ?>
                      </td>
                      <td>
                            <?php
                            //$e="SELECT eq_name from equipment where eq_id ='".$row['equipment_id']."'" ; echo $e; 
                            $eqn = $conn->query("SELECT eq_name from equipment where eq_id ='".$row['equipment_id']."'" );
                            foreach($eqn->fetch_array() as $e =>$f){
	                        $eta[$e] = $f;
                            }
                            echo ucwords($row['equipment_id']); echo ':'; echo ucwords($eta['eq_name']);
                          ?>
                      </td>
                      <td><a class="delete_equipment_eq" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a></td>
                    </tr>
                    <?php endwhile ?>
                   </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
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
	    if (input.files && input.files.length > 0) {
	        for(let i = 0; i < input.files.length; i++){
	            let reader = new FileReader();
    	        reader.onload = function (e) {
    	            let imgElement = document.createElement('img');
    	            imgElement.setAttribute("class", "img-fluid img-thumbnail circularImage");
    	            imgElement.setAttribute("src", e.target.result);
    	            $("#imageWrapper").append(imgElement);
    	        	//$('#cimg').attr('src', e.target.result);
    	        }
    	        reader.readAsDataURL(input.files[i]);
	        }
	        
	    }
	    /*if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }*/
	}
</script>

<script>
	$('#manage-service-eq').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_service_eq',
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
						//location.href = 'welcome.php?page=list_of_services'
						location.reload()
					},750)
				}
			}
		})
	})
</script>
<script>
$(document).ready(function(){
		$('#list').dataTable()
	$('.view_date').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Date Details","view_date.php?id="+$(this).attr('data-id'))
	})
	$('.delete_service_eq').click(function(){
	_conf("Are you sure to delete this Service equipment?","delete_service_eq",[$(this).attr('data-id')])
	})
	})
	function delete_service_eq($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_service_eq',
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