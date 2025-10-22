<?php
include('config/db.php') ;
extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		//echo $data; exit;
		
		$qty=$_POST['qty'];
		$unit_price=$_POST['unit_price'];
		$unit_tax=$_POST['unit_tax'];
		$tax=($unit_price)*($unit_tax/100);
		$unit_discount=$_POST['unit_discount'];
		$unit_discount_percent=$_POST['unit_discount_percent'];
		
		$discount= $unit_discount*$qty;
		$discount1= (($unit_price)*($unit_discount_percent/100))*$qty;
		
		$price=(($qty*$unit_price)-$discount-$discount1)+((($qty*$unit_price)-$discount-$discount1)*($unit_tax/100));
		
		
		
		//echo $data; exit;
		//$save = "INSERT INTO tbl_crm set $data";
	//  $save = "UPDATE `offer_chd` SET 
	//	`qty`='$qty',
	//	`unit_discount`='$unit_discount',
	//	`unit_discount_percent`='$unit_discount_percent',
	//	`price`='$price'
	//	WHERE `id`='".$_POST['id']."'";
		
		$save = " UPDATE `offer_chd` SET `unit_price`='$unit_price',`price`='$price',
		`tax`='$tax',`discount`='$discount',`unit_tax`='$unit_tax',
		`unit_discount`='$unit_discount',`unit_discount_percent`='$unit_discount_percent',
		`qty`='$qty' WHERE  `id`='".$_POST['id']."'";
		
		
		
		$result=mysqli_query($conn,$save);
			if($result){
			echo 1;
		}
?>