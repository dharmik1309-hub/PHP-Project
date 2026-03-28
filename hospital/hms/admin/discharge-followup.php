<?php
session_start();
error_reporting(0);
include('include/config.php');
include_once(__DIR__ . '/../include/discharge-followup-schema.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else {

if (isset($_GET['deactivate'])) {
    $did = (int)$_GET['deactivate'];
    if ($did > 0) {
        mysqli_query($con, "UPDATE discharge_followup SET is_active=0 WHERE id='$did' LIMIT 1");
        $_SESSION['msg'] = 'Follow-up row deactivated.';
    }
    header('Location: discharge-followup.php');
    exit;
}

if (isset($_POST['add_discharge'])) {
    $pname = mysqli_real_escape_string($con, trim($_POST['patient_name']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $phone = mysqli_real_escape_string($con, trim($_POST['phone']));
    $dd = mysqli_real_escape_string($con, trim($_POST['discharge_date']));
    $notes = mysqli_real_escape_string($con, trim($_POST['notes']));
    if ($pname !== '' && $dd !== '') {
        mysqli_query($con, "INSERT INTO discharge_followup (patient_name, email, phone, discharge_date, notes, is_active)
            VALUES ('$pname','$email','$phone','$dd','$notes',1)");
        $_SESSION['msg'] = 'Discharge recorded. Automated follow-ups will run on days 1, 3, and 7 if the daily job is scheduled.';
    } else {
        $_SESSION['msg'] = 'Patient name and discharge date are required.';
    }
    header('Location: discharge-followup.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Post-discharge follow-up</title>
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
<?php include('include/sidebar.php'); ?>
<div class="app-content">
<?php include('include/header.php'); ?>
<div class="main-content">
<div class="wrap-content container" id="container">
<section id="page-title">
    <div class="row">
        <div class="col-sm-8">
            <h1 class="mainTitle">Post-discharge follow-up (Day 1, 3, 7)</h1>
        </div>
        <ol class="breadcrumb">
            <li><span>Admin</span></li>
            <li class="active"><span>Discharge follow-up</span></li>
        </ol>
    </div>
</section>

<div class="container-fluid container-fullw bg-white">
    <p class="text-danger"><?php echo htmlentities($_SESSION['msg'] ?? ''); $_SESSION['msg'] = ''; ?></p>
    <p class="text-muted">Schedule the script <code>hms/reminders/send-discharge-followups.php</code> to run <strong>once per day</strong>. Configure email and WhatsApp in <code>hms/include/reminder-config.php</code>.</p>

    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-white">
                <div class="panel-heading"><h5 class="panel-title">Register discharge</h5></div>
                <div class="panel-body">
                    <form method="post">
                        <div class="form-group">
                            <label>Patient name</label>
                            <input type="text" name="patient_name" class="form-control" required placeholder="Full name">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="For day 1/3/7 messages">
                        </div>
                        <div class="form-group">
                            <label>Phone (WhatsApp)</label>
                            <input type="text" name="phone" class="form-control" placeholder="Country code + number">
                            </div>
                        <div class="form-group">
                            <label>Discharge date</label>
                            <input type="date" name="discharge_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" name="add_discharge" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-white">
                <div class="panel-heading"><h5 class="panel-title">Active discharges</h5></div>
                <div class="panel-body table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Discharge</th>
                                <th>Sent</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
<?php
$list = mysqli_query($con, "SELECT f.* FROM discharge_followup f WHERE f.is_active=1 ORDER BY f.discharge_date DESC, f.id DESC");
while ($r = mysqli_fetch_assoc($list)) {
    $fid = (int)$r['id'];
    $logq = mysqli_query($con, "SELECT day_number, channel FROM discharge_followup_log WHERE followup_id='$fid' AND sent_status='sent' ORDER BY day_number, channel");
    $bits = array();
    while ($lg = mysqli_fetch_assoc($logq)) {
        $bits[] = 'D' . $lg['day_number'] . ' ' . $lg['channel'];
    }
    $sentStr = $bits ? implode(', ', $bits) : '—';
?>
                            <tr>
                                <td><?php echo htmlentities($r['patient_name']); ?></td>
                                <td><?php echo htmlentities($r['discharge_date']); ?></td>
                                <td><small><?php echo htmlentities($sentStr); ?></small></td>
                                <td><a href="discharge-followup.php?deactivate=<?php echo $fid; ?>" class="btn btn-o btn-xs btn-primary" onclick="return confirm('Stop future messages for this discharge?');">Stop</a></td>
                            </tr>
<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<?php include('include/footer.php'); ?>
<?php include('include/setting.php'); ?>
</div>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/js/main.js"></script>
<script>jQuery(document).ready(function(){ Main.init(); });</script>
</body>
</html>
<?php } ?>
