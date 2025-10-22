  <nav class="main-header navbar navbar-expand navbar-primary navbar-dark" style="background-image: url('assets/rr/top_back.jpg');height:58px;">
    <ul class="navbar-nav">
      <?php if(isset($_SESSION['login_id'])): ?>
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="" role="button"><i class="fas fa-bars"></i></a>
      </li>
    <?php endif; ?>
      <li>
        <a class="nav-link text-white"  href="./" role="button"> <large><b><?php //echo $_SESSION['system']['name'] ?></b></large></a>
      </li>
    </ul>
	
    <ul class="navbar-nav ml-auto">
	<!--
		<li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="./welcome.php?page=notifications" role="button">			
          <i class="fas fa-bell-slash"></i>
		  <?php 
			//$sql_1="SELECT count(id) as c, SenderId,dte,message from communication where RecvId='".$_SESSION['login_id']."' and status=0";
			//var_dump($sql_1);
			//$res_1=mysqli_query($conn,$sql_1);
			//while($row_1=mysqli_fetch_array($res_1)){
				//$total=$row_1['c'];			
			//}			
			  //echo'<font size=1 color="yellow">';echo $total;echo'</font>';
		  ?>
		  <span class="fa fa-angle-down ml-2"></span>
        </a>			
      </li>
	-->  
	  <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item dropdown">
            <a class="nav-link"  data-toggle="dropdown" aria-expanded="true" href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <i class="fas fa-bell-slash"></i>
                  <span>
				  
				  </span>
                  <span class="fa fa-angle-down ml-2"></span>
                </div>
              </span>
            </a>
            <div class="dropdown-menu" aria-labelledby="account_settings" style="left: -2.5em;">
			<style> 
            div.scroll { 
                margin:4px, 4px; 
                padding:4px; 
                background-color: #ffffff; 
                width: 310px; 
				height: 500px; 
                overflow-x: hidden; 
                overflow-y: auto; 
                text-align:justify; 
				overflow-y: scroll;
            }
			div.in { 
                margin:2px, 2px; 
                padding:2px; 
                background-color: #f1f1f1; 
                width: 270px;  
                overflow-x: hidden; 
                overflow-y: auto; 
                text-align:justify; 
            } 
			</style>
			<div class="scroll">
			<?php
			$sql_1="SELECT * from communication where RecvId='".$_SESSION['login_id']."' and status=0 order by id DESC";
			  //var_dump($sql_1);
			  $res_1=mysqli_query($conn,$sql_1);
			  while($row_1=mysqli_fetch_array($res_1)){
				  $id=$row_1['id'];
				  $comp=$row_1['ComId'];
				  $TaskId=$row_1['TaskId'];
				  $SenderId=$row_1['SenderId'];
				  $RecvId=$row_1['RecvId'];
				  $dte=$row_1['dte'];
				  $message=$row_1['message'];
				  $avatar=$row_1['avatar'];
				  //echo $avatar;
			?>
              <a class="dropdown-item" href="./welcome.php?page=notifications" id="manage_account">
			  <div class="in">
			  <table width="100%">
			  <tbody>
			  <tr><td height="3px"></td></tr>
			  <tr>
				<td width="2%">&nbsp;</td>
				<td width="20%" valign="top">
				
				<?php 
					if($avatar==''){ 
				?>
				<img src="<?php	echo $baseref; ?>uploads/noimg.png" style="height:48px; width:50px; border-radius:0% 0%">
				
				<?php
					}else{
				?>
				<img src="<?php	echo $baseref; ?>tucal/uploads/<?php echo $avatar; ?>" style="height:48px; width:50px; border-radius:0% 0%">
				<?php } ?>
				</td>
				<td width="2%">&nbsp;</td>
				<td align="left" valign="top">				
					<table width="230px" >
					<tr>
					<td width="90%">
					<small>
					<?php 
					if(strlen($message)>50){
						$message=substr($message,0,70).'...';
					}
					echo $message; 
					?>
					<small>
					</td>
					<td>&nbsp;</td>
					</tr>
					<tr>
					<td style="color:#04A1B4">
					<b>Sender: </b>
					<?php 
					$sder="select concat(firstname,' ',lastname) as name FROM users where id='$SenderId'";
					$sder_res=mysqli_query($conn,$sder);
					while($sder_row=mysqli_fetch_array($sder_res)){
						$name=$sder_row[0];
					}
					echo $name; 
					?>
					</td>
					<td>&nbsp;</td>
					</tr>
					<tr><td><font color="#025EC1"><small><?php echo $dte; ?></small></font></td></tr>
					<tr><td><small><a href="./welcome.php?page=read_notification&MasterKey=<?php echo $id; ?>">Read</a> | <a href="./welcome.php?page=reply_sender&replyto=<?php echo $SenderId; ?>&MasterKey=<?php echo $id; ?>&f_action=&TaskId=<?php echo $TaskId; ?>">Reply</small></td></tr>
					</table>
			  </tr>
			  <tbody>
			  </table>
			  </div>
			  </a>
              <!--
			  <a class="dropdown-item" href="./welcome.php?page=profile"><i class="nav-icon fas fa-chalkboard-teacher"></i> My Profile</a>
			  <a class="dropdown-item" href="./welcome.php"><i class="nav-icon fas fa-tasks"></i> My Tasks</a>
			  <a class="dropdown-item" href="./welcome.php"><i class="nav-icon fas fa-tasks"></i> My Complete Task</a>
			  -->
			<?php } ?>
			</div>
            </div>
      </li>
	  	  
	  
      
      <li class="nav-item dropdown">
            <a class="nav-link"  data-toggle="dropdown" aria-expanded="true" href="javascript:void(0)">
              <span>
                <div class="d-felx badge-pill">
                  <!--<span class="fa fa-user mr-2"></span>-->
                  <span><img src="<?php	echo $baseref; ?>uploads/<?php echo isset($_SESSION['avatar']) ? $_SESSION['avatar'] : 'noimg.png'; ?>" style="height:27px; width:25px; border-radius:0% 0%"></span>
                  <span><b><?php echo ucwords($_SESSION['login_firstname']) ?></b></span>
                  <span class="fa fa-angle-down ml-2"></span>
                </div>
              </span>
            </a>
            <div class="dropdown-menu" aria-labelledby="account_settings" style="left: -2.5em;">
              <a class="dropdown-item" href="javascript:void(0)" id="manage_account"><i class="fa fa-cog"></i> Manage Account</a>
              <a class="dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off"></i> Logout</a>
            </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
  <script>
     $('#manage_account').click(function(){
        uni_modal('Manage Account','manage_user.php?id=<?php echo $_SESSION['login_id'] ?>')
      })
  </script>
