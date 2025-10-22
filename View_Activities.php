<?php
if(isset($_GET['id'])){
    $pid=$_GET['id'];
}
if(isset($_GET['f_action'])){
    $f_action=$_GET['f_action'];
}
if(isset($_GET['action'])){
    $action=$_GET['action'];
}
?>
<style>
#myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

/* The Modal (background) */
/*.modal {
  display: none;
  position: fixed;
  z-index: 1;
  padding-top: 120px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
}*/

/* Modal Content (Image) */
/*.modal-content {
  margin: auto;
  display: block;
  width: 60%;
  max-width: 60%;
}*/

/* Caption of Modal Image (Image Text) - Same Width as the Image */
#caption {
  margin: auto;
  display: block;
  width: 60%;
  max-width: 300px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

/* Add Animation - Zoom in the Modal */
.modal-content, #caption {
  animation-name: zoom;
  animation-duration: 0.6s;
}

@keyframes zoom {
  from {transform:scale(0)}
  to {transform:scale(1)}
}

/* The Close Button */
.close {
  position: absolute;
  top: 85px;
  right:100px;
  color: #2E495E;
  font-size: 40px;
  font-weight: bold;
  transition: 0.3s;
}

.close:hover,
.close:focus {
  color: #D90000;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .modal-content {
    width: 60%;
  }
 .modal-content {
  margin: auto;
  display: block;
  width: 60%;
  max-width: 300px;
}
}
</style>
<div class="col-lg-12">
	<div class="row border border-info">
	    <div class="col-md-4 p-2 bgTitle">
	        <?php
	        $query_1="select file_name from tucon_uploads where TaskId='".$_GET['TaskId']."'";
        	$result_1=mysqli_query($conn, $query_1);
        	$rootProject_1 = null;
        	while($rows_1=mysqli_fetch_array($result_1)){
        	    $path=$rows_1['file_name'];
        	    $rootProject_1 = $rows_1;
        	}
        	
	        ?>
	        <img src="<?php echo $baseref ?>demo_tucon/uploads/<?php echo isset($path) ? $path : 'noimg.png'?>" height="200px" width="100%">
	    </div>
	    <div class="col-md-1 bgTitle"></div>
	    <div class="col-md-7 p-2 bgTitle text-dark font-italic">
	    <h4>
        <?php 
        	$query="select ProjectName, StartDate, EndDate, Description from tucon_task where TaskId='".$_GET['TaskId']."'";
        	$result=mysqli_query($conn, $query);
        	$rootProject = null;
        	while($rows=mysqli_fetch_array($result)){
        	    $ProjectName=$rows[0];
        	    $sdate=$rows[1];
        	    $edate=$rows[2];
        	    $body=$rows[3];
        	    $rootProject = $rows;
        	}
        	echo '<b>';echo isset($ProjectName) ? $ProjectName : '';echo'</b>';
        ?>
        </h4>
        <?php
		$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);							  
		//$desc = strtr(html_entity_decode($body),$trans);
		//$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
		echo html_entity_decode($body);
	    ?>
	    <br>
        <b class="border-bottom border-primary">Assigned By</b> : 
		<?php
		if(isset($_GET['MasterKey'])){
    	$pid=$_GET['MasterKey'];
		}
			$assignedBy="SELECT * FROM tucon_task where id = '$pid'";
			$result=mysqli_query($conn,$assignedBy);
			while($rs=mysqli_fetch_array($result)){
				$masterid=$rs['TaskUser'];
				$StartDate=$rs['StartDate'];
				$EndDate=$rs['EndDate'];
				$at=$rs['user_ids'];
			}
			$u="select concat(firstname,' ',lastname) as name from users where id='$masterid'";
			$re=mysqli_query($conn, $u);
			while($rw=mysqli_fetch_array($re)){
				$n=$rw['name'];				
			}
			
			$ast="select concat(firstname,' ',lastname) as name1 from users where id='$at'";
			$are=mysqli_query($conn, $ast);
			while($arw=mysqli_fetch_array($are)){
				$an=$arw['name1'];				
			}
		?>
		<?php echo ucwords($n) ?><br>
		<b class="border-bottom border-primary">Assigned To</b> : 
		<?php echo ucwords($an) ?><br>
		<b class="border-bottom border-primary">Assign Date</b> : <?php echo ucwords($StartDate) ?>&nbsp;|&nbsp;<b class="border-bottom border-primary">Ending Date</b> : <?php echo ucwords($EndDate) ?>
	    </div>
    </div>
    <div style="height:15px"></div>
</div>
<div class="container-fluid">
	<div class="table-responsive">
        <table class="table tabe-hover table-bordered" id="list">
            <colgroup>
                <col width="5%">
                <col width="5%">
                <col width="10%">
                <col width="15%">
				<col width="15%">
                <col width="10%">
				<col width="15%">
				<col width="15%">
				<col width="10%">
            </colgroup>
            <thead>
                <th>#</th>
                <th>Root</th>
                <th>Task Id</th>
                <th>Assigned By</th>
				<th>Description</th>
				<th>Status</th>
				<th>Done By</th>
                <th>Images</th>
                <th>Action</th>
            </thead>
			<?php
			$tid=$_GET['TaskId'];
			if($f_action=='root'){
				$query5="select * from tucon_taskproject where rootId='".$_GET['id']."'";
			}if($f_action=='child'){
				$query5="select * from tucon_taskproject where TaskId='".$_GET['TaskId']."'";
			}
			//var_dump($query5);
				$result5=mysqli_query($conn, $query5);
					while($row=mysqli_fetch_array($result5)){
			?>
            <tbody>
			<tr>
				<td><?php echo $MasterKey=$row['id'] ?></td>
				<td><?php echo $pid=$row['ProjId'] ?></td>
				<td><?php echo $row['TaskId'] ?></td>
				<td>
				<?php $EmpId=$row['EmpId']; ?>
				<?php 
					$u="select concat(ifnull(firstname,''),' ',ifnull(lastname,'')) as name from users where id='$EmpId'";
					
					$re=mysqli_query($conn, $u);
					while($rw=mysqli_fetch_array($re)){
						$n=$rw['name'];				
					}
					echo $n; 
				?>	
				</td>
				<td><?php echo $row['Description'] ?></td>
				<td>
				<?php $sts=$row['Status']; ?>
				
					<div class="progress progress-sm">
                        <div class="progress-bar bg-green" role="progressbar" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo $sts; ?>%">
						</div>
                    </div>		  
					
                    <small>  
                        <?php echo $sts ?>% Complete
                    </small>				
				</td>
				<td>
					<?php 
					$finisher=$row['user'];
					//echo $finisher;
					$u1="select concat(firstname,' ',lastname) as name from users where id='$finisher'";
					$re1=mysqli_query($conn, $u1);
					while($rw1=mysqli_fetch_array($re1)){
						$n1=$rw1['name'];				
					}
					echo $n1; 
					?>
				</td>
				<td>
				<?php
				$pic="select avatar from communication where RecvId=$finisher and taskProjectId='".$row['id']."'";
				//$pic="select file_name from uploads where user='".$row['user']."' and com_id='".$row['id']."' ";
				//var_dump($pic);
				$picr=mysqli_query($conn,$pic);
				while($rowp=mysqli_fetch_array($picr)){ 
				$image=$rowp[0];
				?>					
						<img class="images" id="myImg" src="<?php echo $baseref;?>assets/uploads/<?php echo $image; ?>" alt="Images" height="50px" width="50px">					
				<?php }	?>
				</td>
				<td>
				<?php
				$MasterKey=$_GET['id'];
				//$root=$_GET['f_action'];
				$eid=$_SESSION['login_id'];
				//echo $eid; echo $finisher;
					if($eid==$finisher && $sts!='100'){
						echo'<a href="./welcome.php?page=manage_task&id='.$pid.'&weight='.$sts.'&root='.$MasterKey.'&f_action=&TaskId='.$row['TaskId'].'&MasterKey='.$pid.'">Perform</a>';
					}else{
						echo'<font color="red">Perform</font>';
					}
				?>
				</td>
			</tr>
			</tbody>
			<?php
			}
			?><br>
		</table>
	</div>
</div>

<!-- The Modal -->
<div id="myModal" class="modal">
  <!-- The Close Button -->
  <span class="close">&times;</span>
  <!-- Modal Content (The Image) -->
  <img class="modal-content" id="img01">
</div>

<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <img class="modal-content" id="modalImage">
        </div>
    </div>
</div>

<script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
//var img = document.getElementById("myImg");
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
/*img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
  captionText.innerHTML = this.alt;
}*/
$(document).ready(function() {
    
    
    $(".images").on("click", function() {
        /*modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;*/
        $("#modalImage").attr('src', this.src);
        $("#imageModal").modal('show');
    })
    
    $('#imageModal').on('hidden.bs.modal', function (e) {
        $("#modalImage").attr('src', '');
    })
})

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_user').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> User Details","view_user.php?id="+$(this).attr('data-id'))
	})
	$('.delete_user').click(function(){
	_conf("Are you sure to delete this user?","delete_user",[$(this).attr('data-id')])
	})
	})
	function delete_user($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_user',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>
