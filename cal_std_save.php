<?php
include('config/db.php') ;
$tableName = "std_cal_chds_new";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming the form was submitted with correct structure
    $names = $_POST['parameter_name'];
    $position = $_POST['position'];
    $specified_value = $_POST['specified_value'];
    $uncert = $_POST['uncertainty'];
    $resol = $_POST['resolution'];
    $john = 0;
    
    //$numTrials = count($_POST['trial1']); // Get the number of trials per row
    $numTrials = count($_POST['t1']); // Get the number of trials per row
    //echo $numTrials; exit;
    $trials=$numTrials/2;
    $trial_repeat=$numTrials/2;
    //$t1 = $_POST['t1'];
    //$t2 = $_POST['t2'];
    //$t3 = $_POST['t3'];
    //$t4 = $_POST['t4'];
    //$t5 = $_POST['t5'];
    //$parameter_name = $_POST['parameter_name'];
    //$specified_value = $_POST['specified_value'];
    $id=$_POST['id'];
    $order_no=$_POST['order_no'];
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
    
    $standard_used_details=$_POST['standard_used_details'];
    $standard_traceability=$_POST['standard_traceability'];
  
    

    // Loop through each row and insert data into the database
    foreach ($names as $key => $name) {
        
        $sql = "INSERT INTO $tableName (standard_used_details,standard_traceability,parameter_name,position,specified_value,uncertainty,resolution,uuc_e_id,std_e_id,order_child_no,service_id,created_at,entry_by,user,ip,work_instruction_no,Company_Code,reading_frequence_no,value,order_no,trials,eq_id";
        $values = "('$standard_used_details','$standard_traceability','$name','$position[$john]','$specified_value[$john]','$uncert[$john]','$resol[$john]','$uuc_e_id','$std_e_id','$order_child_no','$service_id','$created_at','$entry_by','$user','$ip','$order_no','$Company_Code','$reading_frequence_no','$value','$order_no','$trials','$eq_id'";

        // Add trial values to SQL query
        for ($i = 1; $i <= $numTrials; $i++) {
            $trialValue = $_POST["t" . ($key + 1)][$i - 1]; // Adjust key index
            $sql .= ", t$i";
            $values .= ", '$trialValue'";
        }

        $sql .= ") VALUES $values)";
        //echo $sql; exit;
        // Execute the query
        if ($conn->query($sql) !== TRUE) {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $john=$john+1;
    }
    //$sql_1="UPDATE work_order_chd SET trial_repeat='$trial_repeat' where id='$order_child_no'";
    //$res=mysqli_query($conn,$sql_1);
    echo 1;
    exit;
    echo "Data inserted successfully!";
    
    // Define the URL to John's page
        $johnPageUrl = 'welcome.php?page=john_bd';
        $johnIndexPageUrl = 'welcome.php?page=john_index';

    // Create a link to John's page
       echo '<P>';
       echo '<a href="' . $johnPageUrl . '">Visit John\'s Bangladesh Map Page</a>';
       echo '<br><br>';
       echo '<a href="' . $johnIndexPageUrl . '">Visit back to John\'s Index Page</a>';
       echo'</P>';
    
} else {
    echo "Invalid request!";
}

$conn->close();
?>
