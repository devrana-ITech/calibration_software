<!--after save -->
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
<table class="table table-success table-striped" style="border-radius:6px;">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Specific Value</th>
                      <?php
                      //$q="SELECT trials from raw_data_t where order_child_no='".$_GET['id']."' order by id ASC";echo $q;//exit;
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
</script>
<!-- end of after save -->