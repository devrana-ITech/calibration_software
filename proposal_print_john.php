<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    //$q="SELECT * FROM offer_msts where id =".$_GET['id']; echo $q;
    //$user = $conn->query("SELECT * FROM work_order where order_no =".$_GET['order_no'] );
    //$user = $conn->query("SELECT * FROM work_order where id =".$_GET['id'] );
    $user = $conn->query("SELECT * FROM offer_msts where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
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
<!--
<div class="col-12"> 
    <div class="card card-outline card-primary">
        <div class="card-body">
-->
              <?php
                $cname="SELECT cus_company_name,address,poc from customer where cus_company_code ='".$_GET['cid']."' "; //echo $cname;
			    $cname_res=mysqli_query($conn,$cname);
			    while($cname_row=mysqli_fetch_array($cname_res)){
			        $company_name=$cname_row['cus_company_name'];
			        $company_address=$cname_row['address'];
			        $poc=$cname_row['poc'];
			        
			    }
			    $ename="SELECT eq_name from equipment where eq_id ='".$_GET['eqid']."' "; //echo $ename;
			    $ename_res=mysqli_query($conn,$ename);
			    while($ename_row=mysqli_fetch_array($ename_res)){
			        $eq_name=$ename_row['eq_name'];
			    }
			    //echo '<h3 class="m-0">Transfer Offer to Tecnicians for Calibration : '; 
			    //echo'&nbsp;';echo $company_name; echo'</h3>';
            ?> 
<!--
        </div>
    </div>
</div>
-->

<script>
    function printDiv() {
        var divContents = document.getElementById("GFG").innerHTML;
        var a = window.open('', '', 'height=500, width=500');
        a.document.write('<html>');
        a.document.write('<body >');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        a.print();
    }
</script>
<div id="GFG" style="width:800px">
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		    <div class="row">
		        <style>
                    @media print {
                    * {
                        -webkit-print-color-adjust: exact !important; /*Chrome, Safari */
                        color-adjust: exact !important;  /*Firefox*/
                      }
                    }
                </style>
                <table style="border:0px solid #ccc; width:800px">
                    <tr>
                    <td style="border-right:0px solid #ccc;padding: 10px 0;width:120px;text-align:center"><img src="uploads/dysin_logo.gif" height="100px" width="110px"></td>
                    <td style="border-right:0px solid #ccc;padding: 30px 0;width:300px;text-align:center;font-size:15pt;font-weight:bold">DYSIN<br> INTERNATIONAL LIMITED</td>
                    
                    <td style="font size:15pt;text-align:center">&nbsp;<b>Calibration Laboratory</b><br>&nbsp;2/K, Road-04,Plot-19, Rupnagar I/A<br>&nbsp;Mirpur, Dhaka-1216</td>
                    </tr>
                </table>
                <br>
                <table style="border:0px solid #ccc; width:800px">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:120px;text-align:left"/>&nbsp;Date: <?php echo date("d/m/Y");?></td>
                    <td style="border-right:0px solid #ccc;width:480px;text-align:center;font-size:15pt;font-weight:bold">Price offer for Calibration</td>
                    <td style="font size:15pt;text-align:center">S/N: <?php echo $meta['receipt_no']?><?php echo $_GET['id'] ?>/<?php echo $meta['revision_no']?></td> 
                    </tr>
                </table>
                <br>
                <table style="border:0px solid #ccc; width:800px">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:500px;text-align:left;font-size:13pt;font-weight:normal">
                        <?php
                            echo'&nbsp;';echo'<b>';echo $company_name; echo'</b>';echo'<br>';echo $company_address;echo'<br>';echo'<br>';
                            echo '<b>';echo'Kind Attention: ';echo $poc; echo '<b>';
                        ?>
                    </td>
                    <td style="font size:15pt;text-align:center"></td> 
                    </tr>
                </table>
                <br>
                <table style="border:0px solid #ccc; width:800px">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:500px;text-align:left;font-size:13pt;font-weight:normal; text-align:justify">
                      Dear Sir<br><br>
                      <?php
                        $qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_1'";
                        $result=mysqli_query($conn,$qry1);
                        while($row_1=mysqli_fetch_array($result)){
                            echo $row_1['text'];
                        }
                      ?>
                    </td>
                    </tr>
                </table>
                <br>
		        <table style="border:1px solid #ccc; width:800px">
                  <thead>
                    <tr style="border-bottom:1px solid #ccc;">
                      <th scope="col" style="text-align:left;border-right:1px solid #ccc;">#</th>
                      <th scope="col" style="text-align:left;">Product/Item Name</th>
                      <th scope="col" style="text-align:left;border-left:1px solid #ccc;">Description</th>
                      <th scope="col" style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;">Quantity</th>
                      <th scope="col" style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;">Unit Price</th>
                      <th scope="col" style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;">Price</th>
                    </tr>
                  </thead>
                  <tbody> 
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC"; echo $q;
					    //$qry = $conn->query("SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC");
					     $qry = $conn->query("SELECT * from offer_chd where offer_id='".$meta['id']."' order by id DESC");
        					while($row= $qry->fetch_assoc()):
        					   $sid= $row['service_id']; 
					?>
                    <tr style="border:1px solid #ccc;">
                      <th scope="row" style="text-align:left;border-right:1px solid #ccc;;border-top:1px solid #ccc;font-weight:normal"><?php echo $i++ ?></th>
                      <td style="border-top:1px solid #ccc;">
                     
                      <?php 
                        $ename="SELECT group_name from equipment_group where id ='".$row['eq_uuc']."' "; //echo $ename; 
                        $ename_res=mysqli_query($conn,$ename);
                        while($ename_row=mysqli_fetch_array($ename_res)){
                            $un=$ename_row['group_name'];
                            $uID=$ename_row['eq_itentification_no'];
                        }
                       echo ucwords($un) ;
                       //echo ucwords($uID) ;echo' : ';  echo ucwords($un) ;
                      ?>
                      </td>
                      <td style="text-align:left;border-left:1px solid #ccc;;border-top:1px solid #ccc;">
                            <?php 
                             $sname="SELECT service_name from service where id in ($sid) ";//echo $sname;
                            //$sname="SELECT service_name from service where id ='".$sid."' "; //echo $sname;
                            $sname_res=mysqli_query($conn,$sname);
                            while($sname_row=mysqli_fetch_array($sname_res)){
                                $sname1=$sname_row['service_name'];
                                 echo ucwords($sname1);echo',';
                            }
                          ?>
                      </td>
                      <td style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;border-top:1px solid #ccc;"><?php echo ucwords($row['qty']) ?>&nbsp;</td> 
                      <td style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;border-top:1px solid #ccc;"><?php echo ucwords($row['unit_price']) ?>&nbsp;</td> 
                      <td style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;border-top:1px solid #ccc;"><?php echo ucwords($row['unit_price']*$row['qty']) ?>&nbsp;</td> 
                    </tr>
                    <?php endwhile ?>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:0px solid #ccc;"><b>Total&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;"><b>
                            <?php
                                $t="SELECT sum(unit_price*qty) as total from offer_chd where offer_id='".$meta['id']."'AND delete_cd='Y'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                echo $total;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Vat on Service @10%=&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;"><b>
                            <?php
                                $t="SELECT sum(unit_tax*qty) as total from offer_chd where offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                echo $total;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Total Discount&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;"><b>
                            <?php
                                $t="SELECT sum(unit_discount*qty) as total from offer_chd where offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                echo $total;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Total Payable Amount=&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;"><b>
                            <?php
                                $t="SELECT sum(price) as total from offer_chd where offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                echo $total;echo '&nbsp;'
                                
                              
                            ?>
                            
                            
                            
                            </b>
                        </td>
                    </tr>
                    

                    <tr><td colspan="6"></td></tr>
                   </tbody>
                </table>
                
                            <?php
                                echo '<script>numberToWords(100);</script>';
                                echo 'JOHNOJOHN';
                            ?>
                            
                            <?php
                                echo '<script type="text/javascript">
                                numberToWords(10002);
                                </script>';
                             ?>
                            
                <br>
                <table style="border:0px solid #ccc; width:800px">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:500px;text-align:left;font-size:13pt;font-weight:normal; text-align:justify">
                      <?php
                        $qry2="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_2'";
                        $result2=mysqli_query($conn,$qry2);
                        while($row_2=mysqli_fetch_array($result2)){
                            echo $row_2['text'];
                        }
                      ?>
                    </td>
                    </tr>
                </table>
                
                <br><br>
                <p align="left">
                    Please confirm your acceptance.<br><br><b><i>Sincerely</i></b><br><br>
                    <?php 
                        $qry3="SELECT designation,address,email,signature from users where id='".$_SESSION['login_id']."'"; 
                        $result3=mysqli_query($conn,$qry3);
                        while($row_3=mysqli_fetch_array($result3)){
                            $address=$row_3['address'];
                            $email=$row_3['email'];
                            $signature=$row_3['signature'];
                        }
                    ?>
                    <img src="<?php echo $baseref; ?>uploads/<?php echo isset($signature) ? $signature : ''?>" style="height:70px;"><br>
                    <span><b><?php echo ucwords($_SESSION['login_firstname']) ?></b></span>
                    
                    <?php echo $row_3['designation']; ?>
                    <br>
                    <?php
                        $qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='signtext'";
                        $result=mysqli_query($conn,$qry1);
                        while($row_1=mysqli_fetch_array($result)){
                            echo $row_1['text'];
                        }
                      ?>
                    <!--
                    Dysin International Ltd.</br>
                    <?php echo $address ?><br>
                    <?php echo $email ?>
                    -->
                </p>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<div class="col-lg-12">
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
            	<input type="button" value="Print Now!!!" onclick="printDiv()" class="btn btn-flat form-control  bg-gradient-primary" >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
            	<a onclick="history.back()" class="btn btn-flat form-control  bg-gradient-primary" >Back</a>
            </div>
        </div>
    </div>
</div>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_equipment').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","view_equipment.php?id="+$(this).attr('data-id'))
	})
	$('.delete_woc_d').click(function(){
	_conf("Are you sure to delete this Child Info?","delete_woc_d",[$(this).attr('data-id')])
	})
	})
	function delete_woc_d($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_woc_d',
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
    $(document).ready(function() {
    $('#service_id').on('change', function() {
    var service_id = this.value;
    $.ajax({
    url: "fetch_unit_by_service.php",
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
</script>
<script>
	$('#manage-woc-d').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_woc_d',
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
					},750)
				}
			}
		})
	})
	
	$('#transfer-to-technician').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_transfer_technician',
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
					location.href = 'welcome.php?page=list_of_work_order_commercial'
					},250)
				}
			}
		})
	})


</script>

   <script type="text/javascript">
        function numberToWords(num) {
            var units = ["", "thousand", "lac", "crore"];
            var belowTwenty = ["", "one", "two", "three", "four", "five", "six", "seven", "eight", "nine", "ten", "eleven", "twelve", "thirteen", "fourteen", "fifteen", "sixteen", "seventeen", "eighteen", "nineteen"];
            var tens = ["", "", "twenty", "thirty", "forty", "fifty", "sixty", "seventy", "eighty", "ninety"];
            
            if (num === 0) return "zero";
            
            var words = [];
            var part;
            var index = 0;
            
            // Split the number into parts like crore, lac, thousand, and the rest.
            var crore = Math.floor(num / 10000000);
            num %= 10000000;
            var lac = Math.floor(num / 100000);
            num %= 100000;
            var thousand = Math.floor(num / 1000);
            num %= 1000;
            var hundred = Math.floor(num / 100);
            num %= 100;
            
            if (crore > 0) words.push(convert(crore) + " crore");
            if (lac > 0) words.push(convert(lac) + " lac");
            if (thousand > 0) words.push(convert(thousand) + " thousand");
            if (hundred > 0) words.push(belowTwenty[hundred] + " hundred");
            if (num > 0) words.push(convert(num));
            
            return words.join(" ");
            
            function convert(num) {
                if (num < 20) {
                    return belowTwenty[num];
                } else {
                    var ten = Math.floor(num / 10);
                    var unit = num % 10;
                    return tens[ten] + (unit ? " " + belowTwenty[unit] : "");
                }
            }
        }
        
        window.onload = function() {
            var amount = <?php echo 12988; ?>;
            var inWords = numberToWords(amount);
            document.getElementById("result").innerHTML = inWords;
            
        };
    </script>

