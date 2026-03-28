<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User | Register face for login</title>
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
    <style>
        #faceVideo { max-width: 100%; border-radius: 8px; background: #111; }
        #faceStatus { margin-top: 10px; font-size: 13px; color: #555; }
    </style>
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
                            <h1 class="mainTitle">Register face (password-less login)</h1>
                        </div>
                        <ol class="breadcrumb">
                            <li><span>User</span></li>
                            <li class="active"><span>Register face</span></li>
                        </ol>
                    </div>
                </section>
                <div class="container-fluid container-fullw bg-white">
                    <div class="row">
                        <div class="col-lg-8 col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading"><h5 class="panel-title">Webcam enrollment</h5></div>
                                <div class="panel-body">
                                    <p class="text-muted">We store a numeric face template (not a photo on the server). After this, you can log in with email + face on the login page.</p>
                                    <p><strong>Allow camera</strong> when the browser asks.</p>
                                    <video id="faceVideo" autoplay playsinline muted width="480" height="360"></video>
                                    <div id="faceStatus"></div>
                                    <div class="margin-top-15">
                                        <button type="button" class="btn btn-primary" id="btnLoadModels">1. Load models</button>
                                        <button type="button" class="btn btn-primary" id="btnStartCam" disabled>2. Start camera</button>
                                        <button type="button" class="btn btn-success" id="btnSaveFace" disabled>3. Save my face</button>
                                    </div>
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
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@1.7.4/dist/tf.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script src="assets/js/face-client.js"></script>
<script>
jQuery(document).ready(function() { Main.init(); });

var faceVideo = document.getElementById('faceVideo');
var faceStatus = document.getElementById('faceStatus');
var enrollUrl = new URL('api/face-enroll.php', window.location.href).href;

document.getElementById('btnLoadModels').addEventListener('click', async function () {
    this.disabled = true;
    try {
        await FaceAuth.loadModels(faceStatus);
        document.getElementById('btnStartCam').disabled = false;
    } catch (e) {
        faceStatus.textContent = 'Error: ' + (e.message || e);
        this.disabled = false;
    }
});

document.getElementById('btnStartCam').addEventListener('click', async function () {
    try {
        await FaceAuth.startCamera(faceVideo);
        document.getElementById('btnSaveFace').disabled = false;
        faceStatus.textContent = 'Camera on. Look at the camera, then click Save my face.';
    } catch (e) {
        faceStatus.textContent = 'Camera error: ' + (e.message || e);
    }
});

document.getElementById('btnSaveFace').addEventListener('click', async function () {
    faceStatus.textContent = 'Scanning…';
    try {
        var desc = await FaceAuth.captureDescriptor(faceVideo);
        if (!desc) {
            faceStatus.textContent = 'No face detected. Adjust lighting and position.';
            return;
        }
        var body = new URLSearchParams();
        body.set('descriptor', JSON.stringify(desc));
        var res = await fetch(enrollUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString(),
            credentials: 'same-origin'
        });
        var data = await res.json();
        if (data.ok) {
            faceStatus.textContent = data.message || 'Saved.';
            alert(data.message || 'Face registered. You can use Face login now.');
        } else {
            faceStatus.textContent = data.message || 'Save failed';
        }
    } catch (e) {
        faceStatus.textContent = 'Error: ' + (e.message || e);
    }
});
</script>
</body>
</html>
