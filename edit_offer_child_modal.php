<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
 $id = $_GET['id'];
$child = $conn->query("SELECT * FROM offer_chd where id =".$id );
    foreach($child->fetch_array() as $k =>$v){
	$meta[$k] = $v;
    } 
}
$com=$_GET['com'];
$ltype=$_SESSION['login_type']; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<script language="javascript">
    // john 
        function calculateAmount() {
            // Get the values of the input fields
            var qty = document.getElementById('field_qty').value;
            var price = document.getElementById('field_price').value;
            var tax = document.getElementById('x').value;
            var dis = document.getElementById('y').value;
            var dis_percent = document.getElementById('z').value;
            
            var total_percent = (qty * price) * dis_percent/100 ;
            
            //added discount in percent
            
            if(dis_percent == ''){
                
                var total_tax = ( qty * (price-dis)) * tax/100 ;
                var amount = (qty * (price-dis))+(total_tax);
                var total_dis = qty * dis ;
            }else{
               
                var total_tax = ( qty * (price-((price*dis_percent)/100))) * tax/100 ;
                var amount = (qty * (price-((price*dis_percent)/100)))+(total_tax);
                var total_dis = qty * ((price*dis_percent)/100) ;
            }
            
            
            //set total tax
            document.getElementById('ux').value = total_tax;
            //set total discount
            document.getElementById('uy').value = total_dis;
            // Set the value of the amount input field
            document.getElementById('field_amount').value = amount;
       }
</script>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="child_edit">
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $_SESSION['login_id'] ?>" >
		<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >

		<?php if(isset($meta['id'])!= ''){ ?>
		<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
		<?php } ?>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Quantity</label>
					<input type="number" class="form-control" id="field_qty" name="qty" oninput="calculateAmount()" value="<?php echo $meta['qty'] ?>"  required>
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Unit Price</label>
					<input type="number" id="field_price" class="form-control" oninput="calculateAmount()" name="unit_price" value="<?php echo $meta['unit_price'] ?>" required>
				</div>
			</div>
			
			<?php
		    $year=date("Y");
		    $sql="SELECT  vat_percent FROM tbl_vat WHERE company_code='$com' AND year_code='$year' AND delete_cd='Y'";  
		    $result=mysqli_query($conn,$sql);
		    while($row=mysqli_fetch_array($result)){
		      $vat_percent=$row['vat_percent']  ;
		    }
		    ?>
		    <input type="hidden" value="<?php echo $vat_percent ?>" name="unit_tax" id="x" class="form-control">		
		    
		    
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Unit Discount</label>
					<input type="number" id="y" class="form-control" name="unit_discount" value="<?php echo $meta['unit_discount'] ?>" oninput="calculateAmount()">
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Unit Discount %</label>
					<input type="number" id="z" class="form-control" name="unit_discount_percent" value="<?php echo $meta['unit_discount_percent'] ?>" oninput="calculateAmount()">
				</div>
			</div>
			<input type="hidden" id="ux" class="form-control" name="tax" value="<?php echo $meta['tax'] ?>" oninput="calculateAmount()">
			<input type="hidden" id="uy" class="form-control" name="discount" value="<?php echo $meta['discount'] ?>" oninput="calculateAmount()">
			<!--
			<div class="col-md-12">
				<div class="form-group">
					<label for="" class="control-label">Price (Price-Disc+VAT)</label>
					<input type="number" id="field_amount" class="form-control" name="price" value="<?php echo $meta['price'] ?>" readonly>
				</div>
			</div>
			-->
        </div>
        </form>
    	</div>
    
	</div>
</div>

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
	
	$('#child_edit').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_child_edit_modal.php',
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
					})
				}
			}
		})
	})
</script>