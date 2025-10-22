<div class="col-lg-6">
    
    <div class="row">
		    <div class="col-md-12">
		     <?php
		     $sql="Select * from tucon_project";
		     $result=mysqli_query($conn,$sql);
		     while($row=mysqli_fetch_array($result)){
		     ?>
            	<div class="card" style="width:90%">
                  <img class="card-img-top" src="https://tgn24.com/demo_tucon/uploads/<?php echo $row['img']?>" alt="Card image">
                  <div class="card-body">
                    <h2 class="card-title"><?php echo $row['project_name']?></h2>
                    <p class="card-text">Some example text.</p>
                    <a href="#" class="btn btn-primary">See Profile</a>
                  </div>
                </div>
		       <?php } ?>
		        
		    </div> 
	</div>
    
</div>