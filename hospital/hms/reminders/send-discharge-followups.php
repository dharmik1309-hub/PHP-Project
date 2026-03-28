<?php
/**
 * Post-discharge follow-up: email + WhatsApp on calendar days 1, 3, 7 after discharge_date.
 * Run daily via cron / Task Scheduler:
 *   php hms/reminders/send-discharge-followups.php
 */
date_default_timezone_set('Asia/Kolkata');
include_once(__DIR__ . '/../include/config.php');
include_once(__DIR__ . '/../include/discharge-followup-schema.php');

$cfg = include(__DIR__ . '/../include/reminder-config.php');

function followup_sent($con, $followupId, $dayNum, $channel) {
    $followupId = (int)$followupId;
    $dayNum = (int)$dayNum;
    $channel = mysqli_real_escape_string($con, $channel);
    $q = mysqli_query($con, "SELECT id FROM discharge_followup_log WHERE followup_id='$followupId' AND day_number='$dayNum' AND channel='$channel' AND sent_status='sent' LIMIT 1");
    return $q && mysqli_num_rows($q) > 0;
}

function followup_log_sent($con, $followupId, $dayNum, $channel) {
    $followupId = (int)$followupId;
    $dayNum = (int)$dayNum;
    $channel = mysqli_real_escape_string($con, $channel);
    mysqli_query($con, "INSERT IGNORE INTO discharge_followup_log (followup_id, day_number, channel, sent_status, error_message)
        VALUES ('$followupId','$dayNum','$channel','sent',NULL)");
}

function send_whatsapp_http($cfg, $phone, $message) {
    if (empty($cfg['whatsapp_enabled'])) {
        return array(false, 'WhatsApp disabled in reminder-config.php');
    }
    if (empty($cfg['whatsapp_api_url'])) {
        return array(false, 'whatsapp_api_url not set');
    }
    $fields = array(
        'to' => preg_replace('/[^0-9+]/', '', $phone),
        'message' => $message
    );
    if (!empty($cfg['whatsapp_api_key'])) {
        $fields['api_key'] = $cfg['whatsapp_api_key'];
    }
    $payload = http_build_query($fields);
    $context = stream_context_create(array(
        'http' => array(
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $payload,
            'timeout' => 20
        )
    ));
    $response = @file_get_contents($cfg['whatsapp_api_url'], false, $context);
    if ($response === false) {
        return array(false, 'WhatsApp HTTP request failed');
    }
    return array(true, null);
}

function followup_messages($cfg, $name, $dayNum) {
    $h = isset($cfg['hospital_name']) ? $cfg['hospital_name'] : 'Hospital';
    if ($dayNum === 1) {
        $sub = "$h — Day 1 post-discharge check-in";
        $body = "Dear " . $name . ",\n\n"
            . "We hope you are recovering comfortably after your recent discharge.\n"
            . "Please follow your discharge instructions, take medications as prescribed, and rest.\n"
            . "If you develop fever, severe pain, breathing difficulty, or other worrying symptoms, contact us or visit emergency care.\n\n"
            . "Kind regards,\n" . $h;
    } elseif ($dayNum === 3) {
        $sub = "$h — Day 3 recovery check-in";
        $body = "Dear " . $name . ",\n\n"
            . "This is a quick check-in 3 days after your discharge.\n"
            . "How is your recovery progressing? Continue prescribed care and stay hydrated.\n"
            . "Reach out if symptoms worsen or you have questions about medications.\n\n"
            . "Kind regards,\n" . $h;
    } else {
        $sub = "$h — 1-week post-discharge follow-up";
        $body = "Dear " . $name . ",\n\n"
            . "It has been one week since your discharge. If you still need a review or have ongoing concerns, please book a follow-up visit.\n"
            . "We wish you a full recovery.\n\n"
            . "Kind regards,\n" . $h;
    }
    $wa = preg_replace('/\s+/', ' ', str_replace("\n", ' ', $body));
    if (strlen($wa) > 350) {
        $wa = substr($wa, 0, 347) . '...';
    }
    return array($sub, $body, $wa);
}

$today = new DateTime('today');
$todayStr = $today->format('Y-m-d');

$sql = mysqli_query($con, "SELECT * FROM discharge_followup WHERE is_active = 1");
if (!$sql) {
    echo "discharge_followup query failed.\n";
    exit(1);
}

$days = array(1, 3, 7);
$fromEmail = !empty($cfg['from_email']) ? $cfg['from_email'] : 'no-reply@localhost';

while ($row = mysqli_fetch_assoc($sql)) {
    $base = DateTime::createFromFormat('Y-m-d', $row['discharge_date']);
    if (!$base) {
        continue;
    }

    foreach ($days as $d) {
        $target = clone $base;
        $target->modify('+' . $d . ' days');
        if ($target->format('Y-m-d') !== $todayStr) {
            continue;
        }

        list($subj, $emailBody, $waBody) = followup_messages($cfg, $row['patient_name'], $d);
        $fid = (int)$row['id'];

        if (!empty($row['email']) && !empty($cfg['email_enabled']) && !followup_sent($con, $fid, $d, 'email')) {
            $headers = "From: " . $fromEmail . "\r\n";
            $ok = @mail($row['email'], $subj, $emailBody, $headers);
            if ($ok) {
                followup_log_sent($con, $fid, $d, 'email');
                echo "Email day $d sent for follow-up #$fid\n";
            } else {
                echo "Email day $d failed for follow-up #$fid (will retry on next run)\n";
            }
        }

        if (!empty($row['phone']) && !empty($cfg['whatsapp_enabled']) && !followup_sent($con, $fid, $d, 'whatsapp')) {
            list($wok, $werr) = send_whatsapp_http($cfg, $row['phone'], $waBody);
            if ($wok) {
                followup_log_sent($con, $fid, $d, 'whatsapp');
                echo "WhatsApp day $d sent for follow-up #$fid\n";
            } else {
                echo "WhatsApp day $d failed for follow-up #$fid: " . ($werr ? $werr : '') . " (will retry)\n";
            }
        }
    }
}

echo "Discharge follow-up run completed ($todayStr).\n";
