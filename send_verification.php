<?php
// ========================================
// SEND VERIFICATION EMAIL - LASHOPPERS
// ========================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Make sure PHPMailer is installed via Composer
require 'config.php';          // DB connection
require 'email_config.php';    // SMTP credentials

/**
 * Sends a verification email to the given user.
 *
 * @param string $recipientEmail  The user's email address
 * @param string $recipientName   The user's username/name
 * @param string $verificationCode The 6-digit code from the database
 * @return bool True on success, false on failure
 */
function sendVerificationEmail($recipientEmail, $recipientName, $verificationCode) {

    // ── DEV MODE: just log to terminal, don't actually send ──
    if (EMAIL_DEV_MODE) {
        error_log("DEV MODE - Verification code for {$recipientEmail}: {$verificationCode}");
        return true;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = SMTP_AUTH;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;

        // Sender & recipient
        $mail->setFrom(SMTP_FROM_ADDRESS, SENDER_NAME);
        $mail->addAddress($recipientEmail, $recipientName);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'LaShoppers - Your Verification Code';
        $mail->Body    = getEmailBody($recipientName, $verificationCode);
        $mail->AltBody = getEmailPlainText($recipientName, $verificationCode);

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error for {$recipientEmail}: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * HTML email body with the verification code message.
 */
function getEmailBody($name, $code) {
    return "
    <div style='font-family: Arial, sans-serif; max-width: 500px; margin: auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;'>

        <!-- Header -->
        <div style='background-color: #1a73e8; padding: 24px; text-align: center;'>
            <h1 style='color: #ffffff; margin: 0; font-size: 24px;'>LaShoppers</h1>
            <p style='color: #d0e8ff; margin: 4px 0 0;'>Email Verification</p>
        </div>

        <!-- Body -->
        <div style='padding: 32px 24px; background-color: #ffffff;'>
            <p style='font-size: 16px; color: #333;'>Hi <strong>{$name}</strong>,</p>

            <p style='font-size: 15px; color: #555;'>
                Thank you for signing up with <strong>LaShoppers</strong>!
                To complete your registration, please use the verification code below:
            </p>

            <!-- Verification Code Box -->
            <div style='text-align: center; margin: 28px 0;'>
                <span style='
                    display: inline-block;
                    font-size: 36px;
                    font-weight: bold;
                    letter-spacing: 10px;
                    color: #1a73e8;
                    background-color: #f0f6ff;
                    border: 2px dashed #1a73e8;
                    padding: 16px 32px;
                    border-radius: 8px;
                '>{$code}</span>
            </div>

            <p style='font-size: 14px; color: #777; text-align: center;'>
                ⏱ This code is valid for <strong>10 minutes</strong>.
            </p>

            <p style='font-size: 14px; color: #999; margin-top: 24px;'>
                If you did not create an account with LaShoppers, you can safely ignore this email.
            </p>
        </div>

        <!-- Footer -->
        <div style='background-color: #f5f5f5; padding: 16px; text-align: center;'>
            <p style='font-size: 12px; color: #aaa; margin: 0;'>
                &copy; " . date('Y') . " LaShoppers. All rights reserved.
            </p>
        </div>

    </div>
    ";
}

/**
 * Plain-text fallback for email clients that don't support HTML.
 */
function getEmailPlainText($name, $code) {
    return "Hi {$name},\n\n"
         . "Thank you for signing up with LaShoppers!\n\n"
         . "Your verification code is: {$code}\n\n"
         . "This code is valid for 10 minutes.\n\n"
         . "If you did not create this account, please ignore this email.\n\n"
         . "— LaShoppers Team";
}


// ========================================
// EXAMPLE USAGE: Call this after a user
// registers or requests email verification
// ========================================

// 1. Get the user's info from the database using their email or ID
//    (Change $userEmail to whatever you have — e.g., from $_POST or $_SESSION)

$userEmail = 'ronlouiemagsipoc210@gmail.com'; // Replace with actual user email from your flow

// 2. Fetch the verification code stored in the `users` table
$stmt = mysqli_prepare($conn, "SELECT username, verification_code FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $userEmail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

    if ($user && $user['verification_code']) {
    $sent = sendVerificationEmail($userEmail, $user['username'], $user['verification_code']);

    if ($sent) {
        echo "✅ Verification email sent to {$userEmail}!";
    } else {
        echo "❌ Failed to send verification email. Check your SMTP settings.";
    }
}   else {
    echo "⚠️ User not found or no verification code set for: {$userEmail}";
}
?>
