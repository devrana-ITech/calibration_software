<div style="height:15px"></div>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
		<?php if($_GET['r']=='create_table'){?>
		<form autocomplete="off" autocomplete="off" id="manage-raw-data"> 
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
	
	<form action="welcome.php?page=calibration_reading_child_new_working&woc_id=<?php echo $_GET['woc_id']?>&element_id=<?php echo $_GET['element_id']?>&content_type=<?php echo $_GET['content_type']?>&order_id=<?php echo $_GET['order_id']?>&cid=<?php echo $_GET['cid']?>&cname=<?php echo $_GET['cname'] ?>&uuc=<?php echo $_GET['uuc'] ?>&action=rc&r=create_table" method="post">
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
		  
       <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        ?>
        
    	<input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($child_sql['customer_id']) ? $child_sql['customer_id'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="entry_by" value="<?php echo $lid ? $lid : '' ?>">
    	<input type="hidden" class="form-control" name="user" value="<?php echo $lid ? $lid : '' ?>">
    	
    	<input type="hidden" class="form-control" name="service_id" value="<?php echo isset($child_sql['service_id']) ? $child_sql['service_id'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="value" value="0.00">
    	<input type="hidden" class="form-control" name="uuc_e_id" value="<?php echo isset($child_sql['eq_uuc']) ? $child_sql['eq_uuc'] : '' ?>">
    	<input type="hidden" class="form-control" name="std_e_id" value="<?php echo isset($child_sql['eq_standard']) ? $child_sql['eq_standard'] : '' ?>">
    	<input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($child_sql['id']) ? $child_sql['id'] : '' ?>">
    	<input type="hidden" class="form-control" name="order_no" value="<?php echo isset($child_sql['order_mst_id']) ? $child_sql['order_mst_id'] : '' ?>">
    	<input type="hidden" class="form-control" name="resolution" value="<?php echo isset($child_sql['resolution']) ? $child_sql['resolution'] : '' ?>">
    	<input type="hidden" class="form-control" name="location" value="<?php echo isset($child_sql['location']) ? $child_sql['location']: '' ?>">
    	<input type="hidden" class="form-control" name="relative_humidity" value="<?php echo isset($child_sql['relative_humidity']) ? $child_sql['relative_humidity']: '' ?>">
    	<input type="hidden" class="form-control" name="temperature" value="<?php echo isset($child_sql['temperature']) ? $child_sql['temperature']: '' ?>">
    	<input type="hidden" class="form-control" name="relative_humidity_unit" value="<?php echo isset($child_sql['relative_humidity_unit']) ? $child_sql['relative_humidity_unit']: '' ?>">
    	<input type="hidden" class="form-control" name="temperature_unit" value="<?php echo isset($child_sql['temperature_unit']) ? $child_sql['temperature_unit']: '' ?>">
    	<input type="hidden" class="form-control" name="uuc_unit" value="<?php echo isset($child_sql['uuc_unit']) ? $child_sql['uuc_unit']: '' ?>">
    	<input type="hidden" class="form-control" name="approved_status" value="Open">
    	<input type="hidden" name="order_id" value="<?php echo $_GET['order_id']?>">
        <input type="hidden" name="uuc" value="<?php echo $_GET['uuc']?>">
        <input type="hidden" name="cid" value="<?php echo $_GET['cid']?>">
        <input type="hidden" name="woc_id" value="<?php echo $_GET['woc_id']?>"> 
    	
    	
        <?php
            $rows = $_POST['rows'];
            $trials = $_POST['trials'];
        
            // Create dynamic table header
            $tableHeader = "<tr><th style='background-color:#daeff5'>ID</th><th style='background-color:#dddfff'></th><th style='background-color:#ECF7D5'>Master ID</th><th style='background-color:#ECF7D5'>Ref ID</th><th style='background-color:#ECF7D5'>Marking</th><th style='background-color:#ECF7D5'>Specific Value</th>";
            for ($i = 1; $i <= $trials; $i++) {
                $tableHeader .= "<th style='background-color:#ffefc2'>STD $i</th>";
            }
                for ($i = $trials+1; $i <= 2*$trials; $i++) {
                    $j=$i-$trials;
                $tableHeader .= "<th style='background-color:#daeff5'>UUC $j</th>";
            }
            $tableHeader .= "</tr>";
        
            // Display form with dynamic rows and input fields
            echo "<table style='width:100%; border:1px solid #ddd'>";
            echo $tableHeader;
        
            for ($rowNum = 1; $rowNum <= $rows; $rowNum++) {
                echo "<tr>";
                echo "<td>$rowNum</td>";
                echo "<td><input type='hidden' name='parameter_name[]' class='form-control form-control-sm' required></td>"; // Parameter
                //echo "<td><input type='text' name='position[]' class='form-control form-control-sm' required></td>"; // Name field
                //echo "<td><input type='text' name='range_new[]' class='form-control form-control-sm' required></td>"; // Range
              echo '<td>
                        <select id="" name="std_e_id[]" class="form-control form-control-border select2" required>
                        <option value="" disabled selected></option>';

                        $mas = "SELECT mrd.mr_eq_id AS eq_id1, eq.eq_name AS name1, CONCAT(mrd.mr_eq_id, ':', eq.eq_name) AS text1, 
                            eq_itentification_no as text2
                            FROM master_reference_data AS mrd
                            JOIN equipment AS eq ON mrd.mr_eq_id = eq.id
                            WHERE mrd.eq_type = 'M' and  mrd.order_child_no = {$child_sql['id']}";
                        
                        $mas_res = mysqli_query($conn, $mas);
                        
                        while ($mas_row = mysqli_fetch_assoc($mas_res)) {
                            echo '<option value="' . htmlspecialchars($mas_row["eq_id1"]) . '">'. htmlspecialchars($mas_row["text1"]) .'</option>';
                        }

                        echo '</select>
                        </td>'; // Master Value
                        
                        
                         echo '<td>
                        <select id="" name="ref_e_id[]" class="form-control form-control-border select2" required>
                        <option value="" disabled selected></option>';

                        $mas = "SELECT mrd.mr_eq_id AS eq_id1, eq.eq_name AS name1, CONCAT(mrd.mr_eq_id, ':', eq.eq_name) AS text1, 
                            eq_itentification_no as text2
                            FROM master_reference_data AS mrd
                            JOIN equipment AS eq ON mrd.mr_eq_id = eq.id
                            WHERE mrd.eq_type = 'R' and  mrd.order_child_no = {$child_sql['id']}";
                        
                        $mas_res = mysqli_query($conn, $mas);
                        
                        while ($mas_row = mysqli_fetch_assoc($mas_res)) {
                            echo '<option value="' . htmlspecialchars($mas_row["eq_id1"]) . '">'. htmlspecialchars($mas_row["text1"]) .'</option>';
                        }

                        echo '</select>
                        </td>'; // Master Value

                echo "<td><input type='text' name='position[]' class='form-control form-control-sm' ></td>"; // Specific
                echo "<td><input type='text' name='specified_value[]' class='form-control form-control-sm' required></td>"; // Specific
                
                
            for ($i = 1; $i <= $trials; $i++) {
            $extraClass = $i === 1 ? "std-master" : "";
            echo "<td><input type='text' name='t{$rowNum}[]' class='form-control form-control-sm std-input $extraClass' data-row='{$rowNum}' data-index='{$i}' required></td>";
            }
            
            for ($i = 1; $i <= $trials; $i++) {
                $extraClass = $i === 1 ? "uuc-master" : "";
                echo "<td><input type='text' name='t{$rowNum}[]' class='form-control form-control-sm uuc-input $extraClass' data-row='{$rowNum}' data-index='{$i}' required></td>";
            }
                echo "</tr>";
            }
        
            echo "</table>";
        }
        ?>
		<?php } ?>
		


	<?php if(isset($meta['id'])!= ''){ ?>
	<input type="hidden" name="updated_at" id="updated_at" class="form-control" value="<?php echo $t; ?>" >
	<?php } ?>
	<?php
	    if($_GET['r']=='c'){}else{
	?>
	<div style="height:10px">&nbsp;</div>
	<button class="form-control btn btn-flat  bg-gradient-primary mx-2" form="manage-raw-data" style="border-radius:4px">Submit</button>
	<?php } ?>
	</div>
	</div>
    </form>
    </div>
	</div>
</div>
<script>


	document.addEventListener("DOMContentLoaded", function () {

    // STD group logic
    document.querySelectorAll(".std-master").forEach(masterInput => {
        masterInput.addEventListener("input", function () {
            const row = this.dataset.row;
            const value = this.value;

            const stdInputs = document.querySelectorAll(`.std-input[data-row='${row}']`);
            stdInputs.forEach((input) => {
                input.value = value; 
            });
        });
    });

    // UUC group logic
    document.querySelectorAll(".uuc-master").forEach(masterInput => {
        masterInput.addEventListener("input", function () {
            const row = this.dataset.row;
            const value = this.value;

            const uucInputs = document.querySelectorAll(`.uuc-input[data-row='${row}']`);
            uucInputs.forEach((input) => {
                input.value = value; 
            });
        });
    });
});


	$('#manage-raw-data').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'cal_save_test_rk2.php',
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
						//location.href = 'welcome.php?page=calibration_reading_after_save&id=<?php echo $_GET['id']?>&cusID=<?php echo $_GET['cusID']?>&service_id=<?php echo $_GET['service_id']?>&cname=<?php echo $_GET['cname']?>'
						location.href = 'welcome.php?page=calibration_reading_child_new_working&order_id=<?php echo $_GET['order_id']?>&uuc=<?php echo $_GET['uuc']?>&cid=<?php echo $_GET['cid']?>'
						
					})
				}
			}
		})
	})
	
	

</script>