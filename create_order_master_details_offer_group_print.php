<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    //$q="SELECT * FROM offer_msts where id =".$_GET['id']; echo $q;
    $user = $conn->query("SELECT * FROM offer_msts where id =".$_GET['id'] );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$serial_date=$meta['issue_date'];
$dateObj = new DateTime($serial_date);
$year = $dateObj->format('Y');  // 2024
$month = $dateObj->format('m'); // 09
//--------------------------------------

$order_no=$meta['order_no']; //echo $order_no;
//$mid=$meta['id'];
$ltype=$_SESSION['login_type']; //echo $ltype;  
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$com=$_SESSION['company_session'];
$yearin=date("Y");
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
        a.document.write('<body style="font-family:Arial;">');
        a.document.write(divContents);
        a.document.write('</body></html>');
        a.document.close();
        a.print();
    }
</script>
<!-- script for number to word -->
<?php

 function getConvertNumberToWord(float $number)
 {
     $decimal = round($number - ($no = floor($number)), 2) * 100;
     $hundred = null;
     $digits_length = strlen($no);
     $i = 0;
     $str = array();
     $words = array(
      0 => '', 
      1 => 'One', 
      2 => 'Two',
         3 => 'Three', 
         4 => 'Four', 
         5 => 'Five', 
         6 => 'Six',
         7 => 'Seven', 
         8 => 'Eight', 
         9 => 'Nine',
         10 => 'Ten',
         11 => 'Eleven', 
         12 => 'Twelve',
         13 => 'Thirteen', 
         14 => 'Fourteen', 
         15 => 'Fifteen',
         16 => 'Sixteen', 
         17 => 'Seventeen', 
         18 => 'Eighteen',
         19 => 'Nineteen', 
         20 => 'Twenty',
         30 => 'Thirty',
         40 => 'Forty', 
         50 => 'Fifty', 
         60 => 'Sixty',
         70 => 'Seventy', 
         80 => 'Eighty', 
         90 => 'Ninety'
     );

     $digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

     while( $i < $digits_length ) {
         $divider = ($i == 2) ? 10 : 100;
         $number = floor($no % $divider);
         $no = floor($no / $divider);
         $i += $divider == 10 ? 1 : 2;
         if ($number) {
             $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
             $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
             $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
         } else {
          $str[] = null;
         }
     }

     $Taka = implode('', array_reverse($str));
     $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paisa' : '';

     return ($Taka ?  $Taka . 'Taka ' : '') . $paise;
 }
?>
<!--
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Convert Number to Words in Indian currency format with paise value</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  </head>
  <body>
    <div class="container">
     <div class="row">
      <h1 class="text-center mt-5 mb-5">Convert Number to Words in Indian Currency</h1>
      <div class="col-md-6 offset-3">
       <form action="" method="POST">
       <div class="mb-3">
         <label for="amount" class="form-label">Amount</label>
         <input type="number" class="form-control" name="amount" placeholder="Enter Amount">
      </div>
      <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
      </div>
    <?php 
    if (isset($_POST['submit'])) {
     $amount = $_POST['amount'];
     //echo "<h2 class='text-center mt-3 text-success'>".getConvertNumberToWord($amount)."</h2>";
    }
   ?>
     </div>
    </div>
  </body>
</html>
-->
<!-- end number to word -->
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
                <table style="border:1px solid #000; width:800px">
                    <tr>
                    <td style="border-right:0px solid #000;padding: 10px 0;width:120px;text-align:center"><img src="uploads/dysin_logo.gif" height="90px" width="90px"></td>
                    <td style="border-right:0px solid #000;padding: 30px 0;width:300px;text-align:center;font-size:15pt;font-weight:bold">DYSIN<br> INTERNATIONAL LIMITED</td>
                    
                    <td style="font size:15pt;text-align:center">&nbsp;<b>Calibration Laboratory</b><br>&nbsp;2/K, Road-04,Plot-19, Rupnagar I/A<br>&nbsp;Mirpur, Dhaka-1216</td>
                    </tr>
                </table>
                
                <table style="border-left:1px solid #000;border-right:1px solid #000;border-bottom:1px solid #000; width:800px">
                    <tr>
                    <td style="border-right:0px solid #000;width:120px;text-align:left"/>&nbsp;Date: <?php echo date("d/m/Y");?></td>
                    <td style="border-right:0px solid #000;width:480px;text-align:center;font-size:15pt;font-weight:bold">
                        <?php
                            if($meta['offer_headline']){
                        ?>
                        <a href="javascript:void(0)" id="update_offer_title"><?php echo $meta['offer_headline'] ?></a>
                        <?php }else{ ?>
                        <a href="javascript:void(0)" id="update_offer_title">Price offer for Calibration</a>
                        <?php } ?>
                    </td>
                    <td style="font size:15pt;text-align:center">S/N: <?php echo $year ?>/<?php echo $month?>/<?php echo $_GET['id'] ?>/<?php echo $meta['revision_no']?></td>
                    <!--<td style="font size:15pt;text-align:center">S/N: <?php echo $meta['receipt_no']?><?php echo $_GET['id'] ?>/<?php echo $meta['revision_no']?></td> -->
                    </tr>
                </table>
                <script>
                     $('#update_offer_title').click(function(){
                        uni_modal('Update Offer Headline','update_offer_title_modal.php?id=<?php echo $_GET['id'] ?>')
                      })
                </script>
                <br>
                <table style="border:0px solid #000; width:800px">
                    <tr>
                    <td style="border-right:0px solid #000;width:500px;text-align:left;font-size:13pt;font-weight:normal">
                        <?php
                            echo'<b>';echo $company_name; echo'</b>';echo'<br>';echo'<b>Address: </b>';
                            if(empty($meta['offer_address'])){
                                echo $company_address;
                            }else{
                                echo $meta['offer_address'] ;
                            }
                            echo'<br>';echo'<br>';
                            //echo '<b>';echo'Kind Attention: ';echo $poc; echo '<b>';
                        ?>
                    </td>
                    <td style="font size:15pt;text-align:center"></td> 
                    </tr>
                </table>
                
                <table style="border:0px solid #000; width:800px;">
                    <tr>
                    <td style="border-right:0px solid #000;width:500px;text-align:left;font-size:11pt;font-weight:normal; text-align:justify;">
                      Dear Sir<br><br>
                      <?php 
                        if($meta['offer_header']){
                            echo $meta['offer_header'];
                        }else{
                      ?>
                      <?php
                        $qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_1'";
                        $result=mysqli_query($conn,$qry1);
                        while($row_1=mysqli_fetch_array($result)){
                            echo $row_1['text'];
                        }
                      ?>
                      <?php } ?>
                    </td>
                    </tr>
                </table>
                <br>
		        <table style="border:1px solid #000; width:800px; font-size:11pt;" cellspacing="0" cellpadding="0">
		        <!--<table cellspacing="0" cellpadding="0" border="1" style="width:800px; font-size:11pt;">-->
                  <thead>
                    <tr style="border-bottom:0px solid #000;">
                      <th scope="col" style="text-align:center;border-right:1px solid #000;">S/L</th>
                      <th scope="col" style="text-align:center;">Products/Items Name</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #000;">Description</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #000;border-right:0px solid #000;">Per Unit Price</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #000;border-right:0px solid #000;">Quantity</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #000;border-right:0px solid #000;">Amount</th>
                    </tr>
                  </thead>
                  <tbody> 
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from work_order_chd where main_offer_id='".$meta['id']."' order by id DESC"; echo $q;
					    //$qry = $conn->query("SELECT * from work_order_chd where order_mst_id='".$meta['order_no']."' order by id DESC");
					    //$qry = $conn->query("SELECT * from offer_chd where offer_id='".$meta['id']."' order by id DESC");
					     $qry = $conn->query("SELECT * from offer_chd where main_offer_id='".$meta['id']."' order by id ASC");
        					while($row= $qry->fetch_assoc()):
        					   $sid= $row['service_id']; 
        					   $currency= $row['currency']; 
        					   $unit_tax=$row['unit_tax'];
					?>
                    <tr style="border:1px solid #000;border-bottom:1px solid #000;">
                      <th scope="row" style="text-align:center;border-right:1px solid #000;border-top:1px solid #000;border-bottom:0px solid #000;font-weight:normal"><?php echo $i++ ?></th>
                      <td style="text-align:center;border-top:1px solid #000;border-bottom:0px solid #000;">
                     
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
                      <td style="text-align:center;border-left:1px solid #000;border-top:1px solid #000;border-bottom:0px solid #000;">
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
                      <td style="text-align:center;border-left:1px solid #000;border-right:0px solid #000;border-top:1px solid #000;border-bottom:0px solid #000;"><?php echo $currency;echo'&nbsp;';echo ucwords($row['unit_price']) ?>&nbsp;</td> 
                      <td style="text-align:center;border-left:1px solid #000;border-right:0px solid #000;border-top:1px solid #000;border-bottom:0px solid #000;"><?php echo ucwords($row['qty']) ?>&nbsp;</td>
                      <td style="text-align:right;border-left:1px solid #000;border-right:0px solid #000;border-top:1px solid #000;border-bottom:0px solid #000;"><?php echo $currency;echo'&nbsp;';echo ucwords($row['unit_price']*$row['qty']) ?>&nbsp;</td> 
                    </tr>
                    <?php endwhile ?>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Sub Total&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;">
                            <?php
                                $t="SELECT sum(unit_price*qty) as total from offer_chd where main_offer_id='".$meta['id']."'AND delete_cd='Y'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                echo'<b>';echo $currency;echo'&nbsp;';
                                echo $total;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    <?php
                        $d="SELECT sum(discount) as dis from offer_chd where main_offer_id='".$meta['id']."'";
                        $rd=mysqli_query($conn,$d);
                        while($row_d=mysqli_fetch_array($rd)){
                             $discount=$row_d['dis'];
                             
                        }
                    $dis= $discount;    
                    $ad=$total-$dis;
                    ?>
                    <?php if ($discount > 0 ) {?>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Discount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;">
                            <?php 
                            echo'<b>';echo $currency;echo'&nbsp;';
                            echo $dis;echo '&nbsp;'
                            ;?>   </b>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Total Amount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;">
                            <?php
                               echo'<b>';echo $currency;echo'&nbsp;';
                               echo '&nbsp;'; echo $ad;echo '&nbsp;';
                            ?></b>
                        </td>
                    </tr>
                    <?php } ?>
                <!-- group discount -->  
                    <?php
                        $gd="SELECT group_discount, (SELECT `vat_percent` FROM `tbl_vat` WHERE `company_code`='$com' and `year_code`='$yearin' and`delete_cd`='Y' ) as tax_percentage  from offer_msts where id='".$_GET['id']."'";
                        //echo $gd;
                        $grd=mysqli_query($conn,$gd);
                        while($row_gd=mysqli_fetch_array($grd)){
                             $gdiscount=$row_gd['group_discount'];
                             $tax_percentage=$row_gd['tax_percentage'];
                             
                        }
                    $group_discount= $gdiscount;    
                    $ad=$total-$dis-$group_discount;
                    ?>
                    
                    
                    
                    
                    
                  <?php if ($group_discount > 0 ) {?>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Special Discount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;">
                            <?php 
                            echo'<b>';echo $currency;echo'&nbsp;';
                            echo $gdiscount;echo '&nbsp;'
                            ;?>   </b>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Total Amount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;">
                            <?php
                               echo'<b>';echo $currency;echo'&nbsp;';
                               echo '&nbsp;'; echo $ad;echo '&nbsp;';
                            ?></b>
                        </td>
                    </tr>
                    <?php } ?>
                <!-- group discount end -->    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;"><b>Vat on Service @<?php echo $unit_tax ?>% =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;">
                            <?php
                                $t="SELECT sum(tax) as total from offer_chd where main_offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                   // $vtotal=$row_t['total'];
                                   $vtotal=$ad*$tax_percentage/100;
                                }
                                echo'<b>';echo $currency;echo'&nbsp;'; 
                                echo $vtotal;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #000;border-top:1px solid #000;border-bottom:1px solid #000;"><b>Total Payable Amount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #000;border-bottom:1px solid #000;"><b>
                            <?php
                                $t="SELECT sum(price) as total from offer_chd where main_offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                echo'<b>';echo $currency;echo'&nbsp;';
                                echo $totalPayableAmount=$vtotal+$ad;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    
                    <tr><td colspan="6">
                    &nbsp;<b>In Word: </b><?php echo getConvertNumberToWord($totalPayableAmount); ?>
                    </td>
                    </tr>
                   
                    <tr><td colspan="6"></td></tr>
                   </tbody>
                </table>
                <br>
                <table style="border:0px solid #000; width:800px">
                    <tr>
                    <td style="border-right:0px solid #000;width:500px;text-align:left;font-size:11pt;font-weight:normal; text-align:justify">
                    <?php 
                        if($meta['offer_footer']){
                            echo $meta['offer_footer'];
                    ?>
                    <!-- EDIT TEXT
                    <a href="javascript:void(0)" id="update_footer_text""><font color="blue"><i>Edit Text</i></font></a>
                    <script>
                     $('#update_footer_text').click(function(){
                        uni_modal('Update Footer Text','update_footer_text_modal.php?id=<?php echo $_GET['id'] ?>')
                      })
                    </script>
                    -->
                    <?php
                        }else{
                    ?>
                      <?php
                        $qry2="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='bodytext_2'";
                        $result2=mysqli_query($conn,$qry2);
                        while($row_2=mysqli_fetch_array($result2)){
                            echo $row_2['text'];
                        }
                      ?>
                      <?php } ?>
                    </td>
                    </tr>
                    <tr><td>
                        <script>
                         $('#update_offer_title').click(function(){
                            uni_modal('Update Offer Headline','update_offer_title_modal.php?id=<?php echo $_GET['id'] ?>')
                          })
                        </script>
                    </td></tr>
                </table>
                
                <br><br>
                <p align="left">
                    Please confirm your acceptance.<br><br><b><i>Sincerely</i></b><br><br>
                    <?php 
                        $qry3="SELECT designation,address,email,signature,mobile from users where id='".$_SESSION['login_id']."'"; 
                        $result3=mysqli_query($conn,$qry3);
                        while($row_3=mysqli_fetch_array($result3)){
                            $address=$row_3['address'];
                            $email=$row_3['email'];
                            $signature=$row_3['signature'];
                            $mobile=$row_3['mobile']; 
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
                    Mobile : <?php //echo ucwords($mobile) ?>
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
<div style="width:800px">
    <div class="col-lg-12" style="border:0px solid #333">
        <div class="row" style="border:0px solid #333">
            <div class="col-md-3">
                <div class="form-group">
                	<a target="_blank" href="<?php echo $baseref; ?>pdf_proposal.php?company_code=<?php echo $com; ?>&order_child_no=<?php echo $_GET['id']; ?>&cid=<?php echo $_GET['cid']; ?>&uid=<?php echo $lid; ?>" class="btn btn-flat form-control  bg-gradient-primary" >Print Now !!!</a>
                	<!--<input type="button" value="Print Now!!!" onclick="printDiv()" class="btn btn-flat form-control  bg-gradient-primary" >-->
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                	<a onclick="history.back()" class="btn btn-flat form-control  bg-gradient-primary">Back</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <a href="javascript:void(0)" id="group_dis" class="btn btn-flat  bg-gradient-primary">Add Group Discount</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <a href="javascript:void(0)" id="create_address" class="btn btn-flat  bg-gradient-primary">Add Revise Address</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
     $('#create_address').click(function(){
        uni_modal('Create New Address','create_address_modal.php?id=<?php echo $_GET['id'] ?>')
      })
</script>
<script>
     $('#group_dis').click(function(){
        uni_modal('Group Discount','create_group_discount.php?id=<?php echo $_GET['id'] ?>')
      })
</script>
    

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
					},200)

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