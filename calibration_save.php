<?php 
include('config/db.php') ;

    $t1 = $_POST['t1'];
    $t2 = $_POST['t2'];
    $t3 = $_POST['t3'];
    $t4 = $_POST['t4'];
    $t5 = $_POST['t5'];
    $parameter_name = $_POST['parameter_name'];
    $specified_value = $_POST['specified_value'];
    $id=$_POST['id'];
    $user=$_POST['user'];
    $entry_by=$_POST['entry_by'];
    $ip=$_POST['ip'];
    $created_at=$_POST['created_at'];
    $updated_at=$_POST['updated_at'];
    $order_no=$_POST['order_no'];
    $order_child_no=$_POST['order_child_no'];
    $service_id=$_POST['service_id'];
    
    $work_instruction_no=$_POST['work_instruction_no'];
    $eq_id=$_POST['eq_id'];
    $Company_Code=$_POST['Company_Code'];
    $checked_by=$_POST['checked_by'];
    $reading_frequence_no=$_POST['reading_frequence_no'];
    $value=$_POST['value'];
    
    $uuc_e_id=$_POST['uuc_e_id'];
    $std_e_id=$_POST['std_e_id'];
//echo $parameter_name;  echo $t1;    
    
//exit;
    foreach($t1 as $index => $t1s)
    {
        $s_t1 = $t1s;
        $s_t2 = $t2[$index];
        $s_t3 = $t3[$index];
        $s_t4 = $t4[$index];
        $s_t5 = $t5[$index];
        $s_parameter_name = $parameter_name;
        $s_specified_value = $specified_value;
        $s_id=$id;
        $s_user=$user;
        $s_entry_by=$entry_by;
        $s_ip = $ip;
        $s_created_at=$created_at;
        $s_updated_at=$updated_at;
        $s_order_no=$order_no;
        $s_order_child_no = $order_child_no;
        $s_service_id = $service_id;
        $s_work_instruction_no = $work_instruction_no;
        $s_eq_id = $eq_id;
        $s_Company_Code= $Company_Code;
        $s_checked_by = $checked_by;
        $s_reading_frequence_no = $reading_frequence_no;
        $s_value= $value;
        
        $s_uuc_e_id= $uuc_e_id;
        $s_std_e_id= $std_e_id;

        $query = "INSERT INTO raw_data (order_no,order_child_no,service_id,std_e_id,uuc_e_id,Company_Code,work_instruction_no,eq_id,parameter_name,specified_value,t1,t2,t3,t4,t5,reading_frequence_no,value,user,entry_by,checked_by,ip,lat,created_at,updated_at) VALUES 
        ('$s_order_no','$s_order_child_no','$s_service_id','$s_std_e_id','$s_uuc_e_id',$s_Company_Code,'$s_work_instruction_no','$s_eq_id','$s_parameter_name','$s_specified_value','$s_t1','$s_t2','$s_t3','$s_t4','$s_t5','$s_reading_frequence_no','$s_value','$s_user','$s_entry_by','$s_checked_by','$s_ip','$s_lat','$s_created_at','$s_updated_at')";
        $query_run = mysqli_query($conn, $query);
        //echo $query;var_dump($query);
    }
    
    if($query_run){
		echo 1;
	}
    exit;
if($query_run){
		echo " <script> window.location='./welcome.php?page=instruction_to_store_to_pay_supplier&action=007' </script> ";
	}
exit;

if($f_action=='save'){
	$today = date("d-m-Y");
	$t=date('h:i:s', time());
	$query="INSERT INTO communication(ComId, TaskId, SenderId, RecvId, dte, time, message, status) 
	VALUES ('$comp','$TaskId','$RecvId','$SenderId','$today','$t','$reply','0')";
	//var_dump($query);
	//exit;
	$result=mysqli_query($conn,$query);	
	if($result){
		$update="update communication set status='1' where id='$MasterKey'";
		//var_dump($update);
		$res_update=mysqli_query($conn,$update);
		//echo " <script> window.location='./welcome.php?page=reply_to_sender&f_action=007&MasterKey=".$MasterKey."' </script> ";
	}
}
?>
<div class="container-fluid">
	<div id="msg"></div>
	<div class="row">
		<div class="col-md-12">	
	<?php
		if($f_action=='007'){
			echo'<h3>Message Sending Successfull!!!</h3>';
		}
	?>
		</div>
	</div>
	
</div>
