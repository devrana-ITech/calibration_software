<?php include('config/db.php') ?>
<?php
if(isset($_GET['id'])){
    $user = $conn->query("SELECT service_id,std_e_id,uuc_e_id from raw_data_t where order_child_no='".$_GET['id']."'" );
    foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<div class="col-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <b>
			    <h2 class="m-0">View Raw Data</h2>
		        <h3 class="m-0"><?php echo'Service :';echo $meta['service_id']; echo'&nbsp;&nbsp;|&nbsp;&nbsp;UUC :';echo $meta['uuc_e_id']; echo'&nbsp;&nbsp;|&nbsp;&nbsp;Standard :';echo $meta['std_e_id']; ?></h3>
			 </b>
        </div>
    </div>
</div>
<div class="col-lg-12">
	<div class="card card-outline card-success">
		<div class="card-body">
		    <?php
			$i = 1;
			$level=$_SESSION['role_id'];
			    //$q="SELECT * from raw_data_t where order_child_no='".$_GET['id']."' order by id DESC";
			    $qry = $conn->query("SELECT * from raw_data_t where order_child_no='".$_GET['id']."' order by id ASC");
			while($row= $qry->fetch_assoc()):
			?>
			<!--<b>Service: <?= $row['service_id'] ?>&nbsp;|&nbsp;UUC: <?= $row['uuc_e_id'] ?>&nbsp;|&nbsp;Standard: <?= $row['std_e_id'] ?></b>-->
		
			<div class="row" style="overflow-x:auto;">
			    <table>
			        <tr>
			       <!--<form id="edit_raw_data">-->
			       <form action="save_show_data.php" method="POST">
    			    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    			    <input type="hidden" name="order_child_no" value="<?= $_GET['id'] ?>">
    			        <?php
    			            if ($row['trials']==1){
    			        ?>
    			        <td style=""><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
    			        <td style=""><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            <!--<td style="width:60px"><a href="./wecome.php?page=save_show_data&id=<?= $row['id'] ?>"><i class="fa fa-edit"></i></a></td>-->
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==2){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==3){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			           <?php } else if ($row['trials']==4){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==5){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==6){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t6" value="<?php echo isset($row['t6']) ? $row['t6'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u6" value="<?php echo isset($row['u6']) ? $row['u6'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==7){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t6" value="<?php echo isset($row['t6']) ? $row['t6'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t7" value="<?php echo isset($row['t7']) ? $row['t7'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u6" value="<?php echo isset($row['u6']) ? $row['u6'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u7" value="<?php echo isset($row['u7']) ? $row['u7'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==8){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t6" value="<?php echo isset($row['t6']) ? $row['t6'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t7" value="<?php echo isset($row['t7']) ? $row['t7'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t8" value="<?php echo isset($row['t8']) ? $row['t8'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u6" value="<?php echo isset($row['u6']) ? $row['u6'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u7" value="<?php echo isset($row['u7']) ? $row['u7'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u8" value="<?php echo isset($row['u8']) ? $row['u8'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } else if ($row['trials']==9){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t6" value="<?php echo isset($row['t6']) ? $row['t6'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t7" value="<?php echo isset($row['t7']) ? $row['t7'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t8" value="<?php echo isset($row['t8']) ? $row['t8'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t9" value="<?php echo isset($row['t9']) ? $row['t9'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u6" value="<?php echo isset($row['u6']) ? $row['u6'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u7" value="<?php echo isset($row['u7']) ? $row['u7'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u8" value="<?php echo isset($row['u8']) ? $row['u8'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u9" value="<?php echo isset($row['u9']) ? $row['u9'] : '' ?>"></td>
    			       <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			             <?php } else if ($row['trials']==10){ ?>
			            <td style="width:100px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t6" value="<?php echo isset($row['t6']) ? $row['t6'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t7" value="<?php echo isset($row['t7']) ? $row['t7'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t8" value="<?php echo isset($row['t8']) ? $row['t8'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t9" value="<?php echo isset($row['t9']) ? $row['t9'] : '' ?>"></td>
			            <td style="width:100px"><input type="text" class="form-control" name="t10" value="<?php echo isset($row['t10']) ? $row['t10'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u6" value="<?php echo isset($row['u6']) ? $row['u6'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u7" value="<?php echo isset($row['u7']) ? $row['u7'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u8" value="<?php echo isset($row['u8']) ? $row['u8'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u9" value="<?php echo isset($row['u9']) ? $row['u9'] : '' ?>"></td>
    			        <td style="width:100px"><input type="text" class="form-control" name="u10" value="<?php echo isset($row['u10']) ? $row['u10'] : '' ?>"></td>
    			        <td style="width:60px;"><input type="text" style="background-color:#ddd" class="form-control" name="resolution" value="<?php echo isset($row['resolution']) ? $row['resolution'] : '' ?>"></td>
    			        <td style="width:50px"><button type="submit" style="border-radius:4px" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px;background-color: #ddd;border:0px solid #D90000;text-align:center;border-radius:4px;border-bottom:2px solid white"><a href="delete_show_data.php?id=<?= $row['id'] ?>&mid=<?= $_GET['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');"><i class="fa fa-trash" style="color:red"></i></a></td>
			            </tr>
			            </form>
			            <?php } ?>
			            
    			        <!--
			            <td style="width:60px"><input type="text" class="form-control" name="t1" value="<?php echo isset($row['t1']) ? $row['t1'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t2" value="<?php echo isset($row['t2']) ? $row['t2'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t3" value="<?php echo isset($row['t3']) ? $row['t3'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t4" value="<?php echo isset($row['t4']) ? $row['t4'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t5" value="<?php echo isset($row['t5']) ? $row['t5'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t6" value="<?php echo isset($row['t6']) ? $row['t6'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t7" value="<?php echo isset($row['t7']) ? $row['t7'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t8" value="<?php echo isset($row['t8']) ? $row['t8'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t9" value="<?php echo isset($row['t9']) ? $row['t9'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="t10" value="<?php echo isset($row['t10']) ? $row['t10'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u1" value="<?php echo isset($row['u1']) ? $row['u1'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u2" value="<?php echo isset($row['u2']) ? $row['u2'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u3" value="<?php echo isset($row['u3']) ? $row['u3'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u4" value="<?php echo isset($row['u4']) ? $row['u4'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u5" value="<?php echo isset($row['u5']) ? $row['u5'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u6" value="<?php echo isset($row['u6']) ? $row['u6'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u7" value="<?php echo isset($row['u7']) ? $row['u7'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u8" value="<?php echo isset($row['u8']) ? $row['u8'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u9" value="<?php echo isset($row['u9']) ? $row['u9'] : '' ?>"></td>
			            <td style="width:60px"><input type="text" class="form-control" name="u10" value="<?php echo isset($row['u10']) ? $row['u10'] : '' ?>"></td>
			            <td style="width:60px"><button type="submit" class="btn btn-flat  bg-gradient-primary mx-2" value="<?= $row['id'] ?>"><i class="fa fa-edit"></i></button></td>
			            <td style="width:60px" style="background-color: coral;border:1px solid #D90000"><a href="delete_show_data.php?id=<?= $row['id'] ?>"><i class="fa fa-trash" style="color:red"></i></a></td>
			            <!--<td style="width:60px"><a href="./wecome.php?page=save_show_data&id=<?= $row['id'] ?>"><i class="fa fa-edit"></i></a></td>
			            </form>
			            -->
			        
			    </table>
			    <div class="col-md-1"></div>
			</div>
			<?php endwhile ?>
			<a href="javascript:history.go(-1)" class="back" ><i>Back</i></a>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('#list').dataTable()
	$('.view_customer').click(function(){
		uni_modal("<i class='fa fa-id-card'></i> Customer Details","view_customer.php?id="+$(this).attr('data-id'))
	})
	$('.delete_customer').click(function(){
	_conf("Are you sure to delete this Customer?","delete_customer",[$(this).attr('data-id')])
	})
	})
	function delete_customer($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_customer',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},100)

				}
			}
		})
	}
</script>
<script>
	$('#edit_raw_data').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'save_show_data.php',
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
					})
				}
			}
		})
	})
</script>