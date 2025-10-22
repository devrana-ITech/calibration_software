<style>
  .cards {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
  }
  .card {
    flex: 0 0 100%;
    margin: 10px;
    border: 1px solid #ccc;
    box-shadow: 2px 2px 6px 0px  rgba(0,0,0,0.3);
  } 
  .card img {
    max-width: 100%;
  }
  .card .text {
    padding: 0 20px 20px;
  }
  .card .text > button {
    background: gray;
    border: 0;
    color: white;
    padding: 10px;
    width: 100%;
    }
</style>
<main class="cards">
    <?php
		     $sql="Select * from tucon_project";
		     $result=mysqli_query($conn,$sql);
		     while($row=mysqli_fetch_array($result)){
		     ?>
  <article class="card">
    <img class="card-img-top" src="https://tgn24.com/demo_tucon/uploads/1707479460_image_2024-02-09_162642604.png" alt="Card image">
    <div class="text">
      <h3>Seamlessly visualize quality</h3>
      <p>Collaboratively administrate empowered markets via plug-and-play networks.</p>
      <button>Here's why</button>
    </div>
  </article>
  <?php } ?>
 </main>
 
<div class="col-lg-12">
    
    <div class="row">
		    <div class="col-md-12">
		     <?php
		     $sql="Select * from tucon_project";
		     $result=mysqli_query($conn,$sql);
		     while($row=mysqli_fetch_array($result)){
		     ?>
            	<div class="card" style="width:100%">
                  <img class="card-img-top" src="https://tgn24.com/demo_tucon/uploads/<?php echo $row['img']?>" alt="Card image">
                  <div class="card-body">
                    <h4 class="card-title"><?php echo $row['project_name']?></h4>
                    <p class="card-text">Some example text.</p>
                    <a href="#" class="btn btn-primary">See Profile</a>
                  </div>
                </div>
		       <?php } ?>
		        
		    </div> 
	</div>
    
</div>