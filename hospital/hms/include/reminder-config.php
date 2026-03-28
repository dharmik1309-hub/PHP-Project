<?php
/**
 * Reminder configuration.
 * Update these values for production SMTP/SMS integration.
 */
return array(
    'hospital_name' => 'DOCMED',
    'from_email' => 'no-reply@docmed.local',
    'email_enabled' => true,
    'sms_enabled' => false,
    'sms_api_url' => '',
    'sms_api_key' => '',
    'sms_sender' => 'DOCMED',
    'reminder_window_hours' => 24,
    /* Post-discharge WhatsApp: POST to your provider (Twilio, Meta Cloud API, etc.) */
    'whatsapp_enabled' => false,
    'whatsapp_api_url' => '',
    'whatsapp_api_key' => ''
);
