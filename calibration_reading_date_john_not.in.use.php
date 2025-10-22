<?php include('config/db.php') ?>
<?php
//$q = "SELECT * FROM std_cal_msts where eq_id ='".$_GET['eqid']."'"; echo $q;
if(isset($_GET['id'])){
    $user = $conn->query("SELECT * FROM std_cal_msts where id =".$_GET['id']);
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
$ltype=$_SESSION['role_id']; //echo $ltype; 
$lid=$_SESSION['login_id'];
$ip=$_SERVER['REMOTE_ADDR']; 
$t=date("Y-m-d h:i:s");
$std_id=$_GET['id'];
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
        <div class="col-md-3">Certificate No: </div><div class="col-md-3"><?php $meta['due_date']; ?></div>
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
<!-- End Head -->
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
	<?php
	    $sql="SELECT e.eq_name, c.Company_Name from equipment e, company_msts c
	    WHERE
	    e.customer_id=c.Company_Code AND
	    c.Company_Code='".$_GET['cusID']."' AND
	    e.id='".$_GET['eqid']."'"; //echo $sql;
	    $result=mysqli_query($conn,$sql);
	    while($row=mysqli_fetch_array($result)){
	?>
	<h5>Id : <?php echo $_GET['id']?> | Company :<?= $row['Company_Name'] ?> | Standard : <?= $row['eq_name'] ?></h5>
	<label for="" class="control-label" style="font-weight:normal"><a href="javascript:void(0)" id="edit_cal_master_modal"><i class="fa fa-plus"></i>Edit Calibration Master Data JOHN</a></label>
	<script>
         $('#edit_cal_master_modal').click(function(){
            uni_modal('Calibration Master Data Edit','edit_cal_master_modal_new.php?id=<?php echo $std_id ?>')
          })
    </script>
	<?php } ?>
	<form action="welcome.php?page=calibration_reading_standardCOPY&id=<?php echo $_GET['id']?>&cusID=<?php echo $_GET['cusID']?>&eqid=<?php echo $_GET['eqid']?>&work_order_id=<?php echo $_GET['work_order_id']?>&r=create_table" method="post">
    <input type="hidden" name="r" value="create_table">
    
    <table class="table" style="width:100%">
        <tr>
            <td>
                <label for="" class="control-label">Rows</label>
                <input type="text" class="form-control" name="rows" id="rows"></td>
            <td>
                <label for="" class="control-label">Number of Trials</label>
                <input type="text" class="form-control" name="trials" id="trials" placeholder="STD-2 | Error-3 | UNC%-4 | Unit-5 ">
            </td>
            <td>
                <label for="" class="control-label">Action</label>
                <input type="submit" class="form-control btn btn-flat  bg-gradient-primary mx-2 " >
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
        <input type="text" name="service_id" id="service_id" class="form-control" placeholder="Service ID">
       <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $rows = $_POST['rows'];
            $trials = $_POST['trials'];
        
            // Create dynamic table header
            $tableHeader = "<tr><th>ID</th><th>Parameter Name</th><th>Position</th><th>Specific Value</th><th>Uncertainty</th><th>Resolution</th>";
            for ($i = 1; $i <= $trials; $i++) {
                $tableHeader .= "<th style='background-color:#ffefc2'>STD $i</th>";
            }
                /*for ($i = $trials+1; $i <= 2*$trials; $i++) {
                    $j=$i-$trials;
                
                $tableHeader .= "<th style='background-color:#daeff5'>UUC $j</th>";
                
            }
            */
            $tableHeader .= "</tr>";
        
            // Display form with dynamic rows and input fields
            echo "<table>";
            echo $tableHeader;
        
            for ($rowNum = 1; $rowNum <= $rows; $rowNum++) {
                echo "<tr>";
                echo "<td>$rowNum</td>";
                echo "<td><input type='text' name='parameter_name[]' class='form-control form-control-sm'></td>"; // Name field
                echo "<td><input type='text' name='position[]' class='form-control form-control-sm'></td>"; // Name field
                echo "<td><input type='text' name='specified_value[]' class='form-control form-control-sm'></td>"; // Name field
                echo "<td><input type='text' name='uncertainty[]' class='form-control form-control-sm' required></td>"; // Uncertainty
                echo "<td><input type='text' name='resolution[]' class='form-control form-control-sm' required></td>"; // Resolution
        
                for ($trialNum = 1; $trialNum <= 1*$trials; $trialNum++) {
                    echo "<td><input type='text' name='t{$rowNum}[]' class='form-control form-control-sm'></td>"; // Trial fields 
                }
                echo "</tr>";
            }
        
            echo "</table>";
        }
        ?>
		<?php } ?>
    	<input type="hidden" name="eq_id" value="<?php echo $_GET['eqid'] ?>">
    	<input type="hidden" name="year" value="<?php echo $meta['year'] ?>">
    	<input type="hidden" name="standard_used_details" value="<?php echo $meta['standard_used_details'] ?>">
    	<input type="hidden" name="standard_traceability" value="<?php echo $meta['standard_traceability'] ?>">
    	<input type="hidden" name="order_no" value="<?php echo $_GET['id'] ?>">
    	<input type="hidden" name="uuc_e_id" value="<?php echo $_GET['eqid'] ?>">
    	<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
    	<input type="hidden" name="user" id="user" class="form-control" value="<?php echo $lid ?>" >
    	<input type="hidden" name="entry_by" id="user" class="form-control" value="<?php echo $lid ?>" >
    	<input type="hidden" name="ip" id="ip" class="form-control" value="<?php echo $ip; ?>" >
    	<input type="hidden" name="created_at" id="created_at" class="form-control" value="<?php echo $t; ?>" >
    	
    	<input type="hidden" name="Company_Code" id="Company_Code" class="form-control" value="<?php echo $_SESSION['company_session']?>" >
    	<?php if(isset($meta['id'])!= ''){ ?>
    	<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
    	<?php } ?>
        
        <input type="hidden" class="form-control" name="work_instruction_no" value="<?php echo isset($meta['work_instruction_no']) ? $meta['work_instruction_no'] : '' ?>">
    	<input type="hidden" class="form-control" name="checked_by" value="<?php echo isset($meta['checked_by']) ? $meta['checked_by'] : '' ?>">
    	<input type="hidden" class="form-control" name="reading_frequence_no" value="<?php echo isset($meta['reading_frequence_no']) ? $meta['reading_frequence_no'] : '' ?>">
    	<input type="hidden" class="form-control" name="value" value="0.00">
    	<!--<input type="hidden" class="form-control" name="uuc_e_id" value="<?php echo isset($meta['eq_uuc']) ? $meta['eq_uuc'] : '' ?>">-->
    	<input type="hidden" class="form-control" name="std_e_id" value="<?php echo isset($meta['eq_standard']) ? $meta['eq_standard'] : '' ?>">
    	<!--<input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($meta['id']) ? $meta['id'] : '' ?>">
    	<input type="hidden" class="form-control" name="order_no" value="<?php echo isset($meta['order_mst_id']) ? $meta['order_mst_id'] : '' ?>">-->
    	<?php
    	    if($_GET['r']=='c'){}else{
    	?>
	
	<div style="height:10px">&nbsp;</div>
	<button class="form-control btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data">Add Standard Value</button>
	<?php } ?>
	</div>
	</div>
    </form>
    </div>
	</div>
</div>

<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
	        <table class="table table-success table-striped" style="border-radius:6px;overflow:auto;">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Parameter Name</th>
                  <th scope="col">Position</th>
                  <th scope="col">Specific Value</th>
                  <th scope="col">Uncertainty</th>
                  <th scope="col">Resolution</th>
                  <?php
                    //$q="SELECT trials from std_cal_chds_new where eq_id='".$_GET['eqid']."' AND order_no='".$_GET['id']."' order by id ASC";echo $q;exit;
                    $qryT = $conn->query("SELECT trials from std_cal_chds_new where eq_id='".$_GET['eqid']."' AND order_no='".$_GET['id']."' order by id ASC"); 
				    while($rowT= $qryT->fetch_assoc()){
				     $trial=$rowT['trials'];   
				    }
                  ?>
                  <?php if ($trial== 2){ ?>
                  <th scope="col">Std1</th>
                  <th scope="col">Std2</th>
                  <th scope="col">Std3(Max ERROR)</th>
                  <th scope="col">Uncertainty %</th>
                  <th scope="col" colspan="2" style="text-align:center">Action</th>
                  <?php }else if ($trial== 3) { ?>
                  <th scope="col">Std1</th>
                  <th scope="col">Std2</th>
                  <<th scope="col">Std3(Max ERROR)</th>
                  <th scope="col">Uncertainty %</th>
                  <th scope="col">Unit</th>
                  <th scope="col" colspan="2" style="text-align:center">Action</th>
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

                  <?php } ?>
                </tr>
              </thead>
              <tbody>
                
                <?php
				$i = 1;
				$level=$_SESSION['role_id'];
				//$q="SELECT * from std_cal_chds_new where id='".$_GET['id']."' order by id ASC";echo $q;
				$qry = $conn->query("SELECT * from std_cal_chds_new where order_no='".$_GET['id']."' order by id ASC"); 
				while($row= $qry->fetch_assoc()):
				?>
				<tr>
				  <?php if ($trial== 2) { ?>
                  <th scope="row"><?php echo $i++ ?></th>
                  <form action="save_cal_mst_data.php" method="POST">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="order_no" value="<?= $_GET['id'] ?>">
                  <input type="hidden" name="uuc_e_id" value="<?= $_GET['eqid'] ?>">
                  <td><input type="text" name="parameter_name" class="form-control" value="<?php echo $row['parameter_name']; ?>"></td>
                  <td><input type="text" name="position" class="form-control" value="<?php echo $row['position']; ?>"></td>
                  <td><input type="text" name="specified_value" class="form-control" value="<?php echo $row['specified_value']; ?>"></td>
                  <td><input type="text" name="uncertainty" class="form-control" value="<?php echo $row['uncertainty']; ?>"></td>
                  <td><input type="text" name="resolution" class="form-control" value="<?php echo $row['resolution']; ?>"></td>
                  <td><input type="text" name="t1" class="form-control" value="<?php echo $row['t1']; ?>"></td>
                  <td><input type="text" name="t2" class="form-control" value="<?php echo $row['t2']; ?>"></td>
                  <td><input type="text" name="t3" class="form-control" value="<?php echo $row['t3']; ?>"></td>
                  <td><input type="text" name="t4" class="form-control" value="<?php echo $row['t4']; ?>"></td>
                  <td style="width:30px">
                      <button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit" style="height:30px"></i></button>
                  </td>
                  </form>
			      <td style="width:30px;height:50px;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:0px solid white">
			          <table style="width:40px;height:20px; border-radius:4px">
			              <tr><td align="center" valign="middle">
			                <a href="delete_cal_mst_data.php?id=<?= $row['id'] ?>&eqid=<?= $_GET['eqid'] ?>&order_no=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a>
			            </td></tr>
			           </table>
			      </td>
                  <?php }else if ($trial== 3) { ?>
                  <th scope="row"><?php echo $i++ ?></th>
                  <form action="save_cal_mst_data.php" method="POST">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="order_no" value="<?= $_GET['id'] ?>">
                  <input type="hidden" name="uuc_e_id" value="<?= $_GET['eqid'] ?>">
                  <td><input type="text" name="parameter_name" class="form-control" value="<?php echo $row['parameter_name']; ?>"></td>
                  <td><input type="text" name="position" class="form-control" value="<?php echo $row['position']; ?>"></td>
                  <td><input type="text" name="specified_value" class="form-control" value="<?php echo $row['specified_value']; ?>"></td>
                  <td><input type="text" name="uncertainty" class="form-control" value="<?php echo $row['uncertainty']; ?>"></td>
                  <td><input type="text" name="resolution" class="form-control" value="<?php echo $row['resolution']; ?>"></td>
                  <td><input type="text" name="t1" class="form-control" value="<?php echo $row['t1']; ?>"></td>
                  <td><input type="text" name="t2" class="form-control" value="<?php echo $row['t2']; ?>"></td>
                  <td><input type="text" name="t3" class="form-control" value="<?php echo $row['t3']; ?>"></td>
                  <td><input type="text" name="t4" class="form-control" value="<?php echo $row['t4']; ?>"></td>
                  <td><input type="text" name="t5" class="form-control" value="<?php echo $row['t5']; ?>"></td>
                  <td style="width:30px">
                      <button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit" style="height:30px"></i></button>
                  </td>
                  </form>
			      <td style="width:30px;height:50px;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:0px solid white">
			          <table style="width:40px;height:20px; border-radius:4px">
			              <tr><td align="center" valign="middle">
			                <a href="delete_cal_mst_data.php?id=<?= $row['id'] ?>&eqid=<?= $_GET['eqid'] ?>&order_no=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a>
			            </td></tr>
			           </table>
			      </td>
                  <?php }else if ($trial== 4){ ?>
                  <th scope="row"><?php echo $i++ ?></th>
                  <td><?php echo $row['specified_value']; ?></td>
                  <td><?php echo $row['uncertainty']; ?></td>
                  <td><?php echo $row['resolution']; ?></td>
                  <td><?php echo $row['t1']; ?></td>
                  <td><?php echo $row['t2']; ?></td>
                  <td><?php echo $row['t3']; ?></td>
                  <td><?php echo $row['t4']; ?></td>
                  <td><?php echo $row['t5']; ?></td>
                  <td><?php echo $row['t6']; ?></td>
                  <td><?php echo $row['t7']; ?></td>
                  <td><?php echo $row['t8']; ?></td>
                  <?php }else if ($trial== 5){ ?>
                  <th scope="row"><?php echo $i++ ?></th>
                  <td><?php echo $row['specified_value']; ?></td>
                  <td><?php echo $row['uncertainty']; ?></td>
                  <td><?php echo $row['resolution']; ?></td>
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
                  <?php } ?>
                  <!--
                  <td class="text-center">
					<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                      Action
                    </button>
                    <div class="dropdown-menu" style="">
                      <a class="dropdown-item delete_raw_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
                    </div>
				</td>
				-->
                </tr>
				<?php endwhile ?>
               </tbody>
            </table>
        </div>
    </div>
</div>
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
					},500)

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
			url:'cal_std_save.php',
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
						//location.href = 'welcome.php?page=list_of_account_head'
					})
				}
			}
		})
	})
</script>
