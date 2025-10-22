<?php
session_start();
ini_set('display_errors', 1);
include 'utilities/image_compresser.php';
Class Action {
	private $db;

	public function __construct() {
		ob_start();
   	include 'config/db.php';
    
    $this->db = $conn;
	}
	function __destruct() {
	    $this->db->close();
	    ob_end_flush();
	}

	function login(){
		extract($_POST);
			$qry = $this->db->query("SELECT *,concat(firstname,' ',lastname) as name FROM tbl_admin where adminUser = '".$email."' and adminPass =password('$password')  ");
			//var_dump($qry);
		if($qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
				return 1;
		}else{
			return 2;
		}
	}
	function logout(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:index.php");
	}
	function login2(){
		extract($_POST);
			$qry = $this->db->query("SELECT *,concat(lastname,', ',firstname,' ',middlename) as name FROM students where student_code = '".$student_code."' ");
		if($qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['rs_'.$key] = $value;
			}
				return 1;
		}else{
			return 3;
		}
	}

	function save_user(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','cpass','password')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(!empty($password)){
					$data .= ", password=md5('$password') ";

		}
		if(!empty($id)){
		//$q="SELECT * FROM users where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''); echo $q;
		$check = $this->db->query("SELECT * FROM users where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		}
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		if($_FILES['signature']['tmp_name'] != ''){
			$sig = strtotime(date('y-m-d H:i')).'_'.$_FILES['signature']['name'];
			$move = move_uploaded_file($_FILES['signature']['tmp_name'],'uploads/'. $sig);
			//$s='uploads/'.$sig;
		    $data .= ", signature = '$sig' ";
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO users set $data");
			//$insertedId = mysqli_insert_id($conn);
			
		}else{
			$save = $this->db->query("UPDATE users set $data where id = $id");
		}
		//echo $data;
		//exit;
		/*
		if($save){
			$q="select MAX(id) as mid from users";
			//$q=$this->db->query("select MAX(id) as mid from users");
			$r=mysqli_query($conn,$q);
			echo $mid=$q['mid'];
				$save_1 = $this->db->query("INSERT INTO employee_msts (Emp_Code,Role_Id,dept,Company_Code,Emp_Name,Emp_Email,username,Emp_password)
				values('".$mid."','".$role_id."','".$department."','".$Company_Code."','".$name."','".$email."','".$password."')");
			
			//echo $this;
		*/
		if($save){
			return 1;
			
		}
	}
	/*
	function save_user(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','cpass','password')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		if(!empty($password)){
					$data .= ", password=password('$password') ";

		}
		//$check = $this->db->query("SELECT * FROM tbl_admin where adminUser ='$adminUser' ".(!empty($id) ? " and adminId != {$id} " : ''))->num_rows;
		//if($check > 0){
			//return 2;
			//exit;
		//}
		if(isset($_FILES['image']) && $_FILES['image']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['image']['name'];
			$move = move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'. $fname);
			$data .= ", image = 'uploads/$fname' ";

		}
		//echo $data;
		//exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO users set $data");
		}else{
			$save = $this->db->query("UPDATE users set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	*/
	function signup(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','cpass')) && !is_numeric($k)){
				if($k =='password'){
					if(empty($v))
						continue;
					$v = md5($v);

				}
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}

		$check = $this->db->query("SELECT * FROM tbl_admin where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
			$data .= ", avatar = '$fname' ";
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_admin set $data");

		}else{
			$save = $this->db->query("UPDATE tbl_admin set $data where id = $id");
		}

		if($save){
			if(empty($id))
				$id = $this->db->insert_id;
			foreach ($_POST as $key => $value) {
				if(!in_array($key, array('id','cpass','password')) && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
					$_SESSION['login_id'] = $id;
				if(isset($_FILES['img']) && !empty($_FILES['img']['tmp_name']))
					$_SESSION['login_avatar'] = $fname;
			return 1;
		}
	}

	function update_user(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','cpass','table','password')) && !is_numeric($k)){
				
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		/*
		$check = $this->db->query("SELECT * FROM tbl_admin where email ='$email' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		*/
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		if(!empty($password))
			$data .= " ,password=md5('$password') ";
			//$data .= " ,password=password('$password') ";
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_admin set $data");
		}else{
			$save = $this->db->query("UPDATE users set $data where id = $id");
		}

		if($save){
			foreach ($_POST as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
			if(isset($_FILES['img']) && !empty($_FILES['img']['tmp_name']))
					$_SESSION['login_avatar'] = $fname;
			return 1;
		}
	}
	function delete_user(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM users where id = ".$id);
		if($delete)
			return 1;
	}
	function save_system_settings(){
		extract($_POST);
		$data = '';
		foreach($_POST as $k => $v){
			if(!is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if($_FILES['cover']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['cover']['name'];
			$move = move_uploaded_file($_FILES['cover']['tmp_name'],'../assets/uploads/'. $fname);
			$data .= ", cover_img = '$fname' ";

		}
		$chk = $this->db->query("SELECT * FROM system_settings");
		if($chk->num_rows > 0){
			$save = $this->db->query("UPDATE system_settings set $data where id =".$chk->fetch_array()['id']);
		}else{
			$save = $this->db->query("INSERT INTO system_settings set $data");
		}
		if($save){
			foreach($_POST as $k => $v){
				if(!is_numeric($k)){
					$_SESSION['system'][$k] = $v;
				}
			}
			if($_FILES['cover']['tmp_name'] != ''){
				$_SESSION['system']['cover_img'] = $fname;
			}
			return 1;
		}
	}
	function save_image(){
		extract($_FILES['file']);
		if(!empty($tmp_name)){
			$fname = strtotime(date("Y-m-d H:i"))."_".(str_replace(" ","-",$name));
			$move = move_uploaded_file($tmp_name,'assets/uploads/'. $fname);
			$protocol = strtolower(substr($_SERVER["SERVER_PROTOCOL"],0,5))=='https'?'https':'http';
			$hostName = $_SERVER['HTTP_HOST'];
			$path =explode('/',$_SERVER['PHP_SELF']);
			$currentPath = '/'.$path[1]; 
			if($move){
				return $protocol.'://'.$hostName.$currentPath.'/assets/uploads/'.$fname;
			}
		}
	}
	
	//save reply
	function save_reply(){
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
		
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO communication set $data");
		}else{
			$save = $this->db->query("UPDATE communication set $data where id = $id");
		}
//echo $data;
		if($save){
			return 1;
		}
	}
	// end of save reply
	
	//save save_customer
	function save_customer(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		
		$check = $this->db->query("SELECT * FROM customer where cus_company_code  ='$cus_company_code' ".(!empty($id) ? " and adminId != {$id} " : ''))->num_rows;
		if($check > 0){
		    return 2;
			exit;
		}
		*/
		if(empty($id)){
			$save = $this->db->query("INSERT INTO customer set $data");
		}else{
			$save = $this->db->query("UPDATE customer set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_customer(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM customer where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save save_customer
	
	//save Element
	function save_element1(){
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
	
			$save = $this->db->query("INSERT INTO element_master set $data");
		
        //echo $data;
		if($save){
			return 1;
		}
	}
	
	
	function save_element(){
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
		$element_id=$_POST['element_id'];
		if(empty($element_id)){
			$save = $this->db->query("INSERT INTO element_master set $data");
		}else{
			$save = $this->db->query("UPDATE element_master set $data where element_id = $element_id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_element(){
		extract($_POST);
		$id=isset($_POST['element_id']);
		$delete = $this->db->query("DELETE FROM element_master where element_id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Element
	
	
	//save Report Template
	function save_rt(){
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
		if(isset($_FILES['file_path']) && $_FILES['file_path']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['file_path']['name'];
			$move = move_uploaded_file($_FILES['file_path']['tmp_name'],'uploads/'. $fname);
			$data .= ", file_path = '$fname' ";

		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO report_templatte set $data");
		}else{
			$save = $this->db->query("UPDATE report_templatte set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_rt(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM report_templatte where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Report Template
	
	//save approval
	//save Work Order MST
	function save_approval(){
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
		if($_POST['approved_status']=='Approved'){
		    $approved_by=$_POST['user'];
		}elseif($_POST['approved_status']=='Reviewed'){
		    $reviewed_by=$_POST['user'];
		}
		//echo $_POST['approved_status'];
		//echo $_POST['certificate'];
		if($_POST['approved_status'] =='Approved'){
		    $save = $this->db->query("UPDATE work_order_chd set issue_date='".$_POST['issue_date']."', due_date='".$_POST['due_date']."', approved_status='".$_POST['approved_status']."', 
		    approved_by='$approved_by', certificate='".$_POST['certificate']."'  where eq_uuc= '".$_POST['eq_uuc']."' and   order_mst_id = '".$_POST['order_mst_id']."'");
		}else if($_POST['approved_status'] =='Reviewed'){
		    $save = $this->db->query("UPDATE work_order_chd set approved_status='".$_POST['approved_status']."', reviewed_by='$reviewed_by' where id = $id");
		}else if($_POST['approved_status'] !='Approved' || $_POST['approved_status'] !='Reviewed'){
		    $save = $this->db->query("UPDATE work_order_chd set issue_date='".$_POST['issue_date']."', due_date='".$_POST['due_date']."',approved_status='".$_POST['approved_status']."' where eq_uuc= '".$_POST['eq_uuc']."' and   order_mst_id = '".$_POST['order_mst_id']."'");
		}else{
		    $save = $this->db->query("UPDATE work_order_chd set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	//end of save approval
	
	//save transfer_technician
	function save_transfer_technician(){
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
		
		$save = $this->db->query("UPDATE work_order_chd SET approved_status='New',approved_ip='".$_POST['approved_ip']."' ,approved_user='".$_POST['approved_user']."',	approved_at='".$_POST['approved_at']."' where order_mst_id = '".$_POST['order_mst_id']."' AND delete_cd='Y'");
        //echo $data;
		if($save){
			return 1;
		}
	}
	//end of save transfer_technician
	
	//save Standard Calibration Info
	function save_std_cal_info(){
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
		if($_FILES['path']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['path']['name'];
			$move = move_uploaded_file($_FILES['path']['tmp_name'],'uploads/'. $fname);
			$data .= ", path = '$fname' ";
		}
		/*
		if(isset($_FILES['path']) && $_FILES['path']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['path']['name'];
			$move = move_uploaded_file($_FILES['path']['tmp_name'],'uploads/'. $fname);
			$data .= ", path = '$fname' ";

		}
		*/

		if(empty($id)){
			$save = $this->db->query("INSERT INTO std_cal_msts set $data");
		}else{
			$save = $this->db->query("UPDATE std_cal_msts set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_std_cal_info(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM std_cal_msts where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Standard Calibration Info
	
	//save Work Order MST
	function save_wom(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		*/
		if(empty($id)){
			$save = $this->db->query("INSERT INTO work_order set $data");
		}else{
			$save = $this->db->query("UPDATE work_order set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_wom(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM work_order where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Work Order MST
	
	//save Worksheet Formula
	function save_wf(){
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
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO worksheet_formula set $data");
		}else{
			$save = $this->db->query("UPDATE worksheet_formula set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_wf(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM worksheet_formula where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Worksheet Formula
	
	
	//save Work Order Child
	function save_woc(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		*/
		if(empty($id)){
			$save = $this->db->query("INSERT INTO work_order_chd set $data");
		}else{
			$save = $this->db->query("UPDATE work_order_chd set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_woc(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM work_order_chd where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Work Order Child
	
	//save Work Order Child Details from MST
	function save_woc_d(){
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
		
		
			$save = $this->db->query("INSERT INTO work_order_chd set $data");
		
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_woc_d(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM work_order_chd where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Work Order Child Details from MST
	
	//upadte work child
	function save_woc_update(){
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
	$save = $this->db->query("UPDATE work_order_chd set $data where id= $id");
		
   //echo $data;
		if($save){
			return 1;
		}
	}
	//end of updation work child
	
	//save Offer MST
	function save_offer(){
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
		
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO offer_msts set $data");
		}else{
			$save = $this->db->query("UPDATE offer_msts set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_offer(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM offer_chd where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Offer MST
	
	//save Offer CHD
	function save_offer_chd(){
		extract($_POST);
		$data = "";
		/*
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		*/
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','service_id')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$f=isset($_POST['flag']);
		if(isset($service_id)){
			$data .= ", service_id='".implode(',',$service_id)."' ";
		}
		if(empty($f)){
	        $save = $this->db->query("INSERT INTO offer_chd set $data");
		}else{
		    $save = $this->db->query("UPDATE offer_chd set $data where id='$id'"); 
		}
		//echo $data;
		if($save){
			return 1;
		}
	}
	function delete_offer_chd(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM offer_chd where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Offer CHD
	
    //save save_eq_group
	function save_eq_gr(){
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
		if(empty($id)){
			$save = $this->db->query("INSERT INTO equipment_group set $data");
		}else{
			$save = $this->db->query("UPDATE equipment_group set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_eq_gr(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM equipment_group where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save save_eq_group	
	
	//save save_eq_detail
	function save_eq_detail(){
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
		$save = $this->db->query("INSERT INTO equipment set $data");
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_eq_detail(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM equipment where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save save_eq_detail
	
	
	
	//save Equipment
	function save_eq(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		*/
		if(empty($id)){
			$save = $this->db->query("INSERT INTO equipment set $data");
		}else{
			$save = $this->db->query("UPDATE equipment set $data where id = $id");
			
			$save = $this->db->query("INSERT INTO `work_order_chd`(`customer_id`, order_mst_id,`eq_uuc`,  `resolution`, `range1`, `unit`, `ip`, `user`, `created_at`) VALUES 
			('".$_POST['customer_id']."','".$_POST['order_mst_id']."','".$_POST['eq_uuc']."','".$_POST['eq_resolution']."','".$_POST['eq_range']."','".$_POST['eq_unit']."','".$_POST['ip']."',
			'".$_POST['user']."','".$_POST['created_at']."')");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_equipment(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM equipment where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Equipment
	
	//save Equipment AUTO -- 03/08/2024
	function save_eq_auto(){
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
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO equipment set $data");
		}else{
			$save = $this->db->query("UPDATE equipment set $data where id = '".$_POST['eq_uuc']."'");
			
			$save = $this->db->query("UPDATE `work_order_chd` SET
			 `resolution`='".$_POST['eq_resolution']."', 
			 `range1`='".$_POST['eq_range']."', 
			 `unit`='".$_POST['eq_unit']."',
			 approved_status='Open'
			 WHERE id = '$id'");
			/* $q="UPDATE `work_order_chd` SET
			 `resolution`='".$_POST['eq_resolution']."', 
			 `range1`='".$_POST['eq_range']."', 
			 `unit`='".$_POST['eq_unit']."'
			 WHERE id = '".$_POST['eq_uuc']."'"; echo $q;*/
			
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_equipment_auto(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM equipment where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Equipment AUTO
	
	//save Equipment Unit
	function save_equipment_unit(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		*/
		if(empty($id)){
			$save = $this->db->query("INSERT INTO eq_unit set $data");
		}else{
			$save = $this->db->query("UPDATE eq_unit set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_equipment_unit(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM eq_unit where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Equipment Unit
	
	//save Industry
	function save_industry(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		*/
		if(empty($industry_id)){
			$save = $this->db->query("INSERT INTO industry set $data");
		}else{
			$save = $this->db->query("UPDATE industry set $data where industry_id = $industry_id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_industry(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM industry where industry_id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Industry
	
	
	//save service
	function save_service(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		*/
		if(empty($id)){
			$save = $this->db->query("INSERT INTO service set $data");
		}else{
			$save = $this->db->query("UPDATE service set $data where id = $id");
		}
        //echo $data;
		if($save){
			return 1;
		}
	}
	function delete_service(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM service where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Service
	
	//save service Equipment
	function save_service_eq(){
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
		/*
		if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", avatar = '$fname' ";

		}
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO service_equipment set $data");
		}else{
			$save = $this->db->query("UPDATE service_equipment set $data where id = $id");
		}
		*/
        //echo $data;
        $save = $this->db->query("INSERT INTO service_equipment set $data");
		if($save){
			return 1;
		}
	}
	function delete_service_eq(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM service_equipment where industry_id = ".$id);
		if($delete)
			return 1;
	}
	
	function delete_equipment_eq(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM service_equipment where id = ".$id);
		if($delete)
			return 1;
	}
	// end of save Service Equipment
	
	
	//Work Sheet Save
	function save_ws(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		 //echo $data;
		 //exit;
		if($_FILES['path']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['path']['name'];
			$move = move_uploaded_file($_FILES['path']['tmp_name'],'uploads/'. $fname);
			$data .= ", path = '$fname' ";

		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO work_sheet set $data");
		}else{
			$save = $this->db->query("UPDATE work_sheet set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	
	function delete_ws(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM work_sheet where id = ".$id);
		if($delete)
			return 1;
	}
	//End of Work Sheet
	
	//First Task Image Save
	//First Task
	function save_first_task_image(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		 //echo $data;//exit;
		if($_FILES['cover']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['cover']['name'];
			$move = move_uploaded_file($_FILES['cover']['tmp_name'],'../assets/uploads/'. $fname);
			$data .= ", cover_img = '$fname' ";

		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO uploads set $data");
		}else{
			$save = $this->db->query("UPDATE uploads set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	
	function delete_first_task_image(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM uploads where id = ".$id);
		if($delete)
			return 1;
	}
	//End of First Task Image Save
	
	//Save News
	function save_news(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		
		$chk = $this->db->query("select catId from category where catName='".$_POST['catName']."'" );
		foreach($chk->fetch_array() as $k =>$v){
	        $meta[$k] = $v;
		}
		$cid=$meta['catId'];
		
		$chk_1 = $this->db->query("select subcatName from subcategory where subcatId='".$_POST['subcatId']."'" );
		foreach($chk_1->fetch_array() as $m =>$n){
	        $meta_1[$m] = $n;
		}
		$scn=$meta_1['subcatName'];
		
		$data .= ", catId = '$cid' ";
		$data .= ", subcatName = '$scn' ";

		$imageNamesAr = array();
		
		if(isset($_FILES['image']) && $_FILES['image']['tmp_name'] != ''){
			foreach($_FILES['image']['name'] as $key=>$val){
				$inputFileName = $_FILES['image']['name'][$key];
				$uploadImgName = $fname = str_replace('.', '', microtime(true)).substr( $inputFileName, strrpos($inputFileName, '.') );
				//array_push($imgs, $uploadImgName);
				$file_type = $_FILES["image"]["type"][$key];
				$temp_name = $_FILES['image']['tmp_name'][$key];
				if (($file_type == "image/gif") || ($file_type == "image/jpeg") || ($file_type == "image/png") || ($file_type == "image/pjpeg"))
				{
					$imgUploadStatus = compress_image($temp_name, "uploads/news/" . $fname, 90);
					
				} else 
				{
					$imgUploadStatus = move_uploaded_file($_FILES['image']['tmp_name'][$key], 'uploads/news/'. $fname);
				}
				
				if($imgUploadStatus){
					array_push($imageNamesAr, $fname);
				}
			}
		}
		//$data .= ", image = uploads/news/'. $fname";
		$s='uploads/news/'.$fname;
		$data .= ", image = '$s' ";
		//$data .= ", image = '$fname' ";
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_news_1 set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_news_1 set $data where newsId = $id");
		}
		if($save){
		    //echo $data; exit; 
			return 1;
		}
	}
	function delete_news(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_news_1 where newsId = $id");
		if($delete){
			return 1;
		}
	}
	//End News
	
	//Save Video
	function save_video(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		/*
		$chk = $this->db->query("select catId from category where catName='".$_POST['catName']."'" );
		foreach($chk->fetch_array() as $k =>$v){
	        $meta[$k] = $v;
		}
		$cid=$meta['catId'];
		
		$chk_1 = $this->db->query("select subcatName from subcategory where subcatId='".$_POST['subcatId']."'" );
		foreach($chk_1->fetch_array() as $m =>$n){
	        $meta_1[$m] = $n;
		}
		$scn=$meta_1['subcatName'];
		
		$data .= ", catId = '$cid' ";
		$data .= ", subcatName = '$scn' ";
        */
		$imageNamesAr = array();
		
		if(isset($_FILES['path']) && $_FILES['path']['tmp_name'] != ''){
			foreach($_FILES['path']['name'] as $key=>$val){
				$inputFileName = $_FILES['path']['name'][$key];
				$uploadImgName = $fname = str_replace('.', '', microtime(true)).substr( $inputFileName, strrpos($inputFileName, '.') );
				//array_push($imgs, $uploadImgName);
				$file_type = $_FILES["path"]["type"][$key];
				$temp_name = $_FILES['path']['tmp_name'][$key];
				if (($file_type == "image/gif") || ($file_type == "image/jpeg") || ($file_type == "image/png") || ($file_type == "image/pjpeg"))
				{
					$imgUploadStatus = compress_image($temp_name, "uploads/" . $fname, 90);
					
				} else 
				{
					$imgUploadStatus = move_uploaded_file($_FILES['image']['tmp_name'][$key], 'uploads/'. $fname);
				}
				
				if($imgUploadStatus){
					array_push($imageNamesAr, $fname);
				}
			}
		}
		$s='uploads/'.$fname;
		$data .= ", path = '$s' ";
		//$data .= ", path = '$fname' ";
		//$data .= ", image = '$fname' ";
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO video set $data");
		}else{
			$save = $this->db->query("UPDATE video set $data where newsId = $id");
		}
		if($save){
		    //echo $data; exit; 
			return 1;
		}
	}
	function delete_video(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM video where newsId = $id");
		if($delete){
			return 1;
		}
	}
	//End Video
	
	//SAVE CHECK BOX
	function save_checkbox(){
		extract($_POST);
		$data = "";
		/*foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				//if($k == 'Description')
					//$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}*/
		
		$saveCounter = 0;
		$names = $_POST['name'];
		$values = $_POST['value'];
		foreach($names as $k => $v){
			if($values[$k]) {
				$save = $this->db->query("INSERT INTO form_details (name,value)values('".$names[$k]."','".$values[$k]."')");
				if($save) $saveCounter++;
			}
		}
		
		 //echo $data;//exit;
		/*if(empty($id)){
			$save = $this->db->query("INSERT INTO form_details set $data");
		}else{
			$save = $this->db->query("UPDATE form_details set $data where id = $id");
		}*/
		if($saveCounter > 0){
			return 1;
		}
	}
	//var_dump($save);
	//End SAVE CHECK BOX
	
	
	// raw_data start
	function save_raw_data(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		//echo $data;//exit;
		$save = $this->db->query("INSERT INTO raw_data set $data");
		/*
		if(empty($id)){
			$save = $this->db->query("INSERT INTO raw_data set $data");
		}else{
			$save = $this->db->query("UPDATE raw_data set $data where id = $id");
		}
		*/
		if($save){
			return 1;
		}
	}
	function delete_raw_data(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM raw_data_t where id = $id");
		if($delete){
			return 1;
		}
	}
	
	// raw_data end
	
	// project by john start
	function save_project(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if($_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'uploads/'. $fname);
			$data .= ", img = '$fname' ";

		}
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		// echo $data;exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tucon_project set $data");
		}else{
			$save = $this->db->query("UPDATE tucon_project set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_project(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tucon_project where id = $id");
		if($delete){
			return 1;
		}
	}
	
	// project by john end
	
	// account head start
	function save_account_head(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		// echo $data;exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tucon_accounts_heads set $data");
		}else{
			$save = $this->db->query("UPDATE tucon_accounts_heads set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_account_head(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tucon_accounts_heads where id = $id");
		if($delete){
			return 1;
		}
	}
	
	// account head end
	//SAVE Expense Booking
	function save_exp(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){			
			if(empty($data)){
				$data .= " $k='$v' ";
			}else{
				$data .= ", $k='$v' ";
			}			
		}		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tucon_expenses_bookings set $data");
		}else{
			$save = $this->db->query("UPDATE tucon_expenses_bookings set $data where id = $id");
		}
		if($save){			
			return 1;
		}
	}
	//echo $data;
	//End SAVE Expense Booking
	
	function delete_exp(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tucon_expenses_bookings where id = $id");
		if($delete){
			return 1;
		}
	}
	//end of delete Expense Booking
	
	//First Task
	function save_first_task(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		//echo $data;
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		//echo $data;//exit;
		 

		$imageNamesAr = array();
		
		if(isset($_FILES['avatar']) && $_FILES['avatar']['tmp_name'] != ''){
			foreach($_FILES['avatar']['name'] as $key=>$val){
				$inputFileName = $_FILES['avatar']['name'][$key];
				$uploadImgName = $fname = str_replace('.', '', microtime(true)).substr( $inputFileName, strrpos($inputFileName, '.') );
				//array_push($imgs, $uploadImgName);
				$file_type = $_FILES["avatar"]["type"][$key];
				$temp_name = $_FILES['avatar']['tmp_name'][$key];
				if (($file_type == "image/gif") || ($file_type == "image/jpeg") || ($file_type == "image/png") || ($file_type == "image/pjpeg"))
				{
					$imgUploadStatus = compress_image($temp_name, "uploads/" . $fname, 90);
					
				} else 
				{
					$imgUploadStatus = move_uploaded_file($_FILES['avatar']['tmp_name'][$key], 'uploads/'. $fname);
				}
				
				if($imgUploadStatus){
					array_push($imageNamesAr, $fname);
				}
			}
		}
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tucon_task set $data");
		}else{
			$save = $this->db->query("UPDATE tucon_task set $data where id = $id");
		}
		if($save){
			$ip=$_SERVER['REMOTE_ADDR'];
			$today = date("d-m-Y");
			$com=$_POST['company'];
			$uid=$_POST['TaskUser'];
			foreach($imageNamesAr as $key => $fileName){
				$insert_sql = "INSERT INTO tucon_uploads(TaskId, file_name, upload_time,com_id,user, company, ip,dte) 
				VALUES('".$_POST['TaskID']."', '".$fileName."', '".time()."','$com','$uid','$com','$ip','$today')";
				$this->db->query($insert_sql);
			}
			
			return 1;
		}
	}
	//var_dump($save);
	//End First Task
	
	//save company
	function save_company(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if($_FILES['logo']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['logo']['name'];
			$move = move_uploaded_file($_FILES['logo']['tmp_name'],'uploads/'. $fname);
			$data .= ", logo = '$fname' ";

		}
		
		if($_FILES['bimage']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['bimage']['name'];
			$move = move_uploaded_file($_FILES['bimage']['tmp_name'],'uploads/'. $fname);
			$data .= ", bimage = '$fname' ";

		}
		if($_FILES['banner_pic']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['banner_pic']['name'];
			$move = move_uploaded_file($_FILES['bimage']['tmp_name'],'uploads/'. $fname);
			$data .= ", banner_pic = '$fname' ";

		}
		////$q="SELECT * FROM company_msts where Company_Code ='".$_POST['Company_Code']."'";
		//echo $q;
		if(empty($id)){
		$check = $this->db->query("SELECT * FROM company_msts where Company_Code ='".$_POST['Company_Code']."'")->num_rows;
		if($check > 0){
			return 2;
			exit;
		}
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO company_msts set $data");
		}else{
			$save = $this->db->query("UPDATE company_msts set $data where id = $id");
		}
		if($save){
			//echo $data;exit;
			return 1;
		}
	}
	function delete_company(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM company_msts where id = $id");
		if($delete){
			return 1;
		}
	}
	//end company
	
	//save brand
	function save_crm(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_crm set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_crm set $data where id = $id");
		}
		if($save){
		    /*
		    $chk = $this->db->query("select id from tbl_crm order by id DESC LIMIT 1" );
    		foreach($chk->fetch_array() as $k =>$v){
    	        $meta[$k] = $v;
    		}
		    $sid=$meta['id'];
		    $save = $this->db->query("UPDATE tbl_crm set serial='$sid' where id = $sid");
		    */
			return 1;
		}
		
	}
	function delete_crm(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_crm where id = $id");
		if($delete){
			return 1;
		}
	}
	//end crm
	
	//save brand
	function save_brand(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_brand set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_brand set $data where brandId = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_brand(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_brand where brandId = $id");
		if($delete){
			return 1;
		}
	}
	//end brand
	
	//save brand
	function save_tag(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_tag set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_tag set $data where id = $id");
		}
		//echo $data;
		//exit;
		if($save){
			return 1;
		}
	}
	function delete_tag(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_tag where id = $id");
		if($delete){
			return 1;
		}
	}
	//end tag
	
	//save role
	function save_role(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //echo $id;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO role set $data");
		}else{
			$save = $this->db->query("UPDATE role set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_role(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM role where id = $id");
		if($delete){
			return 1;
		}
	}
	//end role
	
	//save placement
	function save_placement(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //echo $id;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_ad_placement set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_ad_placement set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_placement(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_ad_placement where id = $id");
		if($delete){
			return 1;
		}
	}
	//end placement
	
	//save date
	function save_date(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		/*
		if($_FILES['ad']['tmp_name'] != ''){
			$ad = strtotime(date('y-m-d H:i')).'_'.$_FILES['ad']['name'];
			$move = move_uploaded_file($_FILES['ad']['tmp_name'],'uploads/'. $ad);
			$data .= ", path = '$ad' ";
		}
		*/
		
		 //echo $data;
		 //echo $id;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO dte set $data");
		}else{
			$save = $this->db->query("UPDATE dte set $data where id = $id"); 
		}
		if($save){
			return 1;
		}
	}
	function delete_ad(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM dte where id = $id");
		if($delete){
			return 1;
		}
	}
	//end ad
	
	//save bottom_ad
	function save_bottom_ad(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		if($_FILES['ad']['tmp_name'] != ''){
			$ad = strtotime(date('y-m-d H:i')).'_'.$_FILES['ad']['name'];
			$move = move_uploaded_file($_FILES['ad']['tmp_name'],'uploads/'. $ad);
			$data .= ", path = '$ad' ";
		}
		
		 //echo $data;
		 //echo $id;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_bottom_ad set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_bottom_ad set $data where id = $id"); 
		}
		if($save){
			return 1;
		}
	}
	function delete_bottom_ad(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_bottom_ad where id = $id");
		if($delete){
			return 1;
		}
	}
	//end bottom_ad
	
	//save banner
	function save_banner(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		if($_FILES['ad']['tmp_name'] != ''){
			$ad = strtotime(date('y-m-d H:i')).'_'.$_FILES['ad']['name'];
			$move = move_uploaded_file($_FILES['ad']['tmp_name'],'uploads/'. $ad);
			$data .= ", path = '$ad' ";
		}
		
		 //echo $data;
		 //echo $id;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO slider set $data");
		}else{
			$save = $this->db->query("UPDATE slider set $data where id = $id"); 
		}
		if($save){
			return 1;
		}
	}
	function delete_banner(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM slider where id = $id");
		if($delete){
			return 1;
		}
	}
	//end banner
	
	//save cat
	function save_cat(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		/*
		if($_FILES['logo']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['logo']['name'];
			$move = move_uploaded_file($_FILES['logo']['tmp_name'],'uploads/'. $fname);
			$data .= ", logo = '$fname' ";
		}
		*/
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO category set $data");
		}else{
			$save = $this->db->query("UPDATE category set $data where catId = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_cat(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM category where catId = $id");
		if($delete){
			return 1;
		}
	}
	//end cat
	
	//save subcat
	function save_subcat(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		/*
		if($_FILES['logo']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['logo']['name'];
			$move = move_uploaded_file($_FILES['logo']['tmp_name'],'uploads/'. $fname);
			$data .= ", logo = '$fname' ";

		}
		*/
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO subcategory set $data");
		}else{
			$save = $this->db->query("UPDATE subcategory set $data where subcatId = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_subcat(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM subcategory where subcatId = $id");
		if($delete){
			return 1;
		}
	}
	//end subcat
	
	//save item
	function save_item(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		if($_FILES['image']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['image']['name'];
			$move = move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'. $fname);
			$data .= ", image = '$fname' ";
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_product set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_product set $data where productId = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_item(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_product where productId = $id");
		if($delete){
			return 1;
		}
	}
	//end item
	
	//save department
	function save_dept(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO department set $data");
		}else{
			$save = $this->db->query("UPDATE department set $data where id = $id");
		}
		if($save){
			//echo $data;
			return 1;
		}
	}
	function delete_dept(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM department where id = $id");
		if($delete){
			return 1;
		}
	}
	//end department
	
	//save branch
	function save_branch(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO tbl_branch set $data");
		}else{
			$save = $this->db->query("UPDATE tbl_branch set $data where id = $id");
		}
		if($save){
			//echo $data;
			return 1;
		}
	}
	function delete_branch(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM tbl_branch where id = $id");
		if($delete){
			return 1;
		}
	}
	//end branch
	
	//save setting
	function save_setting(){
		extract($_POST);
		$data = "";
		
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		 //echo $data;
		 //exit;
		if(empty($id)){
			$save = $this->db->query("INSERT INTO system_settings set $data");
		}else{
			$save = $this->db->query("UPDATE system_settings set $data where id = $id");
		}
		if($save){
			//echo $data;
			return 1;
		}
	}
	function delete_setting(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM system_settings where id = $id");
		if($delete){
			return 1;
		}
	}
	//end setting
	
	//distribution task
	function distribution_task(){
		$pt=0;
		//$req = file_get_contents("php://input");
		//$req = json_decode($req);
		extract($_POST);
		//return $req['ParentTaskId'];
		//return json_encode($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id','user_ids')) && !is_numeric($k)){
				if(trim($k) == 'ParentTaskId')
					$pt=$v;
				if($k == 'Description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		
		//return $pt;
		if(isset($user_ids)){
			$data .= ", user_ids='".implode(',',$user_ids)."' ";
		}
		/*if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
			$data .= ", avatar = '$fname' ";
		}*/
		
		if(empty($id)){
			$save = $this->db->query("INSERT INTO task set $data");
		}else{
			$save = $this->db->query("UPDATE task set $data where id = $id");
		}
		
		if($save){			
			if($pt!=0)
				$update = $this->db->query("UPDATE `task` set `flag`=`flag`+1 where `TaskId` = '$pt'");			
		return 1;			
		}
		
	}
	function delete_distribution_task(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM task where id = $id");
		if($delete){
			return 1;
		}
	}
	//end of distribution task
	function save_task(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if($k == 'description')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO task_list set $data");
		}else{
			$save = $this->db->query("UPDATE task_list set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_task(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM task_list where id = $id");
		if($delete){
			return 1;
		}
	}
	function save_progress(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k => $v){
			if(!in_array($k, array('id')) && !is_numeric($k)){
				if($k == 'comment')
					$v = htmlentities(str_replace("'","&#x2019;",$v));
				if(empty($data)){
					$data .= " $k='$v' ";
				}else{
					$data .= ", $k='$v' ";
				}
			}
		}
		$dur = abs(strtotime("2020-01-01 ".$end_time)) - abs(strtotime("2020-01-01 ".$start_time));
		$dur = $dur / (60 * 60);
		$data .= ", time_rendered='$dur' ";
		// echo "INSERT INTO user_productivity set $data"; exit;
		if(empty($id)){
			$data .= ", user_id={$_SESSION['login_id']} ";
			
			$save = $this->db->query("INSERT INTO user_productivity set $data");
		}else{
			$save = $this->db->query("UPDATE user_productivity set $data where id = $id");
		}
		if($save){
			return 1;
		}
	}
	function delete_progress(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM user_productivity where id = $id");
		if($delete){
			return 1;
		}
	}
	function get_report(){
		extract($_POST);
		$data = array();
		$get = $this->db->query("SELECT t.*,p.name as ticket_for FROM ticket_list t inner join pricing p on p.id = t.pricing_id where date(t.date_created) between '$date_from' and '$date_to' order by unix_timestamp(t.date_created) desc ");
		while($row= $get->fetch_assoc()){
			$row['date_created'] = date("M d, Y",strtotime($row['date_created']));
			$row['name'] = ucwords($row['name']);
			$row['adult_price'] = number_format($row['adult_price'],2);
			$row['child_price'] = number_format($row['child_price'],2);
			$row['amount'] = number_format($row['amount'],2);
			$data[]=$row;
		}
		return json_encode($data);

	}
}