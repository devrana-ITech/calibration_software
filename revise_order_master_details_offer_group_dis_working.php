<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $id = encryptor('decrypt',$id);
    //$q="SELECT * FROM offer_msts where id =".$_GET['id']; echo $q;
    //$user = $conn->query("SELECT * FROM work_order where order_no =".$_GET['order_no'] );
    $user = $conn->query("SELECT * FROM offer_msts where id =".$id );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
	$id_mst=$meta['id'];
	$offer_id=$meta['offer_id'];
}
}
$order_no=$meta['order_no']; //echo $order_no;
//$mid=$meta['id'];
$ltype=$_SESSION['login_type']; //echo $ltype;  
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];

$serial_date=$meta['issue_date'];
$dateObj = new DateTime($serial_date);
$year = $dateObj->format('Y');  
$month = $dateObj->format('m'); 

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
            
            //var tax_1 = document.getElementById('ux').value;
            //var dis_1 = document.getElementById('uy').value;
            var total_percent = (qty * price) * dis_percent/100 ;
            
           // var total_tax = ( qty * (price-dis)) * tax/100 ;
           // var total_tax = 10 ;
            

            // Calculate the amount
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

 
<div class="col-12"> 
    <div class="card card-outline card-primary">
        <div class="card-body">
              <?php
                $cid = $_GET['cid'];
                $cid = encryptor('decrypt',$cid);
                $cname="SELECT cus_company_name from customer where cus_company_code ='".$cid."' "; //echo $cname;
			    $cname_res=mysqli_query($conn,$cname);
			    while($cname_row=mysqli_fetch_array($cname_res)){
			        $company_name=$cname_row['cus_company_name'];
			    }
			    $ename="SELECT eq_name from equipment where eq_id ='".$_GET['eqid']."' "; //echo $ename;
			    $ename_res=mysqli_query($conn,$ename);
			    while($ename_row=mysqli_fetch_array($ename_res)){
			        $eq_name=$ename_row['eq_name'];
			    }
			    echo '<h3 class="m-0">Price Offer for Calibration (General) : '; 
			    echo'&nbsp;';echo $company_name; echo'</h3>'; echo'S/N:'; echo'<font color="blue">';echo $year.'/'.$month.'/'.$offer_id.'/'.$meta['revision_no'];echo'</font>';
            ?> 
        </div>
    </div>
</div>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<form action="" id="manage-offer-chd">
	    <?php 
		    if(empty($_GET['uuc_id_1'])){	
		?>
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<?php }else{ ?>
		<input type="hidden" name="id" value="<?php echo isset($_GET['ci']) ? $_GET['ci']: '' ?>">
		<?php } ?>
		<?php
		    $q1="SELECT offer_id,revision_no from offer_msts where id='$id' AND revision_no='".$_GET['rev']."' order by id DESC"; //echo $q1;
		    $res1=mysqli_query($conn,$q1);
		    while($row1=mysqli_fetch_array($res1)){
		       $real_offer_id=$row1['offer_id'] ;
		       $revision_no=$row1['revision_no'] ;
		    }
		?>
		<input type="hidden" name="offer_id" value="<?php echo isset($real_offer_id) ? $real_offer_id : '' ?>">
		<input type="hidden" name="revision_no" value="<?php echo isset($revision_no) ? $revision_no : '' ?>">
		<input type="hidden" name="main_offer_id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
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
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Product/Item Name</label> 
					<select id="eq_uuc" name="eq_uuc" class="from-control form-control-border select2" required>
					    <option value="" disabled selected></option>
					    <?php
					       $uuc="SELECT id, group_name from equipment_group where Company_Code='".$ccode."' order by id ASC";
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)):
					    ?>
                        <option value="<?= $uuc_row['id'] ?>"><?= $uuc_row['group_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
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
            <div class="col-md-3">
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
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="modal_service"><i class="fa fa-plus"></i>New Service</a></label>
				</div>
			</div>
			<script>
                 $('#modal_service').click(function(){
                    uni_modal('New Service','service_modal.php?id=<?php echo $id ?>&cid=<?php echo $meta['customer_id'] ?>')
                  })
            </script>
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Quantity</label>
					<input type="number" class="form-control" id="field_qty" name="qty" oninput="calculateAmount()" value="1"  required>
					<!--<input type="number" class="form-control" id="field_qty" name="qty" oninput="calculateAmount()" value="1" min="1" max="50" required>-->
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Unit Price</label>
					<input type="number" id="field_price" class="form-control" oninput="calculateAmount()" name="unit_price" required>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">VAT</label>
					<!--<input type="number" id="x" class="form-control" name="unit_tax" oninput="calculateAmount()">-->
					<SELECT name="unit_tax" id="x" class="form-control">
					    <?php
					    $year=date("Y");
					    $sql="SELECT  vat_percent FROM tbl_vat WHERE company_code='$com' AND year_code='$year' AND delete_cd='Y'"; 
					    $result=mysqli_query($conn,$sql);
					    while($row=mysqli_fetch_array($result)){
					    ?>
					    <option value="<?php echo $row['vat_percent']?>"><?php echo $row['vat_percent'] ?></option>
					    <?php } ?>
					</SELECT>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Unit Discount</label>
					<input type="number" id="y" class="form-control" name="unit_discount" oninput="calculateAmount()">
				</div>
			</div>
			
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Unit Discount %</label>
					<input type="number" id="z" class="form-control" name="unit_discount_percent" oninput="calculateAmount()">
				</div>
			</div>
			<input type="hidden" id="ux" class="form-control" name="tax" oninput="calculateAmount()">
			<input type="hidden" id="uy" class="form-control" name="discount" oninput="calculateAmount()">
			
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Price (Price-Disc+VAT)</label>
					<input type="number" id="field_amount" class="form-control" name="price" readonly>
				</div>
			</div>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Currency</label>
					<SELECT name="currency" class="form-control">
					    <?php
					    $year=date("Y");
					    $sql_1="SELECT  cur_short_code,currency_name FROM tbl_currency WHERE delete_cd='Y'"; 
					    $result_1=mysqli_query($conn,$sql_1);
					    while($row_1=mysqli_fetch_array($result_1)){
					    ?>
					    <option value="<?php echo $row_1['cur_short_code']?>"><?php echo $row_1['cur_short_code']?> : <?php echo $row_1['currency_name'] ?></option>
					    <?php } ?>
					</SELECT>
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
				    <label for="" class="control-label">Remarks</label>
				    <textarea type="text" class="form-control" name="remarks" ></textarea>
				</div>
			</div>
				    
        </div>
        </form>
    	</div>
    	<?php 
    	    $rev_sql="SELECT MAX(revision_no) as rev from offer_msts where offer_id='$real_offer_id'"; //echo $rev_sql;
    	    $rev_res=mysqli_query($conn,$rev_sql);
    	    while($rev_row=mysqli_fetch_array($rev_res)){
    	        $rev_now=$rev_row['revision_no'];
    	        $rev=$rev_row['rev'];
    	    }
    	?>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    		    <?php 
    		        if($rev==$revision_no){
    		    ?>
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-offer-chd">Save</button>
    			<?php }else{?>
    			<button class="btn btn-flat  bg-gradient-secondary mx-2">Save Disable</button>
    			<?php }?>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_work_order'">Cancel</button>
    		</div>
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
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		    <div class="row" style="overflow:auto">
		        <table class="table table-success table-striped">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Product/Item Name</th>
                      <th scope="col">Description</th>
                      <th scope="col">Quntity</th>
                      <th scope="col">Unit Price</th>
                      <th scope="col">Price</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody> 
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					    //$q="SELECT * from offer_chd where id='".$meta['id']."' order by id DESC"; echo $q;
					    //$q="SELECT * from offer_chd where offer_id='".$meta['offer_id']."' AND revision_no='".$_GET['rev']."' order by id DESC"; echo $q;
					    // earlier version before revise option
					    $qry = $conn->query("SELECT * from offer_chd where offer_id='".$meta['offer_id']."' AND revision_no='".$_GET['rev']."' order by id ASC");
					    
					    //new version after revision option --offer_id changed to only id...
					   // $qry = $conn->query("SELECT * from offer_chd where id='".$meta['id']."' order by id DESC");
					        while($row= $qry->fetch_assoc()):
					        $sid= $row['service_id']; 
					    // earlier version before revise option
					    //  $offer_id= $row['offer_id'];
					     //new version after revision option --offer_id changed to only id...  
					        $offer_id1= $row['offer_id'];
					        $issue_date= $row['issue_date'];
					        $due_date= $row['due_date'];
					        $price= $row['price'];
					        $order_recv= $row['order_recv'];
					        $customer_id= $row['customer_id'];
					        $uuc_id=$row['eq_uuc'];
					        
					?>
                    <tr>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td>
                      <?php //echo $row['id'] ?>
                      <?php 
                        $ename="SELECT group_name from equipment_group where id ='".$row['eq_uuc']."' "; //echo $ename; 
                        $ename_res=mysqli_query($conn,$ename);
                        while($ename_row=mysqli_fetch_array($ename_res)){
                            $un=$ename_row['group_name'];
                        }
                       echo ucwords($un) ;
                       //echo ucwords($uID) ;echo' : ';  echo ucwords($un) ;
                      ?>
                      </td>
                      <td>
                            <?php 
                            $sname="SELECT service_name from service where id in ($sid) ";//echo $sname;
                            //$sname="SELECT service_name from service where id ='".$sid."' "; echo $sname; concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%'
                            $sname_res=mysqli_query($conn,$sname);
                            while($sname_row=mysqli_fetch_array($sname_res)){
                                $sname1=$sname_row['service_name'];
                                echo ucwords($sname1);echo' | ';
                            }
                           
                          ?>
                          
                      </td>
                      <td align="center"><?php echo ucwords($row['qty']) ?></td>
                      <td align="center"><?php echo ucwords($row['unit_price']) ?></td>
                      <td align="center"><?php echo ucwords($row['price']) ?></td> 
                      
                      <td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true"> 
		                      Action
		                    </button>
		                    <?php 
                		        if($rev==$revision_no){
                		    ?>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item edit_offer_child" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_offer" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
		                    <?php }else { ?>
		                    <?php } ?>
						</td>
                    </tr>
                    
                    <?php endwhile ?>
                    <tr>
                        <td colspan="8">
                        <form action="" id="transfer-to-technician">
                        <input type="hidden" class="form-control" name="id" value="<?php echo $id_mst ?>" >
                        </form>
                        </td>
                    </tr>
                    <script>
                        function handleSubmit(event) {
                            // Show the confirmation alert
                            var result = confirm("Transfer to Technical Center?");
                            if (!result) {
                                event.preventDefault();  // Prevent the default form submit
                                alert("Submission canceled.");
                            }
                        }
                    </script>
                    <tr>
                        <td colspan="8">
                            <div class="row">
                             <div class="col-md-4">
                    		   <div class="form-group">
                    		       <?php 
                        		        if($rev==$revision_no){
                        		    ?>
                        			<button class="btn btn-flat form-control  bg-gradient-primary" form="transfer-to-technician" onclick="handleSubmit(event)">Transfer to Technical Center </button>
                        			<?php } else{ ?>
                        			<button class="btn btn-flat form-control  bg-gradient-secondary" >Transfer to Technical Disable </button>
                        			<?php } ?>
                        	    </div>
                        	 </div>
                        	 
                        	 <div class="col-md-4">
                    		   <div class="form-group">
                    		       <?php 
                        		        if($rev==$revision_no){
                        		    ?>
                        			<a href="./welcome.php?page=create_order_master_details_offer_group_print&id=<?php echo $id ?>&cid=<?php echo $cid ?>" id="manage_offer"  class="btn btn-flat form-control  bg-gradient-primary" >Print Preview</a>
                        			<?php }else{ ?>
                        			<a href="pdf_proposal.php?offer_child_no=<?php echo $id ?>&uid=<?php echo $lid ?>" id="manage_offer"  class="btn btn-flat form-control  bg-gradient-primary" >Print Now!!!</a>
                        			<?php } ?>
                        	    </div>
                        	 </div>
                        	 <div class="col-md-4">
                    		   <div class="form-group">
                    		        <?php 
                        		        if($rev==$revision_no){
                        		    ?>
                        			<a href="./welcome.php?page=group_revise_offer_save&id=<?php echo $id ?>&id1=<?php echo $offer_id1 ?>"  class="btn btn-flat form-control  bg-gradient-primary" >Revise Offer</a>
                        			<?php } else{ ?>
                        			<a class="btn btn-flat form-control  bg-gradient-secondary" >Revise Offer Disable</a> 
                        			<?php } ?>
                        	    </div>
                        	 </div>
                            </div>
                        </td>
                    </tr>
                   </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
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
	$('.edit_offer_child').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Amend Offer Child","edit_offer_child_modal.php?com=<?php echo $com ?>&id="+$(this).attr('data-id'))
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
    
    $(document).ready(function() {
    $('#eq_uuc').on('change', function() {
    var eq_uuc = this.value;
    $.ajax({
    url: "fetch_resolution_by_eq_uuc.php",
    type: "POST",
    data: {
    eq_uuc: eq_uuc
    },
    cache: false,
    success: function(result){
    $("#resolution").html(result);
    }
    });
    });
    });
    

    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_unit_by_serviceID.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#unit").html(result);
    }
    });
    });
    });
    
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_stdID_by_serviceID.php",
    type: "POST",
    data: {
    service_id: service_id
    },
    cache: false,
    success: function(result){
    $("#eq_standard").html(result);
    }
    });
    });
    });
    
     $(document).ready(function() {
    $('#customer_id').on('change', function() {
    var customer_id = this.value;
    $.ajax({
    url: "fetch_industry_id_by_com_id.php",
    type: "POST",
    data: {
    customer_id: customer_id
    },
    cache: false,
    success: function(result){
    $("#industry_id").html(result);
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


