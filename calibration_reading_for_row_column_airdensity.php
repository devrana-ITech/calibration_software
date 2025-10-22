<?php
session_start();
include('config/db.php');

$lid=$_SESSION['login_id']; 

$id = $_GET['id'] ?? 0;

$woc_sql = $conn->query("SELECT * FROM work_order_chd WHERE id = '$id'");
if ($woc_sql) {
    foreach ($woc_sql->fetch_array() as $p => $q) {
        $child_sql[$p] = $q;
    }
} else {
    die("Error fetching data: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    
    $order_child_no = $child_sql['id'] ?? 0;
    $customer_id = $child_sql['customer_id'] ?? 0;
    $service_id = $child_sql['service_id'] ?? 0;
    $eq_uuc = $child_sql['eq_uuc'] ?? 0;
    $eq_standard = $child_sql['eq_standard'] ?? 0;
    $order_mst_id = $child_sql['order_mst_id'] ?? 0;
    $worksheet_ref = $child_sql['worksheet_ref'] ?? 0;
    $resolution = $child_sql['resolution'] ?? 0;
    $location = $child_sql['location'] ?? 0;
    $relative_humidity = $child_sql['relative_humidity'] ?? 0;
    $temperature = $child_sql['temperature'] ?? 0;
    $relative_humidity_unit = $child_sql['relative_humidity_unit'] ?? 0;
    $temperature_unit = $child_sql['temperature_unit'] ?? 0;
    $uuc_unit = $child_sql['uuc_unit'] ?? 0;
    $user = $_SESSION['login_id'] ?? '';
    $entry = $_SESSION['login_id'] ?? '';

    $d1 = $_POST['d1'] ?? '';
    $d2 = $_POST['d2'] ?? '';
    $d3 = $_POST['d3'] ?? '';
    $d4 = $_POST['d4'] ?? '';
    $d5 = $_POST['d5'] ?? '';
    $d6 = $_POST['d6'] ?? '';
    $d7 = $_POST['d7'] ?? '';
    $d_res1 = $_POST['d_res1'] ?? '';
    $d8 = $_POST['d8'] ?? '';
    $d9 = $_POST['d9'] ?? '';
    $d10 = $_POST['d10'] ?? '';
    $d11 = $_POST['d11'] ?? '';
    $d12 = $_POST['d12'] ?? '';
    $d13 = $_POST['d13'] ?? '';
    $d14 = $_POST['d14'] ?? '';
    $d_res2 = $_POST['d_res2'] ?? '';
    $d15 = $_POST['d15'] ?? '';
    $d16 = $_POST['d16'] ?? '';
    $d17 = $_POST['d17'] ?? '';
    $d18 = $_POST['d18'] ?? '';
    $d19 = $_POST['d19'] ?? '';
    $d20 = $_POST['d20'] ?? '';
    $d21 = $_POST['d21'] ?? '';
    $d_res3 = $_POST['d_res3'] ?? '';

    $sql = "INSERT INTO raw_data_add (
               order_no,order_child_no,service_id,std_e_id,uuc_e_id,worksheet_no,title_of_reading, d1, d2, d3, d4, d5, d6, d7, d8, d9, d10, d11, d12, d13, d14,d15,d16,d17,d18,d19,d20,d21,d22,d23,d24,user,entry_by,resolution
            ) VALUES (
                '$order_mst_id','$order_child_no','$service_id','$eq_standard','$eq_uuc','$worksheet_ref', 'Air Density', '$d1', '$d2', '$d3', '$d4', '$d5', '$d6', '$d7', '$d_res1', '$d8', '$d9', '$d10', '$d11', '$d12','$d13','$d14','$d_res2','$d15','$d16','$d17','$d18','$d19','$d20','$d21','$d_res3','$user','$entry','$resolution'
            )";

    $conn->query($sql);

    $conn->query("update work_order_chd set approved_status='Open' WHERE id='$order_child_no'");

    echo "<script>alert('Data saved successfully!');</script>";
    $conn->close();
}
?>

  <div class="container">
    <form autocomplete="off" method="POST" action="">
        
        
        
        <input type="hidden" class="form-control" name="order_child_no" value="<?php echo isset($child_sql['id']) ? $child_sql['id'] : '' ?>">
       
       <input type="hidden" class="form-control" name="Company_Code" value="<?php echo isset($child_sql['customer_id']) ? $child_sql['customer_id'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="entry_by" value="<?php echo htmlspecialchars($_SESSION['login_id'] ?? '') ?>">
    	<input type="hidden" class="form-control" name="user" value="<?php echo htmlspecialchars($_SESSION['login_id'] ?? '') ?>">
    	
    	<input type="hidden" class="form-control" name="service_id" value="<?php echo isset($child_sql['service_id']) ? $child_sql['service_id'] : '' ?>">
    	<input type="hidden" class="form-control" name="worksheet_ref" value="<?php echo isset($child_sql['worksheet_ref']) ? $child_sql['worksheet_ref'] : '' ?>">
    	
    	<input type="hidden" class="form-control" name="value" value="0.00">
    	<input type="hidden" class="form-control" name="uuc_e_id" value="<?php echo isset($child_sql['eq_uuc']) ? $child_sql['eq_uuc'] : '' ?>">
    	<input type="hidden" class="form-control" name="std_e_id" value="<?php echo isset($child_sql['eq_standard']) ? $child_sql['eq_standard'] : '' ?>">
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
        
        
        
        
      <h6 class="text-left text-primary mb-1">Environmental Details</h6>
  <table class="table table-bordered text-center align-middle">
    <thead class="table-secondary">
      <tr>
        <th>Environmental Details</th>
        <th>Start</th>
        <th>End</th>
        <th>Average</th>
        <th>Tolerance</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Lab Temperature, °C</td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="temp_start" value=""></td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="temp_end" value=""></td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="temp_avg" value="" readonly></td>
        <td>± °C</td>
      </tr>
      <tr>
        <td>Humidity, %</td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="hum_start" value=""></td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="hum_end" value=""></td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="hum_avg" value="" readonly></td>
        <td>% RH</td>
      </tr>
      <tr>
        <td>Lab Air Pressure, mb</td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="press_start" value=""></td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="press_end" value=""></td>
        <td><input type="number" step="any" class="form-control form-control-sm" id="press_avg" value="" readonly></td>
        <td>±2 hPa</td>
      </tr>
    </tbody>
  </table>


    <h6 class="text-primary mb-1">Air Density Calculation</h6>
    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white">

        <thead class="table-secondary">
          <tr>
            <th>P</th><th>K1</th><th>hr</th><th>K2</th><th>t</th><th>K3</th><th>K4</th><th>pa</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input name="d1" type="text" id="P" class="form-control form-control-sm" readonly></td>
            <td><input name="d2" type="text" id="K1" value="0.3484440" class="form-control form-control-sm" step="any"></td>
            <td><input name="d3" type="text" id="hr" value="0.53" class="form-control form-control-sm"></td>
            <td><input name="d4" type="text" id="K2" value="0.0025200" class="form-control form-control-sm" step="any"></td>
            <td><input name="d5" type="text" id="t" value="23" class="form-control form-control-sm"></td>
            <td><input name="d6" type="text" id="K3" value="0.0205820" class="form-control form-control-sm" step="any"></td>
            <td><input name="d7" type="text" id="K4" value="273.15" class="form-control form-control-sm"></td>
            <td><input name="d_res1" type="text" id="paResult"  class="form-control form-control-sm" readonly></td>
          </tr>
        </tbody>
      </table>
    </div>

    <h6 class="text-primary mt-1 mb-1">Uncertainty of Air Density</h6>
    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white">
        <thead class="table-secondary">
          <tr>
            <th>A<br>u(ΔP)</th>
            <th>B<br>Up(pa)/pa</th>
            <th>C<br>u(Δt)</th>
            <th>D<br>Ut(pa)/pa</th>
            <th>E<br>u(Δhr)</th>
            <th>F<br>Uhr(pa)/pa</th>
            <th>G<br>Uform(pa)</th>
            <th>U(pa)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input name="d8" type="text" id="A"  class="form-control form-control-sm" readonly></td>
            <td><input name="d9" type="text" id="B" value="0.001" class="form-control form-control-sm"></td>
            <td><input name="d10" type="text" id="C" value="5" class="form-control form-control-sm"></td>
            <td><input name="d11" type="text" id="D" value="-0.004" class="form-control form-control-sm"></td>
            <td><input name="d12" type="text" id="E" value="0.2" class="form-control form-control-sm"></td>
            <td><input name="d13" type="text" id="F" value="-0.009" class="form-control form-control-sm"></td>
            <td><input name="d14" type="text" id="G" value="0.000022" class="form-control form-control-sm"></td>
            <td><input name="d_res2" type="text" id="U_pa" class="form-control form-control-sm" readonly></td>
          </tr>
        </tbody>
      </table>
    </div>

    <h6 class="text-primary mt-1 mb-1">Uncertainty of Air Buoyancy</h6>
    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white">
        <thead class="table-secondary">
          <tr>
            <th>U(pa)</th><th>pa</th><th>p</th><th>pc</th><th>p0</th><th>U(p)</th><th>u(Δpas)</th><th>U(mb)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input name="d15" type="text" id="Upa_input"  class="form-control form-control-sm" readonly></td>
            <td><input name="d16" type="text" id="pa"  class="form-control form-control-sm" readonly></td>
            <td><input name="d17" type="text" id="p" value="7950" class="form-control form-control-sm"></td>
            <td><input name="d18" type="text" id="pc" value="8000" class="form-control form-control-sm"></td>
            <td><input name="d19" type="text" id="p0" value="1.2" class="form-control form-control-sm"></td>
            <td><input name="d20" type="text" id="Up" value="70" class="form-control form-control-sm"></td>
            <td><input name="d21" type="text" id="u_dpas" class="form-control form-control-sm" readonly></td>
            <td><input name="d_res3" type="text" id="Umb" class="form-control form-control-sm" readonly></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="d-flex gap-2 mt-3 ">
        <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
      </div>
    </form>
  </div>
<script>

    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
      input.addEventListener('input', calculateAll);
    });

   

    function calculateAll() {

    const temp_start = +document.getElementById('temp_start').value;
    const temp_end = +document.getElementById('temp_end').value;
    const temp_avg = ((temp_start + temp_end) / 2);
    document.getElementById('temp_avg').value =temp_avg.toFixed(2);
    document.getElementById('A').value =temp_avg.toFixed(2);

    const hum_start = +document.getElementById('hum_start').value;
    const hum_end = +document.getElementById('hum_end').value;
    const hum_avg = ((hum_start + hum_end) / 2);
    document.getElementById('hum_avg').value = hum_avg.toFixed(2);

    const press_start = +document.getElementById('press_start').value;
    const press_end = +document.getElementById('press_end').value;
     const press_avg = ((press_start + press_end) / 2);
    document.getElementById('press_avg').value = press_avg.toFixed(2);
    document.getElementById('P').value = press_avg.toFixed(2);

      const P = +document.getElementById('P').value;
      const K1 = +document.getElementById('K1').value;
      const hr = +document.getElementById('hr').value;
      const K2 = +document.getElementById('K2').value;
      const t = +document.getElementById('t').value;
      const K3 = +document.getElementById('K3').value;
      const K4 = +document.getElementById('K4').value;
      const pa = ((K1 * P - hr * (K2 * t - K3)) / (K4 + t));

      document.getElementById('paResult').value = pa.toFixed(7);
      document.getElementById('pa').value = pa.toFixed(7);


      const A = +document.getElementById('A').value;
      const B = +document.getElementById('B').value;
      const C = +document.getElementById('C').value;
      const D = +document.getElementById('D').value;
      const E = +document.getElementById('E').value;
      const F = +document.getElementById('F').value;
      const G = +document.getElementById('G').value;
      const U_pa = Math.sqrt(
        Math.pow(A * B, 2) +
        Math.pow(C * D, 2) +
        Math.pow(E * F, 2) +
        Math.pow(G, 2)
      );

      document.getElementById('U_pa').value = U_pa.toFixed(6);
      document.getElementById('Upa_input').value = U_pa.toFixed(6);
      document.getElementById('u_dpas').value = U_pa.toFixed(6);


      const Upa_input = +document.getElementById('Upa_input').value;
      const rho_air = +document.getElementById('pa').value;
      const p = +document.getElementById('p').value;
      const pc = +document.getElementById('pc').value;
      const p0 = +document.getElementById('p0').value;
      const Up = +document.getElementById('Up').value;
      const u_dpas = +document.getElementById('u_dpas').value;


      const term1 = Math.pow(Upa_input,2) * Math.pow(1/p - 1/pc,2);
      const term2 = Math.pow((rho_air - p0),2) * Math.pow(Up,2)/Math.pow(p,4);
      const term3 = Math.pow(u_dpas,2)/Math.pow(pc,2);
      const Umb = Math.sqrt(term1 + term2 + term3);
      document.getElementById('Umb').value = Umb.toFixed(9);
    }

    calculateAll();
  </script>

<!--</body>-->
<!--</html>-->
