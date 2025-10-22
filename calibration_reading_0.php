<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_order_chd where order_mst_id =".$_GET['work_order_id']);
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
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-2 text-center" style="border-right:1px solid #ccc;padding: 10px 0;"><img src="uploads/iso.gif" height="100px"></div>
        <div class="col-md-4 border-end text-center" style="border-right:1px solid #ccc;padding: 30px 0;"><h4>Calibration Certificate</h4></div>
        <div class="col-md-2 text-center" style="border-right:1px solid #ccc;padding: 10px 0;"><img src="uploads/dysin_logo.gif" height="100px"></div>
        <div class="col-md-4 border-end" ><h3>DYSIN Internation Ltd</h3>Calibration Laboratory<br>2/K, Road-04,Plot-19, Rupnagar I/A<br>Mirpur, Dhaka-1216</div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-9" style="border-right:1px solid #ccc;">Form </div>
        <div class="col-md-3"></div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3">Certificate No: </div><div class="col-md-3"></div>
        <div class="col-md-3">Date of Issue:</div><div class="col-md-3">
            <?php
                $orgDate = $meta['issue_date'];  
                $newDate = date("d-m-Y", strtotime($orgDate));  
                echo $newDate;
            ?>
        </div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3">Date of Calibration: </div>
        <div class="col-md-3">
            <?php
                $orgDate1 = $meta['due_date'];  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
            ?>
        </div>
        <div class="col-md-3">Reco Due Date:</div>
        <div class="col-md-3">
            <?php
                $orgDate1 = $meta['due_date'];  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
            ?>
        </div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-6" style="border-right:1px solid #ccc;">CustomerName and  Address </div>
        <div class="col-md-3" style="border-right:1px solid #ccc">Receipt No.:</div>
        <div class="col-md-3"></div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-6" style="border-right:1px solid #ccc;">
            <?php
            $add="SELECT address from customer where cus_company_code='".$meta['customer_id']."'";
            $resa=mysqli_query($conn,$add);
            while($a_r=mysqli_fetch_array($resa)){
                echo $a_r['address']; 
            }
            ?>
            </div>
        <div class="col-md-3" style="border-right:1px solid #ccc">
            Date of Receipt :<br>
            Condition of Receipt :<br>
            Location :
        </div>
        <div class="col-md-3">
            <?php 
                echo $newDate1;echo'<br>';
                echo 'Saisfactory';echo'<br>';
                echo 'Calibration Lab';
            ?>
        </div>
    </div>
</div>
<div style="height:15px"></div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-raw-data">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="entry_by" id="user" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
			<input type="hidden" class="form-control" name="order_no" value="<?php echo isset($meta['order_mst_id']) ? $meta['order_mst_id'] : '' ?>">
			<input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($meta['id']) ? $meta['id'] : '' ?>">
			<input type="hidden" class="form-control" name="service_id" value="<?php echo isset($meta['service_id']) ? $meta['service_id'] : '' ?>">
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Parameter</label>
					<input type="text" class="form-control" name="parameter_name" value="<?php echo isset($meta['parameter_name']) ? $meta['parameter_name'] : '' ?>">
				</div>
			</div>
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Standard Value</label>
					<input type="text" class="form-control" name="std_e_id" value="<?php echo isset($meta['std_e_id']) ? $meta['std_e_id'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">UUC Value</label>
					<input type="text" class="form-control" name="uuc_e_id" value="<?php echo isset($meta['uuc_e_id']) ? $meta['uuc_e_id'] : '' ?>">
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Action</label>
					<button class="form-control btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data">Add</button>
				</div>
			</div>
			
			<input type="hidden" class="form-control" name="work_instruction_no" value="<?php echo isset($meta['work_instruction_no']) ? $meta['work_instruction_no'] : '' ?>">
			<input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id'] : '' ?>">
			<input type="hidden" class="form-control" name="checked_by" value="<?php echo isset($meta['checked_by']) ? $meta['checked_by'] : '' ?>">
			<input type="hidden" class="form-control" name="reading_frequence_no" value="<?php echo isset($meta['reading_frequence_no']) ? $meta['reading_frequence_no'] : '' ?>">
			<input type="hidden" class="form-control" name="value" value="0.00">
			
        </div>
        </form>
    	</div>
    	<!--
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_account_head'">Cancel</button>
    		</div>
    	</div>
    	-->
	</div>
</div>

		        <table class="table table-success table-striped" style="border-radius:6px;">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Parameter</th>
                      <th scope="col">Standard</th>
                      <th scope="col">UUC</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					$qry = $conn->query("SELECT * from raw_data where order_no='".$meta['order_mst_id']."' order by id ASC");
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['parameter_name']; ?></td>
                      <td><?php echo $row['std_e_id']; ?></td>
                      <td><?php echo $row['uuc_e_id']; ?></td>
                    </tr>
					<?php endwhile ?>
                   </tbody>
                </table>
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
	$('#manage-raw-data').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_raw_data',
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
					},500)
				}
			}
		})
	})
</script>
