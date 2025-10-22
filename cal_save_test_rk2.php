<?php
include('config/db.php') ;
$tableName = "raw_data_t";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming the form was submitted with correct structure
    $names = $_POST['parameter_name'];
    $position = $_POST['position'];
    $range_new = $_POST['range_new'];
    $unit = $_POST['unit'];
    $param_text = $_POST['param_text'];
    $names = $_POST['parameter_name'];
    $ref_e_id = $_POST['ref_e_id'];
    
    //$numTrials = count($_POST['trial1']); // Get the number of trials per row
    $numTrials = count($_POST['t1']); // Get the number of trials per row
    //echo $numTrials; exit;
    $trials=$numTrials/2;
    $trialsu=(1+$trials);   // from this place the UUC ENtry starts -- john May 1, 2024
    $trial_repeat=$numTrials/2;
    //$t1 = $_POST['t1'];
    //$t2 = $_POST['t2'];
    //$t3 = $_POST['t3'];
    //$t4 = $_POST['t4'];
    //$t5 = $_POST['t5'];
    //$parameter_name = $_POST['parameter_name'];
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
    //$eq_id=$_POST['eq_id'];
    $Company_Code=$_POST['Company_Code'];
    $checked_by=$_POST['checked_by'];
    $reading_frequence_no=$_POST['reading_frequence_no'];
    $value=$_POST['value'];
    
    $uuc_e_id=$_POST['uuc_e_id'];
    $std_e_id=$_POST['std_e_id'];
    
    $relative_humidity=$_POST['relative_humidity'];
    $environmental_details=$_POST['environmental_details'];
    $location=$_POST['location'];
    $resolution=$_POST['resolution'];
    $relative_humidity_unit=$_POST['relative_humidity_unit'];
    
    $temperature=$_POST['temperature'];
    $temperature_unit=$_POST['temperature_unit'];

    // Loop through each row and insert data into the database
    
    
    foreach ($names as $key => $name) {
        $range = $range_new[$key];
        $pt = $param_text[$key];
        $std_e_id_in=$std_e_id[$key];
        $new_unit = $unit[$key];
        $pos = $position[$key];
        $sf = $specified_value[$key];
        $ref = $ref_e_id[$key];
        $sql = "INSERT INTO $tableName (parameter_name,unit,param_text,specified_value,position,range_new,uuc_e_id,std_e_id,ref_e_id,order_child_no,service_id,created_at,entry_by,user,ip,work_instruction_no,Company_Code,reading_frequence_no,value,order_no,trials,relative_humidity,environmental_details,location,resolution,relative_humidity_unit,temperature,temperature_unit";
        $values = "('','$new_unit','$pt','$sf','$pos','$range','$uuc_e_id','$std_e_id_in','$ref','$order_child_no','$service_id','$created_at','$entry_by','$user','$ip','$order_no','$Company_Code','$reading_frequence_no','$value','$order_no','$trials','$relative_humidity','$environmental_details','$location','$resolution','$relative_humidity_unit','$temperature','$temperature_unit'";
        //echo $sql;
        // Add trial values to SQL query
        for ($i = 1; $i <= $numTrials; $i++) 
        {
           
           if ($i < $trialsu)
           
            { 
                $trialValue = $_POST["t" . ($key + 1)][$i - 1]; // Adjust key index
                $sql .= ", t$i";
            
            }
            
            else
            
            { 
              $j=$i-$trials;
               $trialValue = $_POST["t" . ($key + 1)][$i - 1]; // Adjust key index
               $sql .= ", u$j"; 
                
            }
            $values .= ", '$trialValue'";
        
        }

        $sql .= ") VALUES $values)";
        
        // Execute the query
        if ($conn->query($sql) !== TRUE) {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    $sql_1="UPDATE work_order_chd 
    SET 
    trial_repeat='$trial_repeat', 
    approved_status='Open',
    location='$location',
    relative_humidity='$relative_humidity',
    relative_humidity_unit='$relative_humidity_unit',
    temperature='$temperature',
    temperature_unit='$temperature_unit' where id='$order_child_no'";
    $res=mysqli_query($conn,$sql_1);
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
