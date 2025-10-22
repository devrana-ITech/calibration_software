<?php include('config/db_connect.php') ?>
<?php
//$company=$_SESSION['company']['Company_Name'];
//$company=$_SESSION['company_session'];

$twhere ="";
if($_SESSION['login_type'] != 1)
  $twhere = "  ";  
?>

<!-- Info boxes -->
 <div class="col-12">
          <!--
          <div class="card">
            <div class="card-body">
              Welcome <?php //echo $_SESSION['login_name'] ?><?php echo ucwords($_SESSION['login_firstname']) ?> <?php echo ucwords($_SESSION['login_lastname']) ?>! 
            </div>
          </div>
          -->
  </div>
  <?php 

    $where = "";
    if($_SESSION['login_type'] == 2){
      $where = " where manager_id = '{$_SESSION['login_id']}' ";
    }elseif($_SESSION['login_type'] == 3){
      $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
    }
     $where2 = "";
    if($_SESSION['login_type'] == 2){
      $where2 = " where p.manager_id = '{$_SESSION['login_id']}' ";
    }elseif($_SESSION['login_type'] == 3){
      $where2 = " where concat('[',REPLACE(p.user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
    }
    ?>
    
    <style>
        .rootTask {
            background-color: honeydew;
        }
    </style>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <?php $company='BlueBees Ltd.';//$q="SELECT * FROM tucon_task where ParentTaskId='0' and company='$company' and TaskUser = '".$_SESSION['login_id']."'"; echo $q; ?>
                    <b>Total Task: <?php echo $conn->query("SELECT * FROM tucon_task where ParentTaskId='0' and company='$company' and TaskUser = '".$_SESSION['login_id']."'")->num_rows; ?></b>
			 &nbsp;|&nbsp;
			<b>Total Sub-Task:
			<?php
			  $uid=$_SESSION['login_id'];
			  //echo $uid;
			  ?>
			  <?php
				$team_members = "SELECT user_ids from tucon_task ";
				//var_dump($team_members);
				$rest=mysqli_query($conn, $team_members);
					while($rowt=mysqli_fetch_array($rest)){
						$users=$rowt[0];
						//echo $users;
					}
			  ?>
			  
			  <?php 
			  //$sql="SELECT count(*) as c from task where $uid IN ($users)";
			  $sql="SELECT count(*) as c from tucon_task where company='$company' and user_ids='$uid'";
			  //$sql="SELECT count(*) as c from task where company='$company' and concat('[',REPLACE(user_ids,',','],['),']') LIKE '%$uid%'";
			  //var_dump($sql);
			  //where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%'
			  $res=mysqli_query($conn,$sql);
			  while($row=mysqli_fetch_array($res)){
				  $total=$row['c'];
			  }			
			  echo $total;
			  ?>
			</b>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-outline card-success">
                    <div class="card-header">
                    <a href="./welcome.php?page=complete_task"><i class="fa fa-eye"></i> Complete</a>&nbsp;&nbsp;
                    <a href="./welcome.php?page=incomplete_task"><i class="fa fa-eye"></i> Incomplete</a>&nbsp;&nbsp;
                    <a href="./welcome.php?page=new_first_task"><i class="fa fa-plus"></i> Add New Task</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
        <div class="col-md-12">
		  
          <!--<div class="row">-->
		  <?php
				$uid=$_SESSION['login_id'];
                $i = 1;
                $stat = array("Pending","Started","On-Progress","On-Hold","Over Due","Done");
                $where = "";
                if($_SESSION['login_type'] == 2){
                  $where = " where TaskUser = '{$_SESSION['login_id']}' ";
                }elseif($_SESSION['login_type'] == 3){
                  $where = " where concat('[',REPLACE(user_ids,',','],['),']') LIKE '%[{$_SESSION['login_id']}]%' ";
                }
                if($_SESSION['login_type']== 1){
                    $qry = "SELECT tucon_task.*, IFNULL(tucon_job_percent.job_done, 0) as job_done, IFNULL(tucon_job_percent.total_job_done, 0) as total_job_done 
    				FROM tucon_task LEFT OUTER JOIN tucon_job_percent ON tucon_task.TaskId=tucon_job_percent.TaskId 
    				WHERE tucon_task.company='$company'	order by id DESC ";
                }elseif($_SESSION['login_type']== 3){
                    $qry = "SELECT tucon_task.*, IFNULL(tucon_job_percent.job_done, 0) as job_done, IFNULL(tucon_job_percent.total_job_done, 0) as total_job_done 
				    FROM tucon_task LEFT OUTER JOIN tucon_job_percent ON tucon_task.TaskId=tucon_job_percent.TaskId 
				    WHERE tucon_task.company='$company'and tucon_task.user_ids='".$_SESSION['login_id']."'	order by id DESC ";
                }
				//$qry = "SELECT * FROM task where flag=1 and concat('[',REPLACE(user_ids,',','],['),']') LIKE '%$uid%' group by TaskRootId order by TaskId DESC ";
				//echo $qry;
				$res=mysqli_query($conn,$qry);
				//var_dump($qry);
				$tasksArr = array();
				while($row=mysqli_fetch_array($res)){
				    if(isset($tasksArr[$row['TaskRootId']]) &&  is_array($tasksArr[$row['TaskRootId']])) {
				        array_push($tasksArr[$row['TaskRootId']], $row);
				    } else {
				        $tasksArr[$row['TaskRootId']] = array($row);
				    }
				}
				/*echo '<pre>';
				print_r($tasksArr);*/
				//exit();
			?>
			
			<?php
                //while($row=mysqli_fetch_array($res)):
                foreach($tasksArr as $task): ?>	
                    <div class="row">
                        <?php $parentPctDone = array_reduce($task, function($total, $chdItem) {
                            return $total + $chdItem['total_job_done'];
                        }, 0); ?>
                        
                    
                    <?php foreach($task as $row):
                        $prog= 0;
                        $tprog = $conn->query("SELECT * FROM tucon_task where id = {$row['id']}")->num_rows;
                    ?>
		  
          <div class="col-12 col-sm-3 col-md-3">
            <div class="small-box <?php echo $row['ParentTaskId']==0 ? 'rootTask' : 'bg-light';?>  shadow-sm border">
              <div class="inner">
                <?php
					$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);							  
					$desc = strtr(html_entity_decode($row['Description']),$trans);
					$desc=str_replace(array("<li>","</li>"), array("",", "), $desc);
				?>
				<!--<p class="truncate" style="justify"><?php //echo strip_tags($desc) ?></p>-->
				<?php
				$img="select file_name from tucon_uploads where TaskId='".$row['TaskId']."'";
				//var_dump($img);
				$res_img=mysqli_query($conn,$img);
				if(mysqli_num_rows($res_img) > 0){
					while($img_row=mysqli_fetch_array($res_img)){
						$img=$img_row[0];
					}
					//echo'<img src="uploads/'.$img.'" height="100" width="100">';
					echo'<img src="uploads/'.$img.'" alt="Image" id="cimg" class="img-fluid img-thumbnail" style="border-radius:100% 100%">';
				}else{
					//echo'<img src="uploads/noimg.png" height="100" width="100">';
					echo'<img src="uploads/noimg.png" alt="Image" id="cimg" class="img-fluid img-thumbnail" style="border-radius:100% 100%">';
				}				
				?>
				<style>
					img#cimg{
					height: 13vh;
					width: 13vh;
					object-fit: cover;
					order-radius: 100% 100%;
					text-align:center;
				}
				</style>
                <div style="font-size:10pt">				
				<b><?php //echo $row['TaskRootId']; ?></b><font color="#025EC1"> 
				<?php
				    $sql_tsrid="select ProjectName from tucon_task where TaskRootId='".$row['TaskRootId']."' and ParentTaskId='0'";
				    //echo $sql_tsrid;
				    $res_tsrid=mysqli_query($conn,$sql_tsrid);
				    while($rw_tsrid=mysqli_fetch_array($res_tsrid)){
				            $tsrid_prn=$rw_tsrid['ProjectName'];							
				            echo'<b>';echo $tsrid_prn;echo'</b>';
				    }
				?>
				
				<?php //echo isset($tsrid_prn)? $tsrid_prn : ''; ?><?php //echo $row['TaskId']; ?></font><br>
				<b><?php //echo $row['ParentTaskId']; ?></b><font color="#024791">  
				<?php
				    $sql_ptsid="select ProjectName from tucon_task where TaskRootId='".$row['TaskRootId']."' and ParentTaskId='".$row['ParentTaskId']."'";
				    //echo $sql_ptsid;
				    $res_ptsid=mysqli_query($conn,$sql_ptsid);
				    while($rw_ptsid=mysqli_fetch_array($res_ptsid)){
				            $ptsid_prn=$rw_ptsid['ProjectName'];							
				            //echo'<b>';echo $ptsid_prn;echo'</b>';
				    }
				?>
				<?php //echo $row['ProjectName']; ?></font>
				<b><?php //echo $ptsid_prn; ?></b><font color="#012A56"><br>
				<b>
				    <?php
				        $sql_tid="select user_ids,TaskUser,ProjectName from tucon_task where TaskId='".$row['TaskId']."' and company='$company'";
				        //echo $sql_tid;
				        $res_tid=mysqli_query($conn,$sql_tid);
				        while($rw_tid=mysqli_fetch_array($res_tid)){
				            $tid_prn=$rw_tid['ProjectName'];
							$assign_to=$rw_tid['user_ids'];
							$assigned_by=$rw_tid['TaskUser'];
				           echo $tid_prn;
				        }
					?> 
				</b>
				    <?php //echo $tid_prn; ?></font><br>
					<?php $ab= isset($assigned_by)? $assigned_by:'' ?>
					<?php 
						$assigned_by="select concat(ifnull(firstname, ''), ' ', ifnull(lastname, '')) as name FROM users where id='$ab'"; //echo $assigned_by;
						$assigned_by_res=mysqli_query($conn,$assigned_by);
						if($assigned_by_res){
						while($assigned_by_row=mysqli_fetch_array($assigned_by_res)){
							$assign_by=$assigned_by_row[0];
						}
						}
					?>
					<?php $at= isset($assign_to)? $assign_to:'' ?>
					<?php 
						$assign_to_sql="select concat(ifnull(firstname, ''), ' ', ifnull(lastname, '')) as name FROM users where id='$at'";
						//var_dump($assign_to_sql);
						$assign_to_res=mysqli_query($conn,$assign_to_sql);
						if($assign_to_res){
						while($assign_to_row=mysqli_fetch_array($assign_to_res)){
							$finisher=$assign_to_row[0];
						}
						}
					?>
				<b>Assign By:</b> <?php echo isset($assign_by)? $assign_by:'' ?><br>
				<font color="#025EC1"><b>Assign To:</b> <?php echo isset($finisher)? $finisher:'' ?></font><br>
                <font color="#d90000"> Due: <?php echo date("d-m-Y",strtotime($row['EndDate'])) ?></font><br>
                
				
				
				<font color="#028D92">
				<?php //echo $row['ProjectName']; ?>
				</font>
				<!--<a href="./welcome.php?page=task_details&MasterKey=<?php echo $row['id']; ?>&f_action=<?php echo $row['TaskRootId']; ?>"><font color="blue"><i>...details task</i></font></a>-->
				</div>
							  
			  <div class="inner" style="height:50px">
			  <div class="progress progress-sm" style="width:100%">
                <div class="progress-bar bg-green" role="progressbar" aria-valuenow="57" aria-valuemin="0" aria-valuemax="100" style="width: <?php echo ($row['ParentTaskId']==0) ? $parentPctDone : $row['job_done'] ?>%"></div>
			  </div>
			  <small>						  
                <font color="#025EC1"><?php echo ($row['ParentTaskId']==0) ? $parentPctDone : $row['job_done']?>% Complete</font>
              </small>
			  </div>
			  
				<p>
				<?php
					$fl= $row['flag'];
					//echo $fl;
					if($fl != 1){
						echo'<a class="btn btn-danger btn-sm" href="" data-id="">Divide</a>';
					}else{
				?>
				<?php
					$w=$row['weight'];
					//echo $w;
					//if($w >'0'){
					$sql_2="select job_done from tucon_job_percent where TaskId='".$row['TaskId']."'";
					//var_dump($sql_2);
					$result_2=mysqli_query($conn,$sql_2);
					$count2 = mysqli_num_rows($result_2);
					//var_dump($count);
					if($count2 > 0){
				?>
				<a class="btn btn-danger btn-sm" href="./welcome.php?page=sub_task_creation&TaskId=<?php echo ucwords($row['TaskId']) ?>&MasterKey=<?php echo $row['id'] ?>&action=1&noyaTaskId=" data-id="<?php echo $row['id'] ?>">Divide</a>
				<?php }else{ ?>
				<?php
					$qry_2 = "SELECT * FROM tucon_task where TaskId='".$row['TaskId']."' and company='$company' and user_ids='$uid'";
					//$qry_2 = "SELECT * FROM task where TaskId='".$row['TaskId']."' and company='$company' andconcat('[',REPLACE(user_ids,',','],['),']') LIKE '%$uid%'";
					//var_dump($qry_2);
					$res_2=mysqli_query($conn,$qry_2);
					$count_2 = mysqli_num_rows($res_2);
					//var_dump($count_2);
						if($count_2 > 0){
				?>
						<a class="btn btn-primary btn-sm" href="./welcome.php?page=sub_task_creation&TaskId=<?php echo ucwords($row['TaskId']) ?>&MasterKey=<?php echo $row['id'] ?>&action=1&noyaTaskId=" data-id="<?php echo $row['id'] ?>">Divide</a>
					<?php
						}else{
					?>
						<a class="btn btn-danger btn-sm" href="./welcome.php?page=distribution_task&TaskId=<?php echo ucwords($row['TaskId']) ?>&MasterKey=<?php echo $row['id'] ?>&action=1&noyaTaskId=" data-id="<?php echo $row['id'] ?>">Divide</a>
					<?php				
						}
					?>
				<?php }//else{ ?>
					
				<?php //}?>
				
				<?php
					//}else{
				?>
					<!--<a class="btn btn-danger btn-sm" href="./welcome.php?page=distribution_task&TaskId=<?php echo ucwords($row['TaskId']) ?>&MasterKey=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">Divide</a>-->
				<?php				
					//}
				?>
				
				<?php }?>
				<?php
				   if($row['ParentTaskId']=='0'){
				?>
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=View_Activities&id=<?php echo $row['TaskRootId']; ?>&f_action=root&TaskId=<?php echo $row['TaskId']  ?>&MasterKey=<?php echo $row['id']; ?>">Activities</a>
				<?php }else{?>
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=View_Activities&id=<?php echo $row['id']; ?>&f_action=child&TaskId=<?php echo $row['TaskId']  ?>&MasterKey=<?php echo $row['id']; ?>">Activities</a>
				<?php } ?>
				<!--
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=all_task&id=<?php echo $row['id'] ?>&f_action=" data-id="<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View Task</a>
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=view_root_task&id=<?php echo $row['id'] ?>&f_action=" data-id="<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">View Task</a>
				<a class="btn btn-primary btn-sm" href="./welcome.php?page=edit_root_task&id=<?php echo $row['id'] ?>&TaskId=<?php echo ucwords($row['TaskId']) ?>" data-id="<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">Edit</a>
				<a class="btn btn-primary btn-sm" onclick="return confirm('Are you sure to delete it?')"  href="./welcome.php?page=delete_root_task&id=<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>" data-id="<?php echo $row['id'] ?>">Delete</a>
				-->
				<?php 
				$uid=$_SESSION['login_id'];
				//echo $uid;
				$qry_1 = "SELECT * FROM tucon_task where flag='1' and TaskId='".$row['TaskId']."' and user_ids='$uid' and company='$company'";
				//$qry_1 = "SELECT * FROM task where flag='1' and TaskId='".$row['TaskId']."' and concat('[',REPLACE(user_ids,',','],['),']') LIKE '%$uid%' and company='$company'";
					$res_1=mysqli_query($conn,$qry_1);
					$count = mysqli_num_rows($res_1);
					//var_dump($qry_1);
					if($count > 0){
						$sql_1="select job_done from tucon_job_percent where TaskId='".$row['TaskId']."'";
						$result_1=mysqli_query($conn,$sql_1);
						if(mysqli_num_rows($result_1) > 0){
							while($rw_1=mysqli_fetch_array($result_1)){
								$sts1=$rw_1['job_done'];
								//echo $sts1;
								if($sts1 < 100){
									echo'<a class="btn btn-primary btn-sm" href="./welcome.php?page=manage_task&id='.$row['id'].'&f_action=&weight='.$row['weight'].'&root='.$row['TaskRootId'].'"></i>Perform</a>';
								}else{
									echo'<a class="btn btn-danger btn-sm" >Perform</a>';
								}
							}
						} else {
							echo'<a class="btn btn-primary btn-sm" href="./welcome.php?page=manage_task&id='.$row['id'].'&f_action=&weight='.$row['weight'].'&root='.$row['TaskRootId'].'"></i>Perform</a>';
						}						
					}else{
						 echo'<a class="btn btn-danger btn-sm" >Perform</a>';
					}
							
				/*$sql_1="select job_done from job_percent where TaskId='".$row['TaskId']."'";
				//var_dump($sql_1);
				$result_1=mysqli_query($conn,$sql_1);
					while($rw_1=mysqli_fetch_array($result_1)){
						$sts1=$rw_1['job_done'];
						echo $sts1;
						if($sts1=='' || $sts1 < 100){
							$qry_1 = "SELECT * FROM task where TaskId='".$row['TaskId']."' and concat('[',REPLACE(user_ids,',','],['),']') LIKE '%$uid%'";
							//var_dump($qry_1);
							$res_1=mysqli_query($conn,$qry_1);
							$count = mysqli_num_rows($res_1);
							//var_dump($count);
							if($count > 0){
								echo'<a class="btn btn-primary btn-sm" href="./welcome.php?page=manage_task&id='.$row['id'].'&f_action=&weight='.$row['weight'].'"></i>Perform</a>';
							}else{
								echo'<a class="btn btn-danger btn-sm" >Perform</a>';
							}
						}else{
							echo'<a class="btn btn-danger btn-sm" >Perform</a>';
						}
					}*/
				?>
				</p>
				
              </div>
			  
              <div class="icon">
                <?php
                    $rs="select ParentTaskId from tucon_task where TaskRootId='".$row['TaskRootId']."'";
                    //var_dump($rs);
                    $rs_sql=mysqli_query($conn,$rs);
                    while($rw_rs=mysqli_fetch_array($rs_sql)){
                        $tpi=$rw_rs[0];
                    }
                    //echo $tpi;
                ?>
                <?php 
					$job_done="SELECT SUM(total_job_done) from tucon_job_percent where TaskRootId='".$row['TaskRootId']."'";
					//var_dump($job_done);
					$res_j=mysqli_query($conn,$job_done);
					while($r_j=mysqli_fetch_array($res_j)){
						$job=$r_j[0];
					}
				//echo $job; echo'%';
				?>
                <?php
                    if($tpi=='0'){
                       //echo'<i class="fa fa-layer-group">';echo $job; echo'%';echo'</i>' ;
                    }else{
                ?>
                <i class="fa fa-layer-group"></i>
                <?php } ?>
              </div>
            </div>
          </div>
		<?php endforeach ?>
		</div><br><br>
		<?php endforeach ?>

        </div>
      </div>
