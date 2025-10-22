<?php 
include('config/db_connect.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM category where catId =".$_GET['id']);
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
								<dt><b class="border-bottom border-primary">Cat Name</b></dt>
								<dd><?php echo ucwords($meta['catName']) ?></dd>
								<!--
								<dt><b class="border-bottom border-primary">Company Code</b></dt>
								<dd><?php echo $meta['Company_Code']; ?></dd>
								-->
							</dl>
						</div>
						<div class="col-md-6">
							<dl>
								<dt><b class="border-bottom border-primary">Priority</b></dt>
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
