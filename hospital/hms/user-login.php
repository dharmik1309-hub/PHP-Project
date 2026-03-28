<?php
session_start();
error_reporting(0);
include("include/config.php");
if(isset($_POST['submit']))
{
$puname=$_POST['username'];	
$ppwd=md5($_POST['password']);
$ret=mysqli_query($con,"SELECT * FROM users WHERE email='$puname' and password='$ppwd'");
$num=mysqli_fetch_array($ret);
if($num>0)
{
$_SESSION['login']=$_POST['username'];
$_SESSION['id']=$num['id'];
$pid=$num['id'];
$host=$_SERVER['HTTP_HOST'];
$uip=$_SERVER['REMOTE_ADDR'];
$status=1;
// For stroing log if user login successfull
$log=mysqli_query($con,"insert into userlog(uid,username,userip,status) values('$pid','$puname','$uip','$status')");
header("location:dashboard.php");
}
else
{
// For stroing log if user login unsuccessfull
$_SESSION['login']=$_POST['username'];	
$uip=$_SERVER['REMOTE_ADDR'];
$status=0;
mysqli_query($con,"insert into userlog(username,userip,status) values('$puname','$uip','$status')");
$_SESSION['errmsg']="Invalid username or password";

header("location:user-login.php");
}
}
?>


<!DOCTYPE html>
<html lang="en">
	<head>
		<title>User-Login</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
	</head>
	<body class="login">
		<div class="row">
			<div class="main-login col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
				<div class="logo margin-top-30">
				<a href="../index.php"><h2>DOCMED | Patient Login</h2></a>
				</div>

				<div class="box-login">
					<form class="form-login" method="post">
						<fieldset>
							<legend>
								Sign in to your account
							</legend>
							<p>
								Please enter your name and password to log in.<br />
								<span style="color:red;"><?php echo $_SESSION['errmsg']; ?><?php echo $_SESSION['errmsg']="";?></span>
							</p>
							<div class="form-group">
								<span class="input-icon">
									<input type="text" class="form-control" name="username" placeholder="Username">
									<i class="fa fa-user"></i> </span>
							</div>
							<div class="form-group form-actions">
								<span class="input-icon">
									<input type="password" class="form-control password" name="password" placeholder="Password">
									<i class="fa fa-lock"></i>
									 </span><a href="forgot-password.php">
									Forgot Password ?
								</a>
							</div>
							<div class="form-actions">
								
								<button type="submit" class="btn btn-primary pull-right" name="submit">
									Login <i class="fa fa-arrow-circle-right"></i>
								</button>
							</div>
							<div class="new-account">
								Don't have an account yet?
								<a href="registration.php">
									Create an account
								</a>
							</div>
						</fieldset>
					</form>

					<hr style="border-color:#ddd;margin:24px 0;" />
					<div class="box-login" style="padding-top:0;">
						<fieldset>
							<legend>Login with face (webcam)</legend>
							<p class="text-muted" style="font-size:13px;">
								Enter your <strong>email</strong>, allow the camera, then verify. No password.
								You must <strong>register your face once</strong> after a normal login: Dashboard → <strong>Register face login</strong>.
							</p>
							<div class="form-group">
								<input type="email" class="form-control" id="faceEmail" placeholder="Your registered email" autocomplete="username">
							</div>
							<div class="form-group" style="text-align:center;">
								<video id="faceVideo" autoplay playsinline muted width="320" height="240" style="display:none;max-width:100%;border-radius:8px;background:#111;"></video>
							</div>
							<p id="faceLoginStatus" style="font-size:13px;color:#555;min-height:1.2em;"></p>
							<div class="form-actions">
								<button type="button" class="btn btn-o btn-primary" id="btnFacePrepare">Prepare camera</button>
								<button type="button" class="btn btn-primary" id="btnFaceLogin" disabled>Login with face</button>
							</div>
						</fieldset>
					</div>

					<div class="copyright">
						</span><span class="text-bold text-uppercase"> Hospital Management System</span>.
					</div>
			
				</div>

			</div>
		</div>
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<script src="vendor/jquery-validation/jquery.validate.min.js"></script>
	
		<script src="assets/js/main.js"></script>

		<script src="assets/js/login.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@1.7.4/dist/tf.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
		<script src="assets/js/face-client.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				Login.init();
			});

			(function() {
				var faceVideo = document.getElementById('faceVideo');
				var faceStatus = document.getElementById('faceLoginStatus');
				var verifyUrl = new URL('api/face-login-verify.php', window.location.href).href;
				var camStarted = false;

				document.getElementById('btnFacePrepare').addEventListener('click', async function () {
					this.disabled = true;
					faceStatus.textContent = '';
					try {
						await FaceAuth.loadModels(faceStatus);
						await FaceAuth.startCamera(faceVideo);
						faceVideo.style.display = 'inline-block';
						camStarted = true;
						faceStatus.textContent = 'Camera ready. Position your face, then click Login with face.';
						document.getElementById('btnFaceLogin').disabled = false;
					} catch (e) {
						faceStatus.textContent = (e && e.message) ? e.message : String(e);
						this.disabled = false;
					}
				});

				document.getElementById('btnFaceLogin').addEventListener('click', async function () {
					var email = (document.getElementById('faceEmail').value || '').trim();
					if (!email) {
						alert('Enter your email first.');
						return;
					}
					if (!camStarted) {
						alert('Click Prepare camera first.');
						return;
					}
					faceStatus.textContent = 'Verifying face…';
					try {
						var desc = await FaceAuth.captureDescriptor(faceVideo);
						if (!desc) {
							faceStatus.textContent = 'No face detected. Try again.';
							return;
						}
						var body = new URLSearchParams();
						body.set('email', email);
						body.set('descriptor', JSON.stringify(desc));
						var res = await fetch(verifyUrl, {
							method: 'POST',
							headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
							body: body.toString(),
							credentials: 'include'
						});
						var text = await res.text();
						var data;
						try {
							data = JSON.parse(text);
						} catch (err) {
							faceStatus.textContent = 'Server error.';
							console.error(text);
							return;
						}
						if (data.ok && data.redirect) {
							window.location.href = data.redirect;
						} else {
							faceStatus.textContent = data.message || 'Login failed';
						}
					} catch (e) {
						faceStatus.textContent = (e && e.message) ? e.message : String(e);
					}
				});
			})();
		</script>

	</body>
	<!-- end: BODY -->
</html>