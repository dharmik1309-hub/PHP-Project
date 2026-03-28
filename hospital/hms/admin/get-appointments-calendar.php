<?php
session_start();
error_reporting(0);
include('include/config.php');

header('Content-Type: application/json');

if(strlen($_SESSION['id']==0)) {
    echo json_encode(array());
    exit;
}

$events = array();
$sql = mysqli_query($con, "SELECT a.*, d.doctorName, u.fullName
    FROM appointment a
    JOIN doctors d ON d.id = a.doctorId
    JOIN users u ON u.id = a.userId
    ORDER BY a.appointmentDate, a.appointmentTime");

while ($row = mysqli_fetch_assoc($sql)) {
    $startTs = strtotime($row['appointmentDate'] . ' ' . $row['appointmentTime']);
    if (!$startTs) {
        continue;
    }

    $u  = isset($row['userStatus']) ? (int)$row['userStatus'] : 1;
    $d  = isset($row['doctorStatus']) ? (int)$row['doctorStatus'] : 1;
    $us = array_key_exists('userstat', $row) && $row['userstat'] !== null && $row['userstat'] !== '' ? (int)$row['userstat'] : 1;
    $ds = array_key_exists('doctorstat', $row) && $row['doctorstat'] !== null && $row['doctorstat'] !== '' ? (int)$row['doctorstat'] : 1;

    $isCanceled = ($u === 0 || $d === 0);
    $isPending  = ($u === 1 && $d === 1 && $us === 1 && $ds === 1);
    $isDone     = ($us === 1 && $ds === 0);
    $editable   = $isPending;

    $title = $row['doctorName'] . ' - ' . $row['fullName'];
    if ($isCanceled) {
        $title .= ' (Canceled)';
    } elseif ($isDone) {
        $title .= ' (Done)';
    } elseif (!$isPending) {
        $title .= ' (Not movable)';
    }

    $events[] = array(
        'id' => $row['id'],
        'title' => $title,
        'start' => date('c', $startTs),
        'editable' => $editable,
        'backgroundColor' => $isCanceled ? '#dc3545' : ($isDone ? '#28a745' : '#3788d8'),
        'borderColor' => $isCanceled ? '#dc3545' : ($isDone ? '#28a745' : '#3788d8'),
        'extendedProps' => array(
            'isDone' => $isDone,
            'isCanceled' => $isCanceled,
            'userId' => (int)$row['userId'],
            'patientUrl' => 'view-user-appointments.php?uid=' . (int)$row['userId']
        )
    );
}

echo json_encode($events);
