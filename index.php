<?php
session_start();
if(isset($_SESSION['user_session'])){
	header("Location: welcome.php?page=inbox");
}
?>
<!doctype html>
<html lang="en">
  <head>
  	<title>Admin Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="canonical" href="https://tgn24.com/">
    <meta property="og:site_name" content="DYSIN">
    <meta property="og:title" content="DYSIN :  Latest online bangla news">
    <meta property="og:description" content="DYSIN, Crime, Entertainment, , Business, Politics, Education, Career, Opinion, Lifestyle, Photo, Video, Travel, National, World">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://tgn24.com/">
    <meta property="og:url" content="https://tgn24.com/">
    <link rel="shortcut icon" href="https://tgn24.com/tucal/uploads/dysin_logo.gif">

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="login_js/style.css">
    <script src="login_js/bootstrap.min.js"></script>
    <script src="login_js/jquery.min.js"></script>
    <script type="text/javascript" src="script/validation.min.js"></script>
    <script type="text/javascript" src="script/login.js"></script>
	</head>
	<body style="background-image: URL(uploads/login_bg.jpg)">
	<section class="ftco-section" style="border:0px solid #000">
        <div class="container">
			<div class="row justify-content-center">
				<div class="col-md-7 col-lg-5" >
					<div class="wrap"  style="border:0px solid #000; border-radius:10px">
						<!--<div class="img text-center" style="background-image: url(login_js/login_bg.gif);"></div>-->
						<div class="login-wrap p-4 p-md-5">
			      	<div class="d-flex">
			      		<div class="w-100">
			      			<h3 class="mb-4">Sign In</h3>
			      		</div>
			      		<!--
						<div class="w-100">
							<p class="social-media d-flex justify-content-end">
								<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a>
								<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a>
							</p>
						</div>
						-->
			      	</div>
					<form class="signin-form" method="post" id="login-form">
					<div id="error"></div>
			      		<div class="form-group mt-3">
			      			<input type="email" class="form-control" name="user_email" id="user_email" required>
			      		</div>
    		            <div class="form-group">
    		              <input id="password-field" type="password" class="form-control" name="password" id="password" required>
    		              <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
    		            </div>
    		            <div class="form-group">
    		            	<button type="submit" class="form-control btn btn-primary rounded submit px-3" name="login_button" id="login_button">Sign In</button>
    		            </div>
		            <div class="form-group d-md-flex">
		            	<div class="w-50 text-left">
			            	<label class="checkbox-wrap checkbox-primary mb-0">Remember Me
							    <input type="checkbox" checked><span class="checkmark"></span>
							</label>
						</div>
						<div class="w-50 text-md-right">
							<a href="#">Forgot Password</a>
						</div>
		            </div>
		          </form>
		          <p class="text-center">Not a member? <a data-toggle="tab" href="#">Sign Up</a></p>
		        </div>
		      </div>
				</div>
			</div>
		</div>
    
    <script src="login_js/popper.js"></script>
    <script src="login_js/main.js"></script>
		<?php include('footer.php');?>