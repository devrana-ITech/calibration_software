<?php 
include('config/db_connect.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM tbl_news_1 where newsId =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<div class="col-lg-12">
	<div class="row">
		<div class="col-md-12">
			<div class="callout callout-info">
				<div class="col-md-12">
					<div class="row">
						<div class="col-sm-6">
							<dl>
								<dt><b class="border-bottom border-primary">Title</b></dt>
								<dd><?php echo ucwords($meta['newsTitle']) ?></dd>
								
								<dt><b class="border-bottom border-primary">Category</b></dt>
								<dd><?php echo $meta['catName']; ?></dd>
								<dt><b class="border-bottom border-primary">Sub-Category</b></dt>
								<dd><?php echo $meta['subcatName']; ?></dd>
							</dl>
						</div>
						<div class="col-md-6">
							<dl>
							    <dt><b class="border-bottom border-primary">image</b></dt>
								<dd><img src="<?php echo $baseref ?>backend/<?php echo $meta['image']; ?>" id="cimg" class="img-fluid img-thumbnail "></dd>
								<dt><b class="border-bottom border-primary">Active?</b></dt>
								<dd><?php echo $meta['flag']; ?></dd>
							</dl>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style> 
<style>
	.users-list>li img {
	    border-radius: 50%;
	    height: 67px;
	    width: 67px;
	    object-fit: cover;
	}
	.users-list>li {
		width: 33.33% !important
	}
	.truncate {
		-webkit-line-clamp:1 !important;
	}
</style>
