<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);
include_once(__DIR__ . '/../include/config.php');
include_once(__DIR__ . '/../include/ensure_face_column.php');

if ((isset($_SESSION['login']) ? strlen($_SESSION['login']) : 0) === 0 || empty($_SESSION['id'])) {
    echo json_encode(array('ok' => false, 'message' => 'Not logged in'));
    exit;
}

$descriptorJson = isset($_POST['descriptor']) ? $_POST['descriptor'] : '';
$descriptor = json_decode($descriptorJson, true);
if (!is_array($descriptor) || count($descriptor) !== 128) {
    echo json_encode(array('ok' => false, 'message' => 'Invalid face data'));
    exit;
}

$uid = (int)$_SESSION['id'];
$jsonEsc = mysqli_real_escape_string($con, json_encode(array_map('floatval', $descriptor)));
$ok = mysqli_query($con, "UPDATE users SET face_descriptor='$jsonEsc' WHERE id='$uid' LIMIT 1");
if ($ok) {
    echo json_encode(array('ok' => true, 'message' => 'Face registered successfully'));
} else {
    echo json_encode(array('ok' => false, 'message' => 'Could not save'));
}
