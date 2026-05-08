# Gmail SMTP Setup Guide for LaShoppers

## Problem
If you're getting "SMTP Error: Could not authenticate" when trying to sign up, your Gmail credentials are not configured correctly.

## Solution: How to Setup Gmail for PHPMailer

### Step 1: Enable 2-Factor Authentication
1. Go to your Google Account: https://myaccount.google.com
2. Click "Security" in the left menu
3. Scroll down to "How you sign in to Google"
4. Enable "2-Step Verification"
5. Follow the prompts

### Step 2: Generate an App Password
1. Go to: https://myaccount.google.com/apppasswords
2. Select "Mail" from the dropdown
3. Select "Windows Computer" (or your device)
4. Google will generate an App Password
5. Copy this password exactly as shown (remove any spaces)

### Step 3: Update email_config.php
Open `email_config.php` and update:

```php
// Your SMTP login email
define('SMTP_USERNAME', 'your-email@example.com');

// Your SMTP password (remove any spaces)
define('SMTP_PASSWORD', 'your_smtp_password');
```

> Any user email address can sign up. These settings are only for the server to send verification emails.

### Step 4: Set to Production Mode
In `email_config.php`, change:
```php
define('EMAIL_DEV_MODE', false); // Change from true to false
```

### Development Mode (Testing)
If you just want to test without sending real emails:
- Keep `EMAIL_DEV_MODE` set to `true`
- Verification codes will be logged to the PHP error log
- Check your terminal/console to see the code
- Users can still complete signup and verification

## Verification Code For Testing

In development mode, check your PHP error log (usually in `php_log` or terminal output) to find the verification code.

Example output:
```
DEV MODE - Verification code for testuser@example.com: 123456
```

## Important Security Notes
- Never share your App Password
- Never commit real passwords to version control
- Use environment variables for production
- The App Password is NOT the same as your Gmail password

## Troubleshooting

### Still getting authentication error?
1. Verify your App Password is correct (no spaces)
2. Make sure 2-Factor Authentication is enabled on your account
3. Try disabling "Less secure app access" is not needed (Google removed this)
4. Check that `EMAIL_DEV_MODE` is set to `false`

### Want to use a different email service?
Edit `email_config.php` and change:
- `SMTP_HOST` (e.g., `smtp.sendgrid.net`)
- `SMTP_PORT` (typically 587 for TLS)
- `SMTP_USERNAME` and `SMTP_PASSWORD` with your credentials

## Questions?
If you keep getting errors, try setting `EMAIL_DEV_MODE` to `true` first to test the signup flow without email sending.
