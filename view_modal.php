<?php 
 include('config/db.php') ;
 if(isset($_POST["order_id"]))  
 {  
      $output = '';  
      //$connect = mysqli_connect("localhost", "root", "", "testing"); 
      $query = "SELECT * FROM work_order_chd WHERE order_mst_id = '".$_POST["order_id"]."'";  echo $query; exit;
      $result = mysqli_query($conn, $query);  
      $output .= '  
      <div class="table-responsive">  
           <table class="table table-bordered" style="color:#000000; border-radius:10px;">';  
      while($row = mysqli_fetch_array($result))  
      {  
           $output .= '  
                <tr>  
                     <td style="width:100%;"><h1 class="menu-title" style="color:#287FD0">'.$row["subcatName"].'</h1></td>  
                </tr> 
                <tr>  
                     <td style="width:100%; color:#333"><img style="width:100%; height: 240px; border-radius:6px" src="'.$baseref.'/admin_new/uploads/'.$row["logo"].'"</td>  
                </tr>
                <tr>  
                     <td style="font-size:14pt;color:#008080">'.$row["des"].'</td>  
                </tr>
                <tr> 
                <td width="100%">
                    <table class="table table-bordered">
                    <tr>
                        <td width="50% align="left" style="color:#008000; font-weight:bold;">Tk. : '.$row["price"].'</td>
                        <td width="50%" style="text-align:right;color:#008000; font-weight:bold;">Person. : '.$row["person"].'</td>
                    </tr>
                    </table>
                </td>
                </tr> 
                <tr>
					<td>
					<form action="manage_cart.php" method="post"> 
					<input type="hidden" class="pid" value='.$row["subcatId"].' name="pid">
					<input type="hidden" name="Company_Code" value='.$row["Company_Code"].' >
					<input type="hidden" value='.$row["subcatName"].' name="pname">
					<input type="hidden" value='.$row["price"].' name="pprice">
					<input type="hidden" class="pimage" value="'.$row['logo'].'" name="pimage">
					<input type="hidden" class="pcode" value='.$row["code"].' name="pcode">
					<input type="number" class="form-control-sm" name="pqty" value="1" style="width:55px;border:1px solid #ebebeb;">
					<input type="submit" class="form-control-sm" value="Order Now" style="border:0px solid #D1F8F3;background-color:#D1F8F3;cursor:pointer">					  
				  </form>
					</td>
				</tr>  
                ';  
      }  
      $output .= "</table></div>";  
      echo $output;  
 }  
 ?>