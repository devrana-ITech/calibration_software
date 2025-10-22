<?php
include('config/db.php') ;
$com=$_POST['com']; 
$id=$_POST['id'];
$cname=$_POST['cname'];
$data = [
	"status"=>false,
	"id"=>$id,
	"com"=>$com,
	"cname"=>$cname,
];
/*
$check = "SELECT * FROM customer where cus_company_code ='$com' "; //echo $check;
$res=mysqli_query($conn,$check);
$rows = mysqli_num_rows($res);
		//if($rows > 0){
			echo "2";
			//echo "<script>window.location='./welcome.php?page=crm_workshop'</script>";
			//echo 'Duplicate Data';
			//echo "<script>window.location.href='./welcome.php?page=crm_workshop'</script>";
			exit;
		//}else{
*/
		$save = "INSERT INTO customer (cus_company_code, cus_company_name, email, crm_code,address, industry_id, poc, mobile, ip, user, delete_cd, created_at, updated_at) 
        SELECT (select (max(cus_company_code)+1) from customer) as Company_Code1,Company_Name, email, id, address, industry_id, point_of_contact, mobile, ip, user, delete_cd, created_at, 
        updated_at FROM tbl_crm where id='$id' limit 1;";
        //updated_at FROM tbl_crm where Company_Code='$com' limit 1;";
		$data['status']         = true;
	    $data['com']            = $com;
	    $data['cname']          = $cname;
	    $data['id']             = "id";
		//echo $save;exit;
		$result=mysqli_query($conn,$save);
		//echo json_encode($data);
            //exit;
			if($result){
			    $save1 = "UPDATE tbl_crm set convertion_status=1 where id=$id";
		        $result1=mysqli_query($conn,$save1);
			//echo "1";
			echo json_encode($data);
            exit;
			}
?>
