<?php
// Interconnect e-mail settings for Gmail.
// Change the 3 lines marked  <<< CHANGE ME  and save. Nothing else is needed.
// Put this file in:  C:\xampp\htdocs\interconnect\api\   (the file name must be exactly config.local.php)

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');

define('SMTP_USER', 'zerussasseltitus@gmail.com');   // <<< CHANGE ME: your Gmail address
define('SMTP_PASS', 'iyww bavv upuv oxlp');      // <<< CHANGE ME: the 16-character App password (NOT your normal password)
define('MAIL_FROM', 'zerussasseltitus@gmail.com');   // <<< CHANGE ME: the same Gmail address

define('MAIL_FROM_NAME', 'Interconnect');
define('APP_URL', 'http://localhost/Interconnect');
define('RESET_DEV_MODE', false); // Real mode: never show test verification links or test OTP codes on screen

// Real SMS OTP provider (choose ONE and fill in your real API credentials):
// Option 1: Africa's Talking (works in Ethiopia)
define('SMS_DRIVER', 'africastalking');
define('AT_USERNAME', ''); // <<< Paste your Africa's Talking username
define('AT_API_KEY', '');  // <<< Paste your Africa's Talking API key
define('AT_SENDER', '');   // optional approved sender ID
define('AT_SANDBOX', false);

// Option 2: Twilio (uncomment these and comment out Option 1 above)
// define('SMS_DRIVER', 'twilio');
// define('TWILIO_SID', '');
// define('TWILIO_TOKEN', '');
// define('TWILIO_FROM', '');

// Option 3: AfroMessage / Custom HTTP SMS API (uncomment these and comment out Option 1 above)
// define('SMS_DRIVER', 'http');
// define('SMS_HTTP_URL', 'https://api.afromessage.com/api/send');
// define('SMS_HTTP_METHOD', 'POST');
// define('SMS_HTTP_FORMAT', 'json');
// define('SMS_HTTP_HEADERS', "Authorization: Bearer YOUR_AFROMESSAGE_TOKEN");
// define('SMS_HTTP_BODY', '{"to":"{to}","message":"{message}"}');
define('CHAPA_PUBLIC_KEY', 'CHAPA_TEST_PUB_QQ-jH5XFuWBKj35LLYMOVXIi1HJv24aNo_RF9MO2');
define('CHAPA_SECRET_KEY', 'CHAPA_TEST_PRIV_8zb_hwEly15bjYWrK4rwCeJFpAgKfHJD3w_fxOXB');