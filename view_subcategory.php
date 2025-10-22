<?php 
include('config/db.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM subcategory where subcatId =".$_GET['id']);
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
								<dt><b class="border-bottom border-primary">SubCat Name</b></dt>
								<dd><?php echo ucwords($meta['subcatName']) ?></dd>
								<dt><b class="border-bottom border-primary">Company Code</b></dt>
								<dd><?php echo $meta['Company_Code']; ?></dd>
							</dl>
						</div>
						<div class="col-md-6">
							<dl>
								<dt><b class="border-bottom border-primary">Cat Name</b></dt>
								<dd><?php echo $meta['catName']; ?></dd>
							</dl>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
</div>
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
