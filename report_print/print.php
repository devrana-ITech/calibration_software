<?php include('../config/db.php') ?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="page-header" style="text-align: center">
    <table style="height:150px; border:1px solid #333">
        <tr><td>HELLO</td></tr>
    </table>
    <br/>
    <button type="button" onClick="window.print()" style="background: pink">
      PRINT ME!
    </button>
  </div>

  <div class="page-footer">
    I'm The Footer
  </div>

  <table>

    <thead>
      <tr>
        <td>
          <!--place holder for the fixed-position header-->
          <div class="page-header-space"></div>
        </td>
      </tr>
    </thead>

    <tbody>
      <tr>
        <td>
          <!--*** CONTENT GOES HERE ***-->
          <div class="page">PAGE 1</div>
          <div class="page">PAGE 2</div>
          <div class="page" style="line-height: 3;">
           <table style="border:0px solid #ccc; width:800px">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:500px;text-align:left;font-size:13pt;font-weight:normal">
                        <?php
                            echo'<b>';echo $company_name; echo'</b>';echo'<br>';echo'<b>Address:</b>';echo $company_address;echo'<br>';echo'<br>';
                            //echo '<b>';echo'Kind Attention: ';echo $poc; echo '<b>';
                        ?>
                    </td>
                    <td style="font size:15pt;text-align:center"></td> 
                    </tr>
                </table>
                
                <table style="border:0px solid #ccc; width:100%;line-height: 3;">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:100%;text-align:left;font-size:13pt;font-weight:normal; text-align:justify;line-height: 3">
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
		        <table style="border:1px solid #ccc; width:100%">
                  <thead>
                    <tr style="border-bottom:1px solid #ccc;">
                      <th scope="col" style="text-align:left;border-right:1px solid #ccc;">S/L</th>
                      <th scope="col" style="text-align:center;">Products/Items Name</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #ccc;">Description</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #ccc;border-right:0px solid #ccc;">Per Unit Price</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #ccc;border-right:0px solid #ccc;">Quantity</th>
                      <th scope="col" style="text-align:center;border-left:1px solid #ccc;border-right:0px solid #ccc;">Amount</th>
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
        					   $currency= $row['currency']; 
        					   $unit_tax=$row['unit_tax'];
					?>
                    <tr style="border:1px solid #ccc;">
                      <th scope="row" style="text-align:center;border-right:1px solid #ccc;;border-top:1px solid #ccc;font-weight:normal"><?php echo $i++ ?></th>
                      <td style="text-align:center;border-top:1px solid #ccc;">
                     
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
                      <td style="text-align:center;border-left:1px solid #ccc;;border-top:1px solid #ccc;">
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
                      <td style="text-align:center;border-left:1px solid #ccc;border-right:0px solid #ccc;border-top:1px solid #ccc;"><?php echo $currency;echo'&nbsp;';echo ucwords($row['unit_price']) ?>&nbsp;</td> 
                      <td style="text-align:center;border-left:1px solid #ccc;border-right:0px solid #ccc;border-top:1px solid #ccc;"><?php echo ucwords($row['qty']) ?>&nbsp;</td>
                      <td style="text-align:right;border-left:1px solid #ccc;border-right:0px solid #ccc;border-top:1px solid #ccc;"><?php echo $currency;echo'&nbsp;';echo ucwords($row['unit_price']*$row['qty']) ?>&nbsp;</td> 
                    </tr>
                    <?php endwhile ?>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:0px solid #ccc;"><b>Sub Total&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;">
                            <?php
                                $t="SELECT sum(unit_price*qty) as total from offer_chd where offer_id='".$meta['id']."'AND delete_cd='Y'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                //echo $currency;echo'&nbsp;';
                                echo'<b>';echo $total;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    <?php
                        $d="SELECT sum(discount) as dis from offer_chd where offer_id='".$meta['id']."'";
                        $rd=mysqli_query($conn,$d);
                        while($row_d=mysqli_fetch_array($rd)){
                             $discount=$row_d['dis'];
                             
                        }
                    $dis= $discount;    
                    $ad=$total-$dis;
                    ?>
                    <?php if ($discount > 0 ) {?>
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Discount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;">
                            <?php 
                            //echo $currency;echo'&nbsp;';
                            echo'<b>'; echo $dis;echo '&nbsp;'
                            ;?>   </b>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Total Amount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;">
                            <?php
                               //echo $currency;echo'&nbsp;';
                               echo'<b>';echo '&nbsp;'; echo $ad;echo '&nbsp;';
                            ?></b>
                        </td>
                    </tr>
                    <?php } ?>
                <!-- group discount -->  
                                    <?php
                        $gd="SELECT group_discount, tax_percentage  from offer_msts where id='".$_GET['id']."'";
                       // echo $gd;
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
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Special Discount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;">
                            <?php 
                            //echo $currency;echo'&nbsp;';
                            echo'<b>'; echo $gdiscount;echo '&nbsp;'
                            ;?>   </b>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Total Amount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;">
                            <?php
                               //echo $currency;echo'&nbsp;';
                               echo'<b>';echo '&nbsp;'; echo $ad;echo '&nbsp;';
                            ?></b>
                        </td>
                    </tr>
                    <?php } ?>
                <!-- group discount end -->    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;"><b>Vat on Service @<?php echo $unit_tax ?>% =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;">
                            <?php
                                $t="SELECT sum(tax) as total from offer_chd where offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                   // $vtotal=$row_t['total'];
                                   $vtotal=$ad*$tax_percentage/100;
                                }
                                //echo $currency;echo'&nbsp;'; 
                                echo'<b>'; echo $vtotal;echo '&nbsp;'
                            ?></b>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="5" style="text-align:right;border-right:1px solid #ccc;border-top:1px solid #ccc;border-bottom:1px solid #ccc;"><b>Total Payable Amount =&nbsp;</b></td>
                        <td style="text-align:right;border-top:1px solid #ccc;border-bottom:1px solid #ccc;"><b>
                            <?php
                                $t="SELECT sum(price) as total from offer_chd where offer_id='".$meta['id']."'";
                                $r=mysqli_query($conn,$t);
                                while($row_t=mysqli_fetch_array($r)){
                                    $total=$row_t['total'];
                                }
                                //echo $currency;echo'&nbsp;';
                                echo'<b>';echo $totalPayableAmount=$vtotal+$ad;echo '&nbsp;'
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
                <table style="border:0px solid #ccc; width:100%">
                    <tr>
                    <td style="border-right:0px solid #ccc;width:500px;text-align:left;font-size:13pt;font-weight:normal; text-align:justify">
                    <?php 
                        if($meta['offer_footer']){
                            echo $meta['offer_footer'];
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
                        $qry1="SELECT text FROM `report_templatte` WHERE report_name='Proposal' and Field_name='signtext'"; echo $qry1;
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
        </td>
      </tr>
    </tbody>

    <tfoot>
      <tr>
        <td>
          <!--place holder for the fixed-position footer-->
          <div class="page-footer-space"></div>
        </td>
      </tr>
    </tfoot>

  </table>

</body>

</html>