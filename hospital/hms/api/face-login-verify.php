<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);
include_once(__DIR__ . '/../include/config.php');
include_once(__DIR__ . '/../include/ensure_face_column.php');

function face_descriptor_distance($a, $b) {
    if (!is_array($a) || !is_array($b) || count($a) !== 128 || count($b) !== 128) {
        return null;
    }
    $sum = 0.0;
    for ($i = 0; $i < 128; $i++) {
        $d = (float)$a[$i] - (float)$b[$i];
        $sum += $d * $d;
    }
    return sqrt($sum);
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$descriptorJson = isset($_POST['descriptor']) ? $_POST['descriptor'] : '';

if ($email === '' || $descriptorJson === '') {
    echo json_encode(array('ok' => false, 'message' => 'Email and face data required'));
    exit;
}

$emailEsc = mysqli_real_escape_string($con, $email);
$descriptor = json_decode($descriptorJson, true);
if (!is_array($descriptor) || count($descriptor) !== 128) {
    echo json_encode(array('ok' => false, 'message' => 'Invalid face data'));
    exit;
}

$q = mysqli_query($con, "SELECT id, email, password, face_descriptor FROM users WHERE email='$emailEsc' LIMIT 1");
$row = mysqli_fetch_assoc($q);
if (!$row) {
    echo json_encode(array('ok' => false, 'message' => 'No account for this email'));
    exit;
}
if (empty($row['face_descriptor'])) {
    echo json_encode(array('ok' => false, 'message' => 'Face not registered. Log in with password once, then use Register face in Dashboard.'));
    exit;
}

$stored = json_decode($row['face_descriptor'], true);
$distance = face_descriptor_distance($stored, $descriptor);
if ($distance === null) {
    echo json_encode(array('ok' => false, 'message' => 'Stored face data is invalid'));
    exit;
}

$threshold = 0.52;
if ($distance > $threshold) {
    echo json_encode(array('ok' => false, 'message' => 'Face does not match. Try again with better lighting or re-register your face.'));
    $uip = mysqli_real_escape_string($con, $_SERVER['REMOTE_ADDR']);
    mysqli_query($con, "INSERT INTO userlog(username,userip,status) VALUES('$emailEsc','$uip',0)");
    exit;
}

$_SESSION['login'] = $row['email'];
$_SESSION['id'] = $row['id'];
$pid = (int)$row['id'];
$puname = mysqli_real_escape_string($con, $row['email']);
$uip = mysqli_real_escape_string($con, $_SERVER['REMOTE_ADDR']);
mysqli_query($con, "INSERT INTO userlog(uid,username,userip,status) VALUES('$pid','$puname','$uip',1)");

echo json_encode(array('ok' => true, 'redirect' => 'dashboard.php'));
