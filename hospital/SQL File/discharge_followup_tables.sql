-- Optional: tables are also created automatically by PHP (discharge-followup-schema.php).
-- Use this in phpMyAdmin if you prefer manual setup.

CREATE TABLE IF NOT EXISTS `discharge_followup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(200) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `discharge_date` date NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_discharge_date` (`discharge_date`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `discharge_followup_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `followup_id` int(11) NOT NULL,
  `day_number` tinyint(4) NOT NULL,
  `channel` varchar(20) NOT NULL,
  `sent_status` varchar(20) NOT NULL,
  `error_message` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_follow_day_channel` (`followup_id`,`day_number`,`channel`),
  KEY `idx_followup` (`followup_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
