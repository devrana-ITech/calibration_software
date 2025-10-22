<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM service where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<div class="col-12">
    <div class="card">
        <div class="card-body">
              <?php
                $sn = $conn->query("SELECT service_name FROM service where id =".$_GET['id'] );
                foreach($sn->fetch_array() as $s =>$p){
            	$seta[$s] = $p;
                }
              echo'<b>';echo $seta['service_name'];echo'</b>';
              ?>
        </div>
    </div>
</div>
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
		    <!--
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label"><?php echo $meta['service_name'] ?></label>
					<input type="text" class="form-control" name="service_id" value="<?php echo $_GET['id'] ?> " readonly>
				</div>
			</div>
			
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Customer Code</label>
					<input type="text" class="form-control" name="Company_Code" value="<?php echo $_GET['cus_id'] ?>">
				</div>
			</div>
			-->
			<input type="hidden" class="form-control" name="service_id" value="<?php echo $_GET['id'] ?> " readonly>
			<div class="col-md-6">
				<div class="form-group">
					<label for="" class="control-label">Equipment ID</label>
					<Select type="text" class="form-control form-control-border select2" name="equipment_id" >
					    <?php if(isset($_GET['id'])){ ?>
					    <option value="<?php echo isset($meta['equipment_id']) ? $meta['equipment_id'] : '' ?>"><?php echo isset($meta['equipment_id']) ? $meta['equipment_id'] : '' ?></option>
					    <?php 
					    }
					        $e="SELECT id,eq_id,eq_name from equipment where eq_type='Standard'order by id DESC";
					        $e_res=mysqli_query($conn,$e);
					        while($e_row=mysqli_fetch_array($e_res)){
					    ?>
					    <option value="<?php echo $e_row['eq_id']?>"> <?php echo $e_row['id'] ?> : <?php echo $e_row['eq_name'] ?></option>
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
                      <!--
                      <th scope="col">Customer ID</th>
                      <th scope="col">Service ID</th>
                      -->
                      
                      <th scope="col">Service</th>
                      <th scope="col">Equipment</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC"; echo $q;
					    $qry = $conn->query("SELECT * from service_equipment where service_id='".$_GET['id']."' order by id DESC");
					while($row= $qry->fetch_assoc()):
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td>
                          <?php 
                            $sn="SELECT service_name from service where id='".$_GET['id']."'";
                            $res_sn=mysqli_query($conn,$sn);
                            while($row_sn= $res_sn->fetch_assoc()):
                                $service_name=$row_sn['service_name'];
                            endwhile;
                            echo ucwords($row['id']) ;echo'  : '; echo ucwords($service_name) ;
                          ?>
                      </td>
                      <td>
                          <?php //echo ucwords($row['equipment_id']) ?>
                          <?php 
                            $en="SELECT id, eq_name,eq_itentification_no from equipment where eq_id='".$row['equipment_id']."'";
                            $res_en=mysqli_query($conn,$en);
                            while($row_en= $res_en->fetch_assoc()):
                                $eq_id01=$row_en['id'];
                                $eq_name=$row_en['eq_name'];
                                $eq_itentification_no=$row_en['eq_itentification_no'];
                            endwhile;
                            echo $eq_itentification_no;echo'  : '; echo ucwords($eq_name) ; echo'  | ';echo ucwords($eq_id01) ;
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
	$('.delete_equipment_eq').click(function(){
	_conf("Are you sure to delete this Service equipment?","delete_equipment_eq",[$(this).attr('data-id')])
	})
	})
	function delete_equipment_eq($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_equipment_eq',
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