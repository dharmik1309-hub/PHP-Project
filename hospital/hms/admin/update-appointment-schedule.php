<?php
session_start();
error_reporting(0);
include('include/config.php');

header('Content-Type: application/json');

if(strlen($_SESSION['id']==0)) {
    echo json_encode(array('success' => false, 'message' => 'Unauthorized'));
    exit;
}

$appointmentId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$start = isset($_POST['start']) ? $_POST['start'] : '';

if ($appointmentId <= 0 || empty($start)) {
    echo json_encode(array('success' => false, 'message' => 'Invalid request data'));
    exit;
}

$checkQuery = mysqli_query($con, "SELECT * FROM appointment WHERE id = '$appointmentId' LIMIT 1");
$appointment = mysqli_fetch_assoc($checkQuery);

if (!$appointment) {
    echo json_encode(array('success' => false, 'message' => 'Appointment not found'));
    exit;
}

$u  = isset($appointment['userStatus']) ? (int)$appointment['userStatus'] : 1;
$d  = isset($appointment['doctorStatus']) ? (int)$appointment['doctorStatus'] : 1;
$us = array_key_exists('userstat', $appointment) && $appointment['userstat'] !== null && $appointment['userstat'] !== '' ? (int)$appointment['userstat'] : 1;
$ds = array_key_exists('doctorstat', $appointment) && $appointment['doctorstat'] !== null && $appointment['doctorstat'] !== '' ? (int)$appointment['doctorstat'] : 1;

$isCanceled = ($u === 0 || $d === 0);
$isPending  = ($u === 1 && $d === 1 && $us === 1 && $ds === 1);

if (!$isPending || $isCanceled) {
    echo json_encode(array('success' => false, 'message' => 'Only pending appointments can be rescheduled (not Done or Canceled).'));
    exit;
}

$timestamp = strtotime($start);
if (!$timestamp) {
    echo json_encode(array('success' => false, 'message' => 'Invalid date/time'));
    exit;
}

$newDate = date('Y-m-d', $timestamp);
$newTime = date('h:i A', $timestamp);

$update = mysqli_query($con, "UPDATE appointment SET appointmentDate='$newDate', appointmentTime='$newTime' WHERE id='$appointmentId'");

if (!$update) {
    echo json_encode(array('success' => false, 'message' => 'Database update failed'));
    exit;
}

echo json_encode(array('success' => true, 'message' => 'Appointment rescheduled successfully'));
