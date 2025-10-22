<?php include('config/db.php') ?>
<?php
//$q = "SELECT * FROM work_order_chd where id ='".$_GET['id']."'"; echo $q;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM work_order_chd where id =".$_GET['id']);
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
//$u="SELECT * FROM equipment where id='".$meta['eq_uuc']."'";echo $u;
$uucMachine = $conn->query("SELECT * FROM equipment where id='".$meta['eq_uuc']."'");
        foreach($uucMachine->fetch_array() as $l =>$m){
    	$leta[$l] = $m;
        }
$ltype=$_SESSION['role_id']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
?>
<!--			
<div class="col-12">
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-2 text-center" style="border-right:1px solid #ccc;padding: 10px 0;"><img src="uploads/iso.gif" height="100px"></div>
        <div class="col-md-4 border-end text-center" style="border-right:1px solid #ccc;padding: 30px 0;"><h4>Calibration Certificate</h4></div>
        <div class="col-md-2 text-center" style="border-right:1px solid #ccc;padding: 10px 0;"><img src="uploads/dysin_logo.gif" height="100px"></div>
        <div class="col-md-4 border-end" ><h3>DYSIN Internation Ltd</h3>Calibration Laboratory<br>2/K, Road-04,Plot-19, Rupnagar I/A<br>Mirpur, Dhaka-1216</div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-9" style="border-right:1px solid #ccc;">Form </div>
        <div class="col-md-3"></div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3">Certificate No: </div><div class="col-md-3"></div>
        <div class="col-md-3">Date of Issue:</div><div class="col-md-3">
            <?php
                $orgDate = $meta['issue_date'];  
                $newDate = date("d-m-Y", strtotime($orgDate));  
                echo $newDate;
            ?>
        </div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-3">Date of Calibration: </div>
        <div class="col-md-3">
            <?php
                $orgDate1 = $meta['due_date'];  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
            ?>
        </div>
        <div class="col-md-3">Reco Due Date:</div>
        <div class="col-md-3">
            <?php
                $orgDate1 = $meta['due_date'];  
                $newDate1 = date("d-m-Y", strtotime($orgDate1));  
                echo $newDate1;
            ?>
        </div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-6" style="border-right:1px solid #ccc;">CustomerName and  Address </div>
        <div class="col-md-3" style="border-right:1px solid #ccc">Receipt No.:</div>
        <div class="col-md-3"></div>
    </div>
    <div class="row" style="border:1px solid #ccc">
        <div class="col-md-6" style="border-right:1px solid #ccc;">
            <?php
            $add="SELECT address from customer where cus_company_code='".$meta['customer_id']."'";
            $resa=mysqli_query($conn,$add);
            while($a_r=mysqli_fetch_array($resa)){
                echo $a_r['address']; 
            }
            ?>
            </div>
        <div class="col-md-3" style="border-right:1px solid #ccc">
            Date of Receipt :<br>
            Condition of Receipt :<br>
            Location :
        </div>
        <div class="col-md-3">
            <?php 
                echo $newDate1;echo'<br>';
                echo 'Saisfactory';echo'<br>';
                echo 'Calibration Lab';
            ?>
        </div>
    </div>
</div>
-->
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <div class="row">
                <H4><?php echo $_GET['cname']?> : </h4> &nbsp;&nbsp; 
                <?php
                    $sn="select service_name from service where id='".$_GET['service_id']."'";
                    $sn_res=mysqli_query($conn,$sn);
                    while($sn_row=mysqli_fetch_array($sn_res)){
                        $service_name=$sn_row['service_name'];
                    }
                    echo' <h5>'; echo $service_name;echo'</h5>,&nbsp;&nbsp; ';
                ?>
                <h5> <?php echo $_GET['uuc']?>, <?php echo $_GET['std']?></h5>
                
            </div>
        </div>
    </div
</div>

<!-- End Head -->

<div style="height:15px"></div>
<?php
    if($_GET['r']=='c'){
?>
<?php include ('new_data_entry_auto_jscript.php');?>
<div style="height:0px"></div>
<?php //include ('new_order_master_details.php');?>
<?php } ?>
<div style="height:15px"></div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<?php if($_GET['r']=='create_table'){?>
		<form id="manage-raw-data"> 
		<?php } ?>
		
		
		<div class="row">
			
		<script type="text/javascript">
		
        function addRows(){
            for (let b = 0; b < 5; b++) {
        	var table = document.getElementById('emptbl');
        	var rowCount = table.rows.length;
        	var cellCount = table.rows[0].cells.length; 
        	var row = table.insertRow(rowCount);
        	for(var i =0; i <= cellCount; i++){
        		var cell = 'cell'+i;
        		cell = row.insertCell(i);
        		var copycel = document.getElementById('col'+i).innerHTML;
        		cell.innerHTML=copycel;
        		if(i == 10){ 
        			var radioinput = document.getElementById('col6').getElementsByTagName('input'); 
        			for(var j = 0; j <= radioinput.length; j++) { 
        				if(radioinput[j].type == 'radio') { 
        					var rownum = rowCount;
        					radioinput[j].name = 'gender['+rownum+']';
        				
        			}
        		}
        	}
        }
        
         }
        }


        function deleteRows(){
        	var table = document.getElementById('emptbl');
        	var rowCount = table.rows.length;
        	if(rowCount > '2'){
        		var row = table.deleteRow(rowCount-1);
        		rowCount--;
        	}
        	else{
        		alert('There should be atleast one row');
        	}
        }
    </script>
    <div class="col-md-12"> 
    <?php
	    if($_GET['r']=='c'){
	?>
	<form action="welcome.php?page=calibration_reading&id=<?php echo $_GET['id']?>&cusID=<?php echo $_GET['cusID']?>&service_id=<?php echo $_GET['service_id']?>&work_order_id=<?php echo $_GET['work_order_id']?>&cname=<?php echo $_GET['cname'] ?>&uuc=<?php echo $_GET['uuc'] ?>&std=<?php echo $_GET['std'] ?>&r=create_table" method="post">
    <input type="hidden" name="r" value="create_table">
    <table class="table" style="width:100%">
        <tr>
            <td>
                <label for="" class="control-label">Rows</label>
                <input type="number" class="form-control" name="rows" id="rows" required></td>
            <td>
                <label for="" class="control-label">Trials</label>
                <input type="number" class="form-control" name="trials" id="trials" required>
            </td>
            <td>
                <label for="" class="control-label">Action</label>
                <input type="submit" class="form-control btn btn-flat  bg-gradient-primary mx-2 " value="Create Table">
            </td>
        </tr>   
    </table>
    
    <?php }else if($_GET['r']=='create_table'){ ?>
		<div class="row">
		    <style>
            /* CSS for responsive table */
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            /* CSS for responsive form */
            input[type=text] {
                width: 100%;
                padding: 8px;
                box-sizing: border-box;
            }
            input[type=submit] {
                width: 100%;
                padding: 10px;
                margin-top: 10px;
                box-sizing: border-box;
                background-color: #4CAF50;
                color: white;
                border: none;
                cursor: pointer;
            }
            input[type=submit]:hover {
                background-color: #45a049;
            }
        </style>
        </head>
        <body>
        
            
            
            
            
       <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        ?>
        <div class="col-lg-12">
            <div class="row" style="text-align:center;"><h3 style="text-align:center;">Environmental Details</h3></div><hr>
        </div>
        <div class="col-lg-12">
        <div class="row">
            <!--
            <div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Relative Humidity</label>
					<input type="text" name="relative_humidity" value="<?php echo isset($meta['relative_humidity']) ? $meta['relative_humidity']: '' ?>" class='form-control form-control-sm'>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Environmental Details</label>
					<input type="text" name="environmental_details" value="<?php echo isset($meta['environmental_details']) ? $meta['environmental_details']: '' ?>" class='form-control form-control-sm'>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Location</label>
					<input type="text" name="location" value="<?php echo isset($meta['location']) ? $meta['location']: '' ?>" class='form-control form-control-sm'>
				</div>
			</div>
			-->
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Rel. Humidity</label>
					<input type="text" name="relative_humidity" value="<?php echo isset($meta['relative_humidity']) ? $meta['relative_humidity']: '' ?>" class='form-control form-control-sm' required>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Unit</label>
					<SELECT name="relative_humidity_unit" class='form-control form-control-sm' required>
					    <option >Select Unit</option>
					    <?php
					        $sql_r="SELECT eq_unit_name from eq_unit where service_id='13'";
					        $res_r=mysqli_query($conn,$sql_r);
					        while($row_r=mysqli_fetch_array($res_r)){
					    ?>
					    <option value="<?php echo $row_r['eq_unit_name']?>"><?php echo $row_r['eq_unit_name']?></option>
					    <?php
					        }
					    ?>
					 </SELECT>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Temparature</label>
					<input type="text" name="temperature" value="<?php echo isset($meta['temperature']) ? $meta['temperature']: '' ?>" class='form-control form-control-sm' required>
				</div>
			</div>
			<div class="col-md-2">
				<div class="form-group">
					<label for="" class="control-label">Unit</label>
					<SELECT name="temperature_unit" class='form-control form-control-sm' required>
					    <option >Select Unit</option>
					    <?php
					        $sql_t="SELECT eq_unit_name from eq_unit where service_id='".$_GET['service_id']."'";
					        $res_t=mysqli_query($conn,$sql_t);
					        while($row_t=mysqli_fetch_array($res_t)){
					    ?>
					    <option value="<?php echo $row_t['eq_unit_name']?>"><?php echo $row_t['eq_unit_name']?></option>
					    <?php
					        }
					    ?>
					</SELECT>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					<label for="" class="control-label">Location</label>
					<input type="text" name="location" value="<?php echo isset($meta['location']) ? $meta['location']: '' ?>" class='form-control form-control-sm'>
				</div>
			</div>
		</div>
		</div>
        <?php
            $rows = $_POST['rows'];
            $trials = $_POST['trials'];
        
            // Create dynamic table header
            $tableHeader = "<tr><th>ID</th><th>Specific Value</th>";
            for ($i = 1; $i <= $trials; $i++) {
                $tableHeader .= "<th style='background-color:#ffefc2'>STD $i</th>";
            }
                for ($i = $trials+1; $i <= 2*$trials; $i++) {
                    $j=$i-$trials;
                $tableHeader .= "<th style='background-color:#daeff5'>UUC $j</th>";
            }
            $tableHeader .= "</tr>";
        
            // Display form with dynamic rows and input fields
            echo "<table>";
            echo $tableHeader;
        
            for ($rowNum = 1; $rowNum <= $rows; $rowNum++) {
                echo "<tr>";
                echo "<td>$rowNum</td>";
                echo "<td><input type='text' name='parameter_name[]' class='form-control form-control-sm' required></td>"; // Name field
        
                for ($trialNum = 1; $trialNum <= 2*$trials; $trialNum++) {
                    echo "<td><input type='text' name='t{$rowNum}[]' class='form-control form-control-sm' required></td>"; // Trial fields 
                }
                echo "</tr>";
            }
        
            echo "</table>";
        }
        ?>
		<?php } ?>
		
	<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
	<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
	<input type="hidden" name="entry_by" id="user" class="form-control" value="<?php echo $lid ?>" >
	<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
	<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
	<input type="hidden" name="service_id" id="service_id" class="form-control" value="<?php echo $_GET['service_id']?>" >

	<?php if(isset($meta['id'])!= ''){ ?>
	<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	<?php } ?>
    
    <input type="hidden" class="form-control" name="work_instruction_no" value="<?php echo isset($meta['work_instruction_no']) ? $meta['work_instruction_no'] : '' ?>">
	<input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($meta['customer_id']) ? $meta['customer_id'] : '' ?>">
	<input type="hidden" class="form-control" name="checked_by" value="<?php echo isset($meta['checked_by']) ? $meta['checked_by'] : '' ?>">
	<input type="hidden" class="form-control" name="reading_frequence_no" value="<?php echo isset($meta['reading_frequence_no']) ? $meta['reading_frequence_no'] : '' ?>">
	<input type="hidden" class="form-control" name="value" value="0.00">
	<input type="hidden" class="form-control" name="uuc_e_id" value="<?php echo isset($meta['eq_uuc']) ? $meta['eq_uuc'] : '' ?>">
	<input type="hidden" class="form-control" name="std_e_id" value="<?php echo isset($meta['eq_standard']) ? $meta['eq_standard'] : '' ?>">
	<input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($meta['id']) ? $meta['id'] : '' ?>">
	<input type="hidden" class="form-control" name="order_no" value="<?php echo isset($meta['order_mst_id']) ? $meta['order_mst_id'] : '' ?>">
	<input type="hidden" class="form-control" name="resolution" value="<?php echo isset($leta['eq_resolution']) ? $leta['eq_resolution'] : '' ?>">
	
	
	<?php
	    if($_GET['r']=='c'){}else{
	?>
	<div style="height:10px">&nbsp;</div>
	<button class="form-control btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data">Submit</button>
	<?php } ?>
	</div>
	</div>
    </form>
    </div>
	</div>
</div>

		        <table class="table table-success table-striped" style="border-radius:6px;">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Specific Value</th>
                      <?php
                      //$q="SELECT trials from raw_data where order_child_no='".$_GET['id']."' order by id ASC";echo $q;//exit;
                      $qryT = $conn->query("SELECT trials from raw_data_t where order_child_no='".$_GET['id']."' order by id ASC"); 
                        //$qryT = $conn->query("SELECT trials from raw_data_t where order_no='".$meta['order_mst_id']."' order by id ASC"); 
					    while($rowT= $qryT->fetch_assoc()){
					     $trial=$rowT['trials'];   
					    }
                      ?>
                      <?php if ($trial== 2){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 3) { ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 4){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 5){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">Std5</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">UUC5</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 6){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">Std5</th>
                      <th scope="col">Std6</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">UUC5</th>
                      <th scope="col">UUC6</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 7){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">Std5</th>
                      <th scope="col">Std6</th>
                      <th scope="col">Std7</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">UUC5</th>
                      <th scope="col">UUC6</th>
                      <th scope="col">UUC7</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 8){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">Std5</th>
                      <th scope="col">Std6</th>
                      <th scope="col">Std7</th>
                      <th scope="col">Std8</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">UUC5</th>
                      <th scope="col">UUC6</th>
                      <th scope="col">UUC7</th>
                      <th scope="col">UUC8</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 9){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">Std5</th>
                      <th scope="col">Std6</th>
                      <th scope="col">Std7</th>
                      <th scope="col">Std8</th>
                      <th scope="col">Std9</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">UUC5</th>
                      <th scope="col">UUC6</th>
                      <th scope="col">UUC7</th>
                      <th scope="col">UUC8</th>
                      <th scope="col">UUC9</th>
                      <th scope="col">Action</th>
                      <?php }else if ($trial== 10){ ?>
                      <th scope="col">Std1</th>
                      <th scope="col">Std2</th>
                      <th scope="col">Std3</th>
                      <th scope="col">Std4</th>
                      <th scope="col">Std5</th>
                      <th scope="col">Std6</th>
                      <th scope="col">Std7</th>
                      <th scope="col">Std8</th>
                      <th scope="col">Std9</th>
                      <th scope="col">Std10</th>
                      <th scope="col">UUC1</th>
                      <th scope="col">UUC2</th>
                      <th scope="col">UUC3</th>
                      <th scope="col">UUC4</th>
                      <th scope="col">UUC5</th>
                      <th scope="col">UUC6</th>
                      <th scope="col">UUC7</th>
                      <th scope="col">UUC8</th>
                      <th scope="col">UUC9</th>
                      <th scope="col">UUC10</th>
                      <th scope="col">Action</th>

                      <?php } ?>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php
					$i = 1;
					$level=$_SESSION['role_id'];
					//$q="SELECT * from raw_data_t where order_no='".$meta['order_mst_id']."' order by id ASC";echo $q;
					$qry = $conn->query("SELECT * from raw_data_t where order_child_no='".$_GET['id']."' order by id ASC"); 
					//$qry = $conn->query("SELECT * from raw_data_t where order_no='".$meta['order_mst_id']."' order by id ASC"); 
					while($row= $qry->fetch_assoc()):
					?>
					<tr>
					  <?php if ($trial== 2) { ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <?php }else if ($trial== 3) { ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <?php }else if ($trial== 4){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <?php }else if ($trial== 5){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['t5']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <td><?php echo $row['u5']; ?></td>
                      <?php }else if ($trial== 6){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['t5']; ?></td>
                      <td><?php echo $row['t6']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <td><?php echo $row['u5']; ?></td>
                      <td><?php echo $row['u6']; ?></td>
                      <?php }else if ($trial== 7){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['t5']; ?></td>
                      <td><?php echo $row['t6']; ?></td>
                      <td><?php echo $row['t7']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <td><?php echo $row['u5']; ?></td>
                      <td><?php echo $row['u6']; ?></td>
                      <td><?php echo $row['u7']; ?></td>
                      <?php }else if ($trial== 8){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['t5']; ?></td>
                      <td><?php echo $row['t6']; ?></td>
                      <td><?php echo $row['t7']; ?></td>
                      <td><?php echo $row['t8']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <td><?php echo $row['u5']; ?></td>
                      <td><?php echo $row['u6']; ?></td>
                      <td><?php echo $row['u7']; ?></td>
                      <td><?php echo $row['u8']; ?></td>
                      <?php }else if ($trial== 9){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['t5']; ?></td>
                      <td><?php echo $row['t6']; ?></td>
                      <td><?php echo $row['t7']; ?></td>
                      <td><?php echo $row['t8']; ?></td>
                      <td><?php echo $row['t9']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <td><?php echo $row['u5']; ?></td>
                      <td><?php echo $row['u6']; ?></td>
                      <td><?php echo $row['u7']; ?></td>
                      <td><?php echo $row['u8']; ?></td>
                      <td><?php echo $row['u9']; ?></td>
                      <?php }else if ($trial== 10){ ?>
                      <th scope="row"><?php echo $i++ ?></th>
                      <td><?php echo $row['specified_value']; ?></td>
                      <td><?php echo $row['t1']; ?></td>
                      <td><?php echo $row['t2']; ?></td>
                      <td><?php echo $row['t3']; ?></td>
                      <td><?php echo $row['t4']; ?></td>
                      <td><?php echo $row['t5']; ?></td>
                      <td><?php echo $row['t6']; ?></td>
                      <td><?php echo $row['t7']; ?></td>
                      <td><?php echo $row['t8']; ?></td>
                      <td><?php echo $row['t9']; ?></td>
                      <td><?php echo $row['t10']; ?></td>
                      <td><?php echo $row['u1']; ?></td>
                      <td><?php echo $row['u2']; ?></td>
                      <td><?php echo $row['u3']; ?></td>
                      <td><?php echo $row['u4']; ?></td>
                      <td><?php echo $row['u5']; ?></td>
                      <td><?php echo $row['u6']; ?></td>
                      <td><?php echo $row['u7']; ?></td>
                      <td><?php echo $row['u8']; ?></td>
                      <td><?php echo $row['u9']; ?></td>
                      <td><?php echo $row['u10']; ?></td>
                      <?php } ?>
                      <td class="text-center">
						<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
	                      Action
	                    </button>
	                    <div class="dropdown-menu" style="">
	                      <a class="dropdown-item delete_raw_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
	                    </div>
					</td>
                    </tr>
					<?php endwhile ?>
                   </tbody>
                </table>
<script>
    $(document).ready(function(){
		$('#list').dataTable()
	$('.view_equipment').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> equipment Details","view_equipment.php?id="+$(this).attr('data-id'))
	})
	$('.delete_raw_data').click(function(){
	_conf("Are you sure to delete this Reading?","delete_raw_data",[$(this).attr('data-id')])
	})
	})
	function delete_raw_data($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_raw_data',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					})

				}
			}
		})
	}
	
	
	
    $(document).ready(function() {
    $('#cc').on('change', function() {
    var cc = this.value;
    $.ajax({
    url: "fetch_subcat_by_cat.php",
    type: "POST",
    data: {
    cc: cc
    },
    cache: false,
    success: function(result){
    $("#branch").html(result);
    }
    });
    });
    });
    </script>

<script>
	$('#manage-raw-data').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'cal_save_test.php',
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
						//location.reload()
						history.back()
						location.href = 'welcome.php?page=calibration_reading_after_save&id=<?php echo $_GET['id']?>&cusID=<?php echo $_GET['cusID']?>&service_id=<?php echo $_GET['service_id']?>&cname=<?php echo $_GET['cname']?>'
					})
				}
			}
		})
	})
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // JavaScript to dynamically enable/disable buttons based on PHP state
        function enableButton(buttonId) {
            var button = document.getElementById(buttonId);
            button.disabled = false;
            button.classList.remove('disabled');
            button.classList.add('enabled');
        }

        function disableButton(buttonId) {
            var button = document.getElementById(buttonId);
            button.disabled = true;
            button.classList.remove('enabled');
            button.classList.add('disabled');
        }

        // Checking the state of each button to maintain consistency
        <?php if ($isForm1Submitted): ?>
            disableButton('submit1');
        <?php endif; ?>

        <?php if ($isForm1Submitted && !$isForm2Submitted): ?>
            enableButton('submit2');
        <?php endif; ?>

        <?php if ($isForm2Submitted && !$isForm3Submitted): ?>
            enableButton('submit3');
        <?php endif; ?>
    });
</script>
