<?php
// ========================================
// EMAIL CONFIGURATION FOR LASHOPPERS
// ========================================

/**
 * DEVELOPMENT MODE
 * Set to true: Email won't be sent, codes appear in console/terminal
 * Set to false: Requires valid Gmail credentials below
 */
define('EMAIL_DEV_MODE', false); // FALSE = Sends real emails

/**
 * GMAIL SMTP SETTINGS
 */
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_AUTH', true);

// ✅ YOUR GMAIL CREDENTIALS (Google App Password)
define('SMTP_USERNAME', 'ronlouiemagsipoc210@gmail.com');
define('SMTP_PASSWORD', 'jrequyjjwdmdvgva'); // App Password (spaces removed)
define('SMTP_FROM_ADDRESS', 'ronlouiemagsipoc210@gmail.com');
define('SENDER_NAME', 'LaShoppers');

?>