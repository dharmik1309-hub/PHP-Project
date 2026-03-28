<?php
ob_start(); // Start output buffering
session_start();
// error_reporting(0); // DISABLE THIS while debugging!
ini_set('display_errors', 1); 
error_reporting(E_ALL);
include("include/config.php");

if(isset($_POST['submit']))
{
$rname=$_POST['username'];  
$rpassword=$_POST['password']; // since your DB uses plain password (1234)

$ret=mysqli_query($con,"SELECT * FROM receptionist WHERE email='$rname' and password='$rpassword'");
$num=mysqli_fetch_array($ret);

if($num > 0) {
    $_SESSION['receptionist_login'] = $num['email'];
    $_SESSION['receptionistid'] = $num['id'];

    // ... your SQL logging query ...

    // Go UP out of 'vendor', then INTO 'receptionist'
    header("Location: ../receptionist/dashboard.php");
    exit(); 
}
else
{
// Log failure
$_SESSION['receptionist_login']=$rname; 
$uip=$_SERVER['REMOTE_ADDR'];
$status=0;

mysqli_query($con,"INSERT INTO receptionistlog(username,userip,status) 
VALUES('$rname','$uip','$status')");

$_SESSION['errmsg']="Invalid email or password";
header("location:receptionist-login.php");
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Receptionist Login</title>

    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="login">
<div class="row">
    <div class="main-login col-md-4 col-md-offset-4">
        
        <div class="logo margin-top-30">
            <a href="../index.php">
                <h2>DOCMED | Receptionist Login</h2>
            </a>
        </div>

        <div class="box-login">
            <form class="form-login" method="post">
                <fieldset>

                    <legend>Receptionist Sign in</legend>

                    <p>
                        Enter your credentials<br />
                        <span style="color:red;">
                            <?php echo $_SESSION['errmsg']; ?>
                            <?php echo $_SESSION['errmsg']="";?>
                        </span>
                    </p>

                    <div class="form-group">
                        <input type="text" class="form-control" name="username" placeholder="Email" required>
                    </div>

                    <div class="form-group">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary pull-right" name="submit">
                            Login <i class="fa fa-arrow-circle-right"></i>
                        </button>
                    </div>

                </fieldset>
            </form>

            <div class="copyright">
                <span class="text-bold text-uppercase">Hospital Management System</span>
            </div>

        </div>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>

</body>
</html>