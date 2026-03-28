<?php
/**
 * Run from cron/task scheduler:
 * php hms/reminders/send-appointment-reminders.php
 */
date_default_timezone_set('Asia/Kolkata');
include_once(__DIR__ . '/../include/config.php');
$cfg = include(__DIR__ . '/../include/reminder-config.php');

mysqli_query($con, "CREATE TABLE IF NOT EXISTS appointment_reminders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    channel VARCHAR(20) NOT NULL,
    reminder_type VARCHAR(20) NOT NULL,
    sent_status VARCHAR(20) NOT NULL,
    error_message VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_appointment_channel_type (appointment_id, channel, reminder_type)
) ENGINE=InnoDB DEFAULT CHARSET=latin1");

function reminderAlreadySent($con, $appointmentId, $channel, $type) {
    $appointmentId = (int)$appointmentId;
    $channel = mysqli_real_escape_string($con, $channel);
    $type = mysqli_real_escape_string($con, $type);
    $q = mysqli_query($con, "SELECT id FROM appointment_reminders WHERE appointment_id='$appointmentId' AND channel='$channel' AND reminder_type='$type' LIMIT 1");
    return mysqli_num_rows($q) > 0;
}

function logReminder($con, $appointmentId, $channel, $type, $status, $error = null) {
    $appointmentId = (int)$appointmentId;
    $channel = mysqli_real_escape_string($con, $channel);
    $type = mysqli_real_escape_string($con, $type);
    $status = mysqli_real_escape_string($con, $status);
    $error = $error ? mysqli_real_escape_string($con, $error) : null;
    mysqli_query($con, "INSERT INTO appointment_reminders (appointment_id, channel, reminder_type, sent_status, error_message)
        VALUES ('$appointmentId','$channel','$type','$status'," . ($error ? "'$error'" : "NULL") . ")");
}

function sendSmsViaProvider($cfg, $phone, $message) {
    if (!$cfg['sms_enabled']) {
        return array(false, 'SMS is disabled in reminder-config.php');
    }
    if (empty($cfg['sms_api_url']) || empty($cfg['sms_api_key'])) {
        return array(false, 'SMS API settings missing');
    }

    $payload = http_build_query(array(
        'api_key' => $cfg['sms_api_key'],
        'sender' => $cfg['sms_sender'],
        'to' => $phone,
        'message' => $message
    ));

    $context = stream_context_create(array(
        'http' => array(
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $payload,
            'timeout' => 15
        )
    ));

    $response = @file_get_contents($cfg['sms_api_url'], false, $context);
    if ($response === false) {
        return array(false, 'SMS provider request failed');
    }
    return array(true, null);
}

$now = time();
$maxWindow = (int)$cfg['reminder_window_hours'] * 3600;

$sql = mysqli_query($con, "SELECT a.id, a.appointmentDate, a.appointmentTime, a.userStatus, a.doctorStatus, a.doctorstat,
    u.fullName, u.email, d.doctorName, d.contactno
    FROM appointment a
    JOIN users u ON u.id = a.userId
    JOIN doctors d ON d.id = a.doctorId
    WHERE a.userStatus = 1 AND a.doctorStatus = 1");

while ($row = mysqli_fetch_assoc($sql)) {
    if (isset($row['doctorstat']) && (int)$row['doctorstat'] === 0) {
        continue;
    }

    $appointmentTs = strtotime($row['appointmentDate'] . ' ' . $row['appointmentTime']);
    if (!$appointmentTs) {
        continue;
    }
    $secondsUntil = $appointmentTs - $now;
    if ($secondsUntil < 0 || $secondsUntil > $maxWindow) {
        continue;
    }

    $type = '24h';
    $humanDate = date('d M Y', $appointmentTs);
    $humanTime = date('h:i A', $appointmentTs);
    $subject = $cfg['hospital_name'] . ' Appointment Reminder';
    $body = "Dear " . $row['fullName'] . ",\n\n"
        . "This is a reminder for your upcoming appointment.\n"
        . "Doctor: " . $row['doctorName'] . "\n"
        . "Date: " . $humanDate . "\n"
        . "Time: " . $humanTime . "\n\n"
        . "Please arrive 10-15 minutes early.\n"
        . "- " . $cfg['hospital_name'];

    if ($cfg['email_enabled'] && !empty($row['email']) && !reminderAlreadySent($con, $row['id'], 'email', $type)) {
        $headers = "From: " . $cfg['from_email'] . "\r\n";
        $sent = @mail($row['email'], $subject, $body, $headers);
        if ($sent) {
            logReminder($con, $row['id'], 'email', $type, 'sent');
            echo "Email sent for appointment #" . $row['id'] . PHP_EOL;
        } else {
            logReminder($con, $row['id'], 'email', $type, 'failed', 'mail() failed');
            echo "Email failed for appointment #" . $row['id'] . PHP_EOL;
        }
    }

    if (!empty($row['contactno']) && !reminderAlreadySent($con, $row['id'], 'sms', $type)) {
        $smsMessage = "Reminder: Appointment with Dr. " . $row['doctorName'] . " on " . $humanDate . " at " . $humanTime . ".";
        list($smsSent, $smsError) = sendSmsViaProvider($cfg, $row['contactno'], $smsMessage);
        if ($smsSent) {
            logReminder($con, $row['id'], 'sms', $type, 'sent');
            echo "SMS sent for appointment #" . $row['id'] . PHP_EOL;
        } else {
            logReminder($con, $row['id'], 'sms', $type, 'failed', $smsError);
            echo "SMS failed for appointment #" . $row['id'] . " (" . $smsError . ")" . PHP_EOL;
        }
    }
}

echo "Reminder run completed." . PHP_EOL;
