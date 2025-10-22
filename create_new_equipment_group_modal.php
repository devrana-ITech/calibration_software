<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
    //$id = encryptor('decrypt',$id);
    //$q="SELECT * FROM customer where cus_company_code ='".$_GET['cid']."'"; echo $q;
    $user = $conn->query("SELECT * FROM customer where cus_company_code =".$id );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['login_type']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>


            <?php
                $cname="SELECT cus_company_name from customer where cus_company_code =$id "; //echo $cname;
			    $cname_res=mysqli_query($conn,$cname);
			    while($cname_row=mysqli_fetch_array($cname_res)){
			        $company_name=$cname_row['cus_company_name'];
			    }
			    $ename="SELECT eq_name from equipment where eq_id ='".$_GET['eqid']."' "; //echo $ename;
			    $ename_res=mysqli_query($conn,$ename);
			    while($ename_row=mysqli_fetch_array($ename_res)){
			        $eq_name=$ename_row['eq_name'];
			    }
			    //echo '<b>';echo $company_name; echo '</b>'; //echo $eq_name; 
            ?>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-eq-detail">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo $_GET['cid'] ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="100" >
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	
		<?php } ?>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Group Name</label>
					<input type="text" class="form-control" name="group_name" value="<?php echo isset($meta['group_name']) ? $meta['group_name'] : '' ?>" required>
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Remark</label>
					<input type="text" class="form-control" name="service_remarks" value="<?php echo isset($meta['service_remarks']) ? $meta['service_remarks'] : '' ?>" required>
				</div>
			</div>
        </div>
        </form>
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
	$('#manage-eq-detail').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			//url:'ajax.php?action=save_eq_gr',
			url:'save_equipment_gr.php', 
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
						//location.href = 'welcome.php?page=list_of_equipments'
						location.reload()
					})
				}
			}
		})
	})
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
     $('#manage_image').click(function(){
        uni_modal('','upload_images_manage_task.php?uid=<?php echo $_SESSION['login_id'] ?>&TaskId=<?php echo $taskid; ?>&tp=0&com=<?php echo $_SESSION['company']['Company_Name']?>')
      })
</script>
<script>
$(document).ready(function(){
		$('#list').dataTable()
	$('.view_date').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Date Details","view_date.php?id="+$(this).attr('data-id'))
	})
	$('.delete_equipment').click(function(){
	_conf("Are you sure to delete this equipment?","delete_equipment",[$(this).attr('data-id')])
	})
	})
	function delete_equipment($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_equipment',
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