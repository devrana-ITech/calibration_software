<?php include('config/db.php') ?>
<?php
session_start();

if(isset($_GET['oid'])){
    $user = $conn->query("SELECT e.id, e.eq_name, se.equipment_id from equipment e, `service_equipment` se   
	where e.eq_type='Standard' and 
    e.eq_id=se.equipment_id AND
    se.service_id = '".$_GET['sid']."'" );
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
		<form action="" id="update-eq">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id']; ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		
		<input type="hidden" name="order_no" id="order_no" class="form-control" value="<?php echo $_GET['oid']; ?>" >
		<input type="hidden" name="service_id" id="service_id" class="form-control" value="<?php echo $_GET['sid']; ?>" >
		<input type="hidden" name="uuc_e_id" id="uuc_e_id" class="form-control" value="<?php echo $_GET['uuc']; ?>" >
		<input type="hidden" name="order_child_no" id="order_child_no" class="form-control" value="<?php echo $_GET['child_id']; ?>" >
		
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $ccode ?>" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Master Instrument</label>
					<SELECT class="form-control" name="mr_eq_id" form-control-border select2 required > 
					    <option value="" disabled selected></option>
					    <?php
					       // $q="SELECT e.id, e.eq_name, se.equipment_id from equipment e, `service_equipment` se   
                            //	where e.eq_type='Standard' and 
                             //   e.eq_id=se.equipment_id AND
                              //  se.service_id = '".$_GET['sid']."'"; echo $q;
                                
                                
                            $q="SELECT  eq.id, eq.eq_name, eq.equipment_id from 
                                (SELECT e.id, e.eq_name, se.equipment_id from equipment e, `service_equipment` se   
                                                            	where e.eq_type='Standard' and 
                                                                e.eq_id=se.equipment_id AND
                                                                se.service_id = '".$_GET['sid']."') eq
                                LEFT JOIN 
                                (select * from master_reference_data where `order_child_no`='".$_GET['child_id']."' and `uuc_e_id`='".$_GET['uuc']."') s ON
                                s.mr_eq_id = eq.id 
                                where s.`order_child_no` IS NULL";   
                                
                            $r=mysqli_query($conn,$q);
                            while($row=mysqli_fetch_array($r)){
                        ?>
                        <option value="<?php echo $row['id'] ?>"><?php echo $row['eq_name'] ?> : <?php echo $row['id'] ?></option>
                        <?php } ?>
					</SELECT>
				</div>
			</div>
			
			<input type="hidden" class="form-control" name="eq_type" value="M">
			
        </div>
        </form>
        <div class="row">
            <div class="card-body">
			<table class="table tabe-hover table-bordered" id="list">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th>Instruments</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$level=$_SESSION['type'];
					$qry = $conn->query("SELECT eq.eq_name as all_master, mrd.id 
                    	FROM master_reference_data mrd, equipment eq
                        WHERE mrd.mr_eq_id=eq.id and mrd.order_no = '".$_GET['oid'] ."' AND
                        mrd.order_child_no= '".$_GET['child_id']."' AND
                        mrd.uuc_e_id='".$_GET['uuc']."' AND mrd.eq_type='M'");
                        while($row= $qry->fetch_assoc()):
					?>
					<tr>
						<th class="text-center"><?php echo $i++ ?></th>
						<td><?php echo ucwords($row['all_master']) ?>&nbsp;|&nbsp;
						<!--<a class="delete_reference" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>-->
						<a href="delete_master.php?id=<?= $row['id'] ?>&woc_id=<?= $_GET['child_id'] ?>&order_id=<?= $_GET['oid'] ?>&uuc=<?= $_GET['uuc']?>&cid=<?= $_GET['cid']?>" data-id="<?php echo $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><font color="red">Delete</font></a>
						</td>
					</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
			</div>
				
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
	$('#update-eq').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_master_modal.php',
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
						//location.href = 'welcome.php?page=create_equipment_details_commercial&id=<?php echo $meta['customer_id']?>'
					},150)
				}
			}
		})
	})
	$(document).ready(function(){
		$('#list').dataTable()
	$('.delete_master').click(function(){
	_conf("Are you sure to delete this Item?","delete_master",[$(this).attr('data-id')])
	})
	})
	function delete_reference($id){
		start_load()
		$.ajax({
			url:'delete_master.php',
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