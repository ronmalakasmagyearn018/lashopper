# 🚀 LaShoppers Email Setup Guide

## ✅ What I Changed
- **Email mode**: Changed from development to production
- **Real emails**: Now sends actual verification codes to user emails
- **Better errors**: Shows specific Gmail errors if setup fails

## 🔧 Setup Your Gmail (Required)

### Step 1: Enable 2-Factor Authentication
1. Go to: https://myaccount.google.com
2. Click "Security" in left menu
3. Find "How you sign in to Google"
4. Enable "2-Step Verification"
5. Follow the setup prompts

### Step 2: Create App Password
1. Go to: https://myaccount.google.com/apppasswords
2. Select "Mail" from dropdown
3. Select "Windows Computer" (or your device)
4. Google gives you an **App Password**
5. **Copy this password** exactly as shown (remove any spaces)

### Step 3: Update email_config.php
Open `email_config.php` and replace:

```php
define('SMTP_USERNAME', 'your-email@example.com'); // <-- Put your SMTP login email here
define('SMTP_PASSWORD', 'your_smtp_password'); // <-- Put your SMTP password here
```

**Example:**
```php
define('SMTP_USERNAME', 'sender@example.com');
define('SMTP_PASSWORD', 'your_smtp_password_here');
```

> Users can sign up with any email address. The value above is only used by the server to send outbound verification emails.

## 🧪 Testing

1. **Sign up** with any email address
2. **Check your email** for the verification code
3. **Enter the code** to verify

## 🐛 Troubleshooting

### If you get "SMTP Error: Could not authenticate"
- Double-check your App Password (no spaces!)
- Make sure 2-Factor Authentication is enabled
- Try generating a new App Password

### If emails go to spam
- Check your Gmail spam folder
- Add `lashoppers@localhost` to your contacts

### If you want to test without emails
Change `EMAIL_DEV_MODE` back to `true` in `email_config.php`

## 📧 Email Format
Users will receive emails like:
```
Subject: Your Verification Code

Your verification code is: 123456

This code will expire in 10 minutes.
```

## 🎉 Ready to Test!
Your LaShoppers app now sends real verification emails! 🎯