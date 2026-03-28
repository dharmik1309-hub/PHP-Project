<?php
if (!isset($con)) {
    return;
}
mysqli_query($con, "CREATE TABLE IF NOT EXISTS discharge_followup (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(200) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(32) DEFAULT NULL,
    discharge_date DATE NOT NULL,
    notes VARCHAR(500) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_discharge_date (discharge_date),
    KEY idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

mysqli_query($con, "CREATE TABLE IF NOT EXISTS discharge_followup_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    followup_id INT NOT NULL,
    day_number TINYINT NOT NULL,
    channel VARCHAR(20) NOT NULL,
    sent_status VARCHAR(20) NOT NULL,
    error_message VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_follow_day_channel (followup_id, day_number, channel),
    KEY idx_followup (followup_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
