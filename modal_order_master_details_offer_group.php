<?php include('config/db.php') ?>
<?php
//echo $id = $_GET['ci'];
if(isset($_GET['id'])){
    $id = $_GET['id'];
    //$id = encryptor('decrypt',$id);
   //$q="SELECT * FROM offer_msts where id ='$id'"; echo $q;
    $user = $conn->query("SELECT * FROM offer_msts where id =".$id );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
	$id_mst=$meta['id'];
}
}
$order_no=$meta['order_no']; //echo $order_no;
//$mid=$meta['id'];
$ltype=$_SESSION['login_type']; //echo $ltype;  
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];
?>

<script language="javascript">
    // john 
        function calculateAmount() {
            // Get the values of the input fields
            var qty = document.getElementById('field_qty').value;
            var price = document.getElementById('field_price').value;

            // Calculate the amount
            var amount = qty * price;

            // Set the value of the amount input field
            document.getElementById('field_amount').value = amount;
       }
</script>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-offer-chd">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="offer_id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="assign_by" id="assign_by" class="form-control" value="<?php echo $lid ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
		<input type="hidden" name="assign_date" id="assign_date" class="form-control" value="<?php $dt=date ('Y-m-d');echo $dt; ?>" >
		<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
		<input type="hidden" name="customer_id" id="customer_id" class="form-control" value="<?php echo $cid; ?>">
		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		<div class="row">
			<?php
			    $d=date('dmY'); 
			    $p="SELECT prefix from company_msts where Company_Code='$com'"; //echo $p;
			    $p_res=mysqli_query($conn,$p);
			    while($p_row=mysqli_fetch_array($p_res)){
                    $pr=$p_row['prefix'];
			    }
			?>
			<?php 
			    $cus="SELECT count(id) as m from work_order_chd where customer_id='".$cid."'"; //echo $cus; 
			    //$cus="SELECT max(id) as m from work_order_chd where customer_id='".$_GET['cid']."'"; //echo $cus; 
			    $cus_res=mysqli_query($conn,$cus);
			    while($cus_row=mysqli_fetch_array($cus_res)){
                    $maxid=$cus_row['m'];
			    }
			    $maxid=$maxid+1;
			?>
			<?php
			    $date = date('d-m-Y'); //echo $date;
			    $month = date('m', strtotime($date));  
                $year = date('Y', strtotime($date)); 
                $pre=$pr.'/'.$month.'/'. $year.'/'.$maxid;  
			?>
			<input class="form-control" type="hidden" name="receipt_no" value="<?php echo $pre; ?>" readonly />
			
			
			<input type="hidden" name="approved_status" value="Offer_Draft">
			<input type="hidden" class="form-control" name="order_mst_id" value="<?php echo isset($meta['order_no']) ? $meta['order_no'] : '' ?>" readonly>
			<input type="hidden" class="form-control" name="customer_id" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id'] : '' ?>" readonly>
			
			<input type="hidden" class="form-control" name="issue_date" value="<?php echo isset($meta['issue_date']) ? $meta['issue_date'] : '' ?>">
			<input type="hidden" class="form-control" name="due_date" value="<?php echo isset($meta['due_date']) ? $meta['due_date'] : '' ?>">
			<input type="hidden" class="form-control" name="order_recv" value="<?php echo isset($meta['order_recv']) ? $meta['order_recv'] : '' ?>">
			
<!-- ============================================================ -->
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Product/Item Name</label> 
                    <input class="form-control" name="eq_uuc" list="eq_uuc1" id="eq_uuc" required/>
                    <datalist id="eq_uuc1">
                      <?php
					    $uuc="SELECT id, group_name from equipment_group where Company_Code='".$ccode."' order by id ASC";
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)){

					?>
					<option data-id="<?php echo $uuc_row['id'] ?>" value="<?php echo $uuc_row['group_name'] ?>">
					<?php } ?>
                    </datalist>

					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i>New Equipment Group</a></label>
				</div>
			</div>
			

			
			
<!-- ========================================================== -->			
			
			<script>
                 $('#create_equipment').click(function(){
                    //uni_modal('Product/Item Name Entry','create_equipment_details_modal.php?id=<?php echo $id ?>&cid=<?php echo $meta['customer_id'] ?>')
                    uni_modal('Equipment Group','create_new_equipment_group_modal.php?id=<?php echo $id ?>&cid=<?php echo $meta['customer_id'] ?>')
                  })
            </script>
            <div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Service</label>
					<Select class="form-control select2" name="service_id[]" id="service_id" multiple="multiple" required>
					    <option></option>
					    <?php
					        $srv="SELECT service_name,id from service";
					        $srv_res=mysqli_query($conn,$srv);
					        while($srv_row=mysqli_fetch_array($srv_res)){
					    ?>
					    <option value="<?php echo $srv_row['id'] ?>"><?php echo $srv_row['id'] ?> : <?php echo $srv_row['service_name'] ?></option>
					    <?php } ?>
					</Select>
				</div>
			</div>
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Quantity</label>
					<input type="number" class="form-control" id="field_qty" name="qty" oninput="calculateAmount()" value="1" min="1" max="50" required>
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Unit Price</label>
					<input type="number" id="field_price" class="form-control" oninput="calculateAmount()" name="unit_price" required>
				</div>
			</div>
			
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Price</label>
					<input type="number" id="field_amount" class="form-control" name="price" readonly>
				</div>
			</div>
        </div>
        </form>
    	</div>
    	
	</div>
</div>
<!-- ================== -->
<script>
  const input = document.getElementById('eq_uuc');
  const hiddenInput = document.getElementById('selectedId');
  const datalist = document.getElementById('eq_uuc1');

  input.addEventListener('input', function() {
    const selectedOption = Array.from(datalist.options).find(option => option.value === input.value);
    if (selectedOption) {
      hiddenInput.value = selectedOption.getAttribute('data-id');
    }
  });
</script>

<script type="text/javascript">
        $(document).ready(function(){
                $("#eq_uuc"). autocomplete({
                        source: 'eq_uuc.php',
                        minLength: 0,
                });
        });
</script>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_equipment').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","view_equipment.php?id="+$(this).attr('data-id'))
	})
	$('.delete_offer').click(function(){
	_conf("Are you sure to delete this Child Info?","delete_offer",[$(this).attr('data-id')])
	})
	})
	function delete_offer($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_offer',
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

<script>
	$('#manage-offer-chd').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_offer_chd', 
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
						//location.href = 'welcome.php?page=create_order_master_details&id='+ id
						 //window.location.href = response.welcome.php + "?page=" + response.create_order_master_details+ "&id=" response.id.toString() 
					})
				}
			}
		})
	})
	$('#transfer-to-technician').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'group_save_into_work_order.php',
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
					  //location.reload()
					  location.href = 'welcome.php?page=list_of_offer'
					})
				}
			}
		})
	})
</script>
