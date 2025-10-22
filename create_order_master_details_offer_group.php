<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id']; 
    $id = encryptor('decrypt',$id); //echo $id;
    //$q="SELECT * FROM offer_msts where id =".$_GET['id']; echo $q;
    //$user = $conn->query("SELECT * FROM work_order where order_no =".$_GET['order_no'] );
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
<?php $sid=$_GET['sid'];// echo $sid ?>
<script language="javascript">
    // john 
        function calculateAmount() {
            // Get the values of the input fields
            var qty = document.getElementById('field_qty').value;
            var price = document.getElementById('field_price').value;
            var tax = document.getElementById('x').value;
            var dis = document.getElementById('y').value;
            
            //var tax_1 = document.getElementById('ux').value;
            //var dis_1 = document.getElementById('uy').value;
            
            var total_tax = qty * tax ;
            var total_dis = qty * dis ;

            // Calculate the amount
            var amount = qty * (price-tax-dis);
            
            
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
			    echo'&nbsp;';echo $company_name; echo'</h3>';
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
		<input type="hidden" name="revision_no" value="<?php echo isset($meta['revision_no']) ? $meta['revision_no']: '' ?>">
		<input type="hidden" name="offer_id" value="<?php echo isset($meta['offer_id']) ? $meta['offer_id']: '' ?>">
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
		    <!--
		    <div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Receipt No</label>
					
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
                        $pre=$pr.'/'.$month.'/'. $year.'/'.$id;  
                        
                        //$pre=$pr.'/'.$month.'/'. $year.'/'.$maxid; 
					?>
				</div>
			</div>
			-->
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
			<?php 
    		    if(empty($_GET['uuc_id_1'])){	
			?>
			<div class="col-md-3">
				<div class="form-group">
					<label for="" class="control-label">Product/Item Name</label> 
					
                    <input class="form-control" name="eq_uuc" list="eq_uuc1" id="eq_uuc" required/>
                    <datalist id="eq_uuc1">
                      <?php
					    $uuc="SELECT id, group_name from equipment_group where Company_Code='".$ccode."' order by id ASC";
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)){
					       //$uuc_id      =$uuc_row['id'];
					       //$gname  =$uuc_row['group_name'];
					?>
					<option data-id="<?php echo isset($_GET['uuc_id_1']) ? $_GET['uuc_id_1']: $uuc_row['id'] ?>" value="<?php echo $uuc_row['group_name'] ?>">
					<?php } ?>
                    </datalist>
                    <input type="hidden" id="selectedId" name="eq_uuc">
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i>New Equipment Group</a></label>
				</div>
			</div>
			<?php }else{?>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Product/Item Name</label> 
					<?php
					    $uucn="SELECT group_name from equipment_group where id='".$_GET['uuc_id_1']."'";
					    $uucn_res=mysqli_query($conn,$uucn);
					    while($uucn_row=mysqli_fetch_array($uucn_res)){
					        $groupname=$uucn_row['group_name'];
					    }
					?>
                    <SELECT class="form-control" name="eq_uuc" list="eq_uuc1" id="eq_uuc" required/>
                    <option value="<?php echo $_GET['uuc_id_1'] ?>"><?php echo $groupname ?> : <?php echo $_GET['uuc_id_1'] ?></option>
                    <?php
					    $uuc="SELECT id, group_name from equipment_group where Company_Code='".$ccode."' order by id ASC";
					    $uuc_res=mysqli_query($conn,$uuc);
					    while($uuc_row=mysqli_fetch_array($uuc_res)){
					?>
					<option value="<?php echo $uuc_row['id'] ?>"><?php echo $uuc_row['group_name'] ?> : <?php echo $uuc_row['id'] ?></option>
					<?php } ?>
                    </SELECT>
					<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="create_equipment"><i class="fa fa-plus"></i>New Equipment Group</a></label>
				</div>
			</div>
			<input type="hidden" name="flag" value="edit">
			<?php } ?>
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
					    <option value="<?php echo $sid ?>"> <?php echo $sid ?></option>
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
			
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Quantity</label>
					<input type="number" class="form-control" id="field_qty" name="qty" oninput="calculateAmount()" value="<?php echo isset($_GET['q']) ? $_GET['q'] : '1'?>" min="1" max="50" required>
				</div>
			</div>
				<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Unit Price</label>
					<input type="number" id="field_price" class="form-control" oninput="calculateAmount()" name="unit_price" required>
				</div>
			</div>
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Tax</label>
					<input type="number" id="x" class="form-control" name="unit_tax" oninput="calculateAmount()">
				</div>
			</div>
			<div class="col-md-1">
				<div class="form-group">
					<label for="" class="control-label">Discount</label>
					<input type="number" id="y" class="form-control" name="unit_discount" oninput="calculateAmount()">
				</div>
			</div>
			<input type="hidden" id="ux" class="form-control" name="tax" oninput="calculateAmount()">
			<input type="hidden" id="uy" class="form-control" name="discount" oninput="calculateAmount()">
			
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Price</label>
					<input type="number" id="field_amount" class="form-control" name="price" value="<?php echo isset($_GET['p']) ? $_GET['p'] : ''?>" readonly>
				</div>
			</div>
        </div>
        </form>
    	</div>
    	<?php 
		    if(empty($_GET['uuc_id_1'])){	
		?>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-offer-chd">Save</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_work_order'">Cancel</button>
    		</div>
    	</div>
    	<?php }else{ ?>
    	<div class="card-footer border-top border-info">
    		<div class="d-flex w-100 justify-content-center align-items-center">
    			<button class="btn btn-flat  bg-gradient-primary mx-2" form="manage-offer-chd">Edit</button>
    			<button class="btn btn-flat bg-gradient-secondary mx-2" type="button" onclick="location.href='welcome.php?page=list_of_work_order'">Cancel</button>
    		</div>
    	</div>
    	<?php } ?>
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
					    //$q="SELECT * from offer_chd where id='$id' AND revision_no='".$_GET['rev']."' order by id DESC"; echo $q;
					    //$q="SELECT * from offer_chd where offer_id='".$meta['offer_id']."' AND revision_no='".$_GET['rev']."' order by id DESC"; echo $q;
					    // earlier version before revise option
					    //$qry = $conn->query("SELECT * from offer_chd where id='$id' order by id DESC");
					    
					    //new version after revision option --offer_id changed to only id...
					   $qry = $conn->query("SELECT * from offer_chd where offer_id='".$meta['offer_id']."' AND revision_no='".$_GET['rev']."' order by id DESC");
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
                            $sname="SELECT id,service_name from service where id in ($sid) ";//echo $sname;
                            //$sname="SELECT service_name from service where id ='".$sid."' "; echo $sname; concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%'
                            $sname_res=mysqli_query($conn,$sname);
                            while($sname_row=mysqli_fetch_array($sname_res)){
                                $sname1=$sname_row['service_name'];
                                echo ucwords($sname1);echo','; 
                                
                            }
                           
                          ?>
                          
                      </td>
                      <td align="center"><?php $q=$row['qty']; echo ucwords($row['qty']) ?></td>
                      <td align="center"><?php $up=$row['unit_price']; echo ucwords($row['unit_price']) ?></td>
                      <td align="center"><?php $p=$row['price']; echo ucwords($row['price']) ?></td> 
                      
                      <td class="text-center">
							<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true"> 
		                      Action
		                    </button>
		                    <div class="dropdown-menu" style="">
		                      <a class="dropdown-item view_customer" href="./welcome.php?page=create_order_master_details_offer_group&id=<?php echo $_GET['id']; ?>&cid = <?php echo $_GET['cid']; ?>&uuc_id_1=<?php echo $uuc_id; ?>&sid=<?php echo $sid; ?>&q=<?php echo $q; ?>&up=<?php echo $up; ?>&p=<?php echo $p; ?>&ci=<?php echo  $row['id']  ?>">Edit</a>
		                      <div class="dropdown-divider"></div>
		                      <a class="dropdown-item delete_offer" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
		                    </div>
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
                    <tr>
                        <td colspan="8">
                            <div class="row">
                             <div class="col-md-4">
                    		   <div class="form-group">
                        			<button class="btn btn-flat form-control  bg-gradient-primary" form="transfer-to-technician">Transfer to Technical Center </button>
                        	    </div>
                        	 </div>
                        	 <div class="col-md-4">
                    		   <div class="form-group">
                        			<a href="./welcome.php?page=create_order_master_details_offer_group_print&id=<?php echo $id ?>&cid=<?php echo $cid ?>" id="manage_offer"  class="btn btn-flat form-control  bg-gradient-primary" >Print Preview</a>
                        	    </div>
                        	 </div>
                        	 <div class="col-md-4">
                    		   <div class="form-group">
                        			<a href="./welcome.php?page=group_revise_offer_save&id=<?php echo $id ?>&id1=<?php echo $offer_id1 ?>"  class="btn btn-flat form-control  bg-gradient-primary" >Revise Offer</a>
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
	$('.modal_order_master_details_offer_group').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","modal_order_master_details_offer_group.php?id=<?php echo $_GET['id']; ?>&cid = <?php echo $_GET['cid']; ?>&uuc_id_1=<?php echo $uuc_id; ?>&sid=<?php echo $sid; ?>&q=<?php echo $q; ?>&up=<?php echo $up; ?>&p=<?php echo $p; ?>&ci=<?php echo  $row['id']  ?>")
	})
	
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


