<?php
session_start();
error_reporting(0);
include('include/config.php');
if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit;
}

$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;
if ($uid <= 0) {
    $_SESSION['msg'] = 'Invalid user.';
    header('location:manage-users.php');
    exit;
}

$uq = mysqli_query($con, "SELECT * FROM users WHERE id='$uid' LIMIT 1");
$user = mysqli_fetch_assoc($uq);
if (!$user) {
    $_SESSION['msg'] = 'User not found.';
    header('location:manage-users.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Patient (User) Appointments</title>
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
<body>
<div id="app">
<?php include('include/sidebar.php');?>
<div class="app-content">
<?php include('include/header.php');?>
<div class="main-content">
<div class="wrap-content container" id="container">
<section id="page-title">
    <div class="row">
        <div class="col-sm-8">
            <h1 class="mainTitle">Patient appointments</h1>
        </div>
        <ol class="breadcrumb">
            <li><span>Admin</span></li>
            <li class="active"><span>User #<?php echo htmlentities($uid); ?></span></li>
        </ol>
    </div>
</section>

<div class="container-fluid container-fullw bg-white">
    <p><a href="doctor-schedule-calendar.php" class="btn btn-primary btn-sm"><i class="fa fa-calendar"></i> Back to schedule calendar</a>
    <a href="manage-users.php" class="btn btn-o btn-primary btn-sm">Manage users</a></p>

    <div class="panel panel-white">
        <div class="panel-heading"><h5 class="panel-title">Registered user</h5></div>
        <div class="panel-body">
            <p><strong>Name:</strong> <?php echo htmlentities($user['fullName']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlentities($user['email']); ?></p>
            <p><strong>City:</strong> <?php echo htmlentities($user['city']); ?></p>
        </div>
    </div>

    <h5 class="margin-top-20">Appointments for this user</h5>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date / Time</th>
                <th>Fee</th>
            </tr>
        </thead>
        <tbody>
<?php
$aq = mysqli_query($con, "SELECT a.*, d.doctorName FROM appointment a JOIN doctors d ON d.id = a.doctorId WHERE a.userId='$uid' ORDER BY a.appointmentDate DESC, a.appointmentTime DESC");
$cnt = 1;
while ($ap = mysqli_fetch_assoc($aq)) {
?>
            <tr>
                <td><?php echo $cnt++; ?>.</td>
                <td><?php echo htmlentities($ap['doctorName']); ?></td>
                <td><?php echo htmlentities($ap['doctorSpecialization']); ?></td>
                <td><?php echo htmlentities($ap['appointmentDate']); ?> / <?php echo htmlentities($ap['appointmentTime']); ?></td>
                <td><?php echo htmlentities($ap['consultancyFees']); ?></td>
            </tr>
<?php } ?>
        </tbody>
    </table>
    <p class="text-muted">To <strong>reschedule by drag and drop</strong>, use <a href="doctor-schedule-calendar.php">Doctor Schedule Calendar</a> — that page is where the calendar UI lives.</p>
</div>
</div>
</div>
</div>
<?php include('include/footer.php');?>
<?php include('include/setting.php');?>
</div>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/modernizr/modernizr.js"></script>
<script src="assets/js/main.js"></script>
<script>jQuery(document).ready(function() { Main.init(); });</script>
</body>
</html>
