<?php
session_start();
require_once("config.php");
require_once("email_config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

    /* =========================
            SIGNUP
    ========================= */
    if (isset($_POST['signup'])) {

        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['signup_email']);
        $password = mysqli_real_escape_string($conn, $_POST['signup_password']);

    // Validate username is not empty
    if (empty($username)) {
        header("Location: test.php?auth=signup&error=empty_username");
        exit;
    }

    // Validate email is not empty
    if (empty($email)) {
        header("Location: test.php?auth=signup&error=empty_email");
        exit;
    }

    // Validate password is not empty
    if (empty($password)) {
        header("Location: test.php?auth=signup&error=empty_password");
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: test.php?auth=signup&error=invalid_email");
        exit;
    }

    // Check if email exists
    $checkSql = "SELECT id FROM users WHERE email='$email'";
    $checkResult = mysqli_query($conn, $checkSql);

    if (mysqli_num_rows($checkResult) > 0) {
        header("Location: test.php?auth=login&error=exists");
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Generate 6-digit code
    $code = random_int(100000, 999999);

    // Expiry (10 minutes)
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    // Insert user (NOT verified yet)
    $insertSql = "INSERT INTO users 
    (username, email, password, is_verified, verification_code, code_expiry)
    VALUES 
    ('$username', '$email', '$hashed_password', 0, '$code', '$expiry')";

    if (mysqli_query($conn, $insertSql)) {

        $emailSent = false;
        $emailError = null;

        // Try to send email (only in production mode)
        if (!EMAIL_DEV_MODE) {
            if (SMTP_USERNAME === 'your-email@example.com' || SMTP_PASSWORD === 'your_smtp_password' || empty(SMTP_USERNAME) || empty(SMTP_PASSWORD)) {
                $emailError = 'SMTP credentials are not configured in email_config.php. Update SMTP_USERNAME and SMTP_PASSWORD.';
            } else {
                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = SMTP_HOST;
                    $mail->SMTPAuth = SMTP_AUTH;
                    $mail->Username = SMTP_USERNAME;
                    $mail->Password = SMTP_PASSWORD;
                    $mail->SMTPAutoTLS = true;
                    $mail->SMTPSecure = SMTP_SECURE === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : SMTP_SECURE;
                    $mail->Port = SMTP_PORT;
                    $mail->CharSet = 'UTF-8';
                    $mail->SMTPOptions = [
                        'ssl' => [
                            'verify_peer' => true,
                            'verify_peer_name' => true,
                            'allow_self_signed' => false,
                        ],
                    ];

                    // Add debug info (remove in production)
                    // $mail->SMTPDebug = 2;
                    // $mail->Debugoutput = 'html';

                    $mail->setFrom(SMTP_FROM_ADDRESS, SENDER_NAME);
                    $mail->addAddress($email);

                    $mail->Subject = 'LaShoppers Verification Code';
                    $mail->Body = "Hello,\n\nThis is your verification code for LaShoppers.\n\nVerification code: $code\n\nPlease enter this code on the LaShoppers verification page.\n\nThis code will expire in 10 minutes.\n\nThank you for signing up!";
                    $mail->AltBody = $mail->Body;
                    $mail->isHTML(false);

                    $mail->send();
                    $emailSent = true;

                } catch (Exception $e) {
                    $emailError = $mail->ErrorInfo;
                    // Log the error but allow signup to proceed
                    error_log("Email send failed for " . $email . ": " . $emailError);
                }
            }
        } else {
            // Development mode - log the code instead
            error_log("DEV MODE - Verification code for " . $email . ": " . $code);
            $emailSent = true; // Pretend it was sent for demo purposes
        }

        // Save session and go to verify page regardless of email status
        $_SESSION['verify_email'] = $email;

        // If email failed in production, show warning but allow them to verify
        if (!$emailSent && !EMAIL_DEV_MODE) {
            header("Location: test.php?auth=verify&warning=email_failed&error=" . urlencode($emailError));
        } else {
            header("Location: test.php?auth=verify");
        }
        exit;
    }
}

    /* =========================
            LOGIN
    ========================= */
    if (isset($_POST['login'])) {

        $email = mysqli_real_escape_string($conn, $_POST['login_email']);
        $password = mysqli_real_escape_string($conn, $_POST['login_password']);

    // Validate email is not empty
    if (empty($email)) {
        header("Location: test.php?auth=login&error=empty_email");
        exit;
    }

    // Validate password is not empty
    if (empty($password)) {
        header("Location: test.php?auth=login&error=empty_password");
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: test.php?auth=login&error=invalid_email");
        exit;
    }

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        // Check password first
    if (!password_verify($password, $user['password'])) {
        header("Location: test.php?auth=login&error=wrong_password");
        exit;
    }

        // Then check verification
    if ($user['is_verified'] != 1) {
        header("Location: test.php?auth=login&error=not_verified");
        exit;
    }

        // Login success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];

        header("Location: test.php");
        exit;

    } else {
        header("Location: test.php?auth=login&error=no_user");
        exit;
    }
}

    /* =========================
        VERIFY EMAIL (6-digit code)
    ========================= */
    if (isset($_POST['verify'])) {

    if (!isset($_SESSION['verify_email'])) {
        header("Location: test.php?auth=login");
        exit;
    }

        $email = $_SESSION['verify_email'];

        $code = $_POST['c1'] . $_POST['c2'] . $_POST['c3'] .
            $_POST['c4'] . $_POST['c5'] . $_POST['c6'];

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);

    if ($user) {
    // Check expiry
    if (strtotime($user['code_expiry']) < time()) {
        header("Location: test.php?auth=verify&error=expired");
        exit;
        }

        // Check code
    if ($code == $user['verification_code']) {

        mysqli_query($conn, "UPDATE users SET is_verified=1 WHERE email='$email'");

        unset($_SESSION['verify_email']);

        header("Location: test.php?auth=login&verified=1");
        exit;

    } else {
        header("Location: test.php?auth=verify&error=invalid");
        exit;
        }
    }
}

    /* =========================
        SESSION USER
    ========================= */
    $serverUser = null;

    if (isset($_SESSION['user_id'])) {
        $serverUser = [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'email' => $_SESSION['email'] ?? ''
    ];
}
    /* =========================
        FORGOT PASSWORD 
        Send OTP to email
    ========================= */
    if (isset($_POST['forgot_send_otp'])) {
        $email = mysqli_real_escape_string($conn, trim($_POST['forgot_email']));

        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND is_verified=1"));
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'No verified account found with that email.']);
    exit;
    }
        // Generate 6-digit OTP
        $otp     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiry  = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        $user_id = $user['id'];
        
        // Delete old unverified/unused records, keep completed ones (reset_at IS NOT NULL)
        mysqli_query($conn, "DELETE FROM password_resets WHERE user_id='$user_id' AND reset_at IS NULL");
        mysqli_query($conn, "INSERT INTO password_resets (user_id, email, code, is_verified, created_at)
        VALUES ('$user_id', '$email', '$otp', 0, NOW())");

        // Send OTP email using existing PHPMailer setup
        $emailError = null;
    if (!EMAIL_DEV_MODE) {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = SMTP_AUTH;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_SECURE === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = SMTP_PORT;
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => true,
                    'verify_peer_name'  => true,
                    'allow_self_signed' => false,
                ]
            ];
            $mail->setFrom(SMTP_FROM_ADDRESS, SENDER_NAME);
            $mail->addAddress($email);
            $mail->Subject = 'LaShoppers - Password Reset Code';
            $mail->isHTML(true);
            $mail->Body    = "<div style='font-family:sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #eee;border-radius:12px;'>
                <h2 style='color:#e74c3c;'>LaShoppers Password Reset</h2>
                <p>Your verification code is:</p>
                <div style='font-size:36px;font-weight:bold;letter-spacing:10px;color:#333;text-align:center;padding:16px 0;'>{$otp}</div>
                <p style='color:#888;font-size:13px;'>This code expires in <strong>10 minutes</strong>. Do not share it with anyone.</p>
                </div>";
            $mail->AltBody = "Your LaShoppers password reset code is: {$otp}\nExpires in 10 minutes.";
            $mail->send();
        }   catch (\Exception $e) {
            $emailError = $mail->ErrorInfo ?: $e->getMessage();
            }
        }

    if ($emailError) {
        echo json_encode(['success' => false, 'message' => 'Failed to send code: ' . $emailError]);
    exit;
    }
        echo json_encode(['success' => true, 'message' => 'OTP sent to your email.']);
    exit;
    }

    /* =========================
        FORGOT PASSWORD 
        Verify OTP
    ========================= */
    if (isset($_POST['forgot_verify_otp'])) {
        $email = mysqli_real_escape_string($conn, trim($_POST['forgot_email']));
        $otp   = mysqli_real_escape_string($conn, trim($_POST['otp_code']));

        $row = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id, user_id, created_at FROM password_resets
             WHERE email='$email' AND code='$otp' AND is_verified=0
             ORDER BY id DESC LIMIT 1"));

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Invalid OTP. Please try again.']);
    exit;
    }
        // Check expiry (10 minutes)
        $created = strtotime($row['created_at']);
    if (time() - $created > 600) {
        echo json_encode(['success' => false, 'message' => 'OTP has expired. Please request a new one.']);
    exit;
    }

        // Mark as verified
        mysqli_query($conn, "UPDATE password_resets SET is_verified=1 WHERE id='{$row['id']}'");
        echo json_encode(['success' => true, 'message' => 'OTP verified.']);
    exit;
    }

    /* =========================
        FORGOT PASSWORD 
        Reset password (only after OTP verified)
    ========================= */
    if (isset($_POST['do_reset'])) {
        $email           = mysqli_real_escape_string($conn, trim($_POST['forgot_email']));
        $newPassword     = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

    if (empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'Password cannot be empty.']); exit;
    }
    if ($newPassword !== $confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']); exit;
    }

        // Must have a verified reset record
        $row = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM password_resets WHERE email='$email' AND is_verified=1 ORDER BY id DESC LIMIT 1"));
    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Please complete OTP verification first.']); exit;
    }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE email='$email'");
        // Keep record for history — stamp reset_at instead of deleting
        mysqli_query($conn, "UPDATE password_resets SET reset_at=NOW() WHERE email='$email' AND is_verified=1 ORDER BY id DESC LIMIT 1");

        echo json_encode(['success' => true, 'message' => 'Password updated successfully.']);
    exit;
    }

    /* =========================
        PLACE ORDER
    ========================= */
    if (isset($_POST['place_order'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
        $user_id        = intval($_SESSION['user_id']);
        $email          = mysqli_real_escape_string($conn, $_SESSION['email'] ?? '');
        $product_id     = intval($_POST['product_id']);
        $product_title  = mysqli_real_escape_string($conn, $_POST['product_title']);
        $product_img    = mysqli_real_escape_string($conn, $_POST['product_img']);
        $quantity       = intval($_POST['quantity']);
        $unit_price     = floatval($_POST['unit_price']);
        $shipping_fee   = floatval($_POST['shipping_fee']);
        $total_amount   = floatval($_POST['total_amount']);
        $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
        $seller_message = mysqli_real_escape_string($conn, $_POST['seller_message']);
        $delivery_address = mysqli_real_escape_string($conn, $_POST['delivery_address']);

    if ($product_id <= 0 || $quantity <= 0 || $unit_price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid order data.']);
        exit;
    }

    $orderSql = "INSERT INTO orderss
        (user_id, email, product_id, product_title, product_img, quantity, unit_price, shipping_fee, total_amount, payment_method, seller_message, delivery_address, status, order_date)
        VALUES
        ('$user_id','$email','$product_id','$product_title','$product_img','$quantity','$unit_price','$shipping_fee','$total_amount','$payment_method','$seller_message','$delivery_address','pending',NOW())";

    if (mysqli_query($conn, $orderSql)) {
        $order_id = mysqli_insert_id($conn);

        // ── Reduce product stock ──────────────────────────────
        mysqli_query($conn, "UPDATE products SET stock = GREATEST(stock - $quantity, 0) WHERE id = $product_id");

        $itemSql = "INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase)
        VALUES ('$order_id','$product_id','$quantity','$unit_price')";
    if (mysqli_query($conn, $itemSql)) {
            echo json_encode(['success' => true, 'order_id' => $order_id, 'message' => 'Order placed successfully!']);
    } else {
            echo json_encode(['success' => false, 'message' => 'Order saved but item error: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    exit;
}

    /* =========================
        SUBMIT REVIEW
    ========================= */
    if (isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please log in to submit a review.']);
        exit;
    }
        $user_id       = intval($_SESSION['user_id']);
        $email         = mysqli_real_escape_string($conn, $_SESSION['email'] ?? '');
        $username      = mysqli_real_escape_string($conn, $_SESSION['username']);
        $product_id    = intval($_POST['product_id']);
        $product_title = mysqli_real_escape_string($conn, $_POST['product_title'] ?? '');
        $rating        = intval($_POST['rating']);
        $comment       = mysqli_real_escape_string($conn, $_POST['comment']);

    if ($product_id <= 0 || $rating < 1 || $rating > 5 || empty(trim($comment))) {
        echo json_encode(['success' => false, 'message' => 'Invalid review data.']);
        exit;
    }
        $sql = "INSERT INTO reviews (user_id, email, username, product_id, product_title, rating, comment, review_date)
        VALUES ('$user_id','$email','$username','$product_id','$product_title','$rating','$comment',NOW())";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Review submitted!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB error: ' . mysqli_error($conn)]);
    }
    exit;
}

    /* =========================
        GET REVIEWS
    ========================= */
    if (isset($_GET['get_reviews'])) {
        $product_id     = intval($_GET['product_id']);
        $logged_user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

        // Ensure review_likes table exists
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS review_likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            review_id INT NOT NULL,
            user_id   INT NOT NULL,
            UNIQUE KEY uniq_like (review_id, user_id)
        )");
        // Add likes column to reviews if missing
        mysqli_query($conn, "ALTER TABLE reviews ADD COLUMN IF NOT EXISTS likes INT DEFAULT 0");

        $likedSub = $logged_user_id
            ? "(SELECT COUNT(*) FROM review_likes rl WHERE rl.review_id = r.id AND rl.user_id = $logged_user_id)"
            : "0";

        $result = mysqli_query($conn,
            "SELECT r.id, r.username, r.rating, r.comment, r.review_date,
                    (SELECT COUNT(*) FROM review_likes rl2 WHERE rl2.review_id = r.id) AS likes,
                    $likedSub AS user_liked
             FROM reviews r
             WHERE r.product_id = '$product_id'
             ORDER BY r.review_date DESC");
        $reviews = [];
        while ($row = mysqli_fetch_assoc($result)) $reviews[] = $row;

        $avgRow    = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM reviews WHERE product_id='$product_id'"));
        $avgRating = $avgRow['avg_rating'] ? round((float)$avgRow['avg_rating'], 1) : 0;
        $total     = (int)$avgRow['total'];

        // Star counts
        $starCounts = [1=>0,2=>0,3=>0,4=>0,5=>0];
        foreach ($reviews as $rv) { $s = (int)$rv['rating']; if ($s>=1&&$s<=5) $starCounts[$s]++; }

        // Has the logged-in user purchased this product (non-cancelled)?
        $hasPurchased = false;
        if ($logged_user_id) {
            $pRow = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT id FROM orderss WHERE user_id='$logged_user_id' AND product_id='$product_id' AND status != 'cancelled' LIMIT 1"));
            $hasPurchased = (bool)$pRow;
        }

        echo json_encode([
            'success'       => true,
            'reviews'       => $reviews,
            'avg_rating'    => $avgRating,
            'total_reviews' => $total,
            'star_counts'   => $starCounts,
            'has_purchased' => $hasPurchased,
        ]);
    exit;
}

    if (isset($_POST['mark_order_received'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
    $user_id = intval($_SESSION['user_id']);
    $order_id = intval($_POST['order_id']);
    
    $check = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT id, status FROM orderss WHERE id='$order_id' AND user_id='$user_id'"));
    if (!$check || $check['status'] !== 'delivered') {
        echo json_encode(['success' => false, 'message' => 'Order cannot be marked as received.']);
        exit;
    }
    
    // Ensure received_at column exists
    $col = mysqli_query($conn, "SHOW COLUMNS FROM orderss LIKE 'received_at'");
    if (mysqli_num_rows($col) == 0) {
        mysqli_query($conn, "ALTER TABLE orderss ADD COLUMN received_at DATETIME DEFAULT NULL");
    }
    
    $update = mysqli_query($conn, "UPDATE orderss SET status='received', received_at=NOW() WHERE id='$order_id'");
    echo json_encode(['success' => (bool)$update, 'message' => $update ? 'Order received' : 'DB error']);
    exit;
}

    /* =========================
        LIKE / UNLIKE A REVIEW
    ========================= */
    if (isset($_POST['like_review'])) {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success'=>false,'message'=>'Please log in to like reviews.']);
            exit;
        }
        $user_id   = intval($_SESSION['user_id']);
        $review_id = intval($_POST['review_id']);

        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS review_likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            review_id INT NOT NULL,
            user_id   INT NOT NULL,
            UNIQUE KEY uniq_like (review_id, user_id)
        )");

        $exists = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM review_likes WHERE review_id='$review_id' AND user_id='$user_id'"));
        if ($exists) {
            mysqli_query($conn, "DELETE FROM review_likes WHERE review_id='$review_id' AND user_id='$user_id'");
            $liked = false;
        } else {
            mysqli_query($conn, "INSERT INTO review_likes (review_id,user_id) VALUES ('$review_id','$user_id')");
            $liked = true;
        }
        $cnt = (int)mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT COUNT(*) AS c FROM review_likes WHERE review_id='$review_id'"))['c'];
        echo json_encode(['success'=>true,'liked'=>$liked,'likes'=>$cnt]);
        exit;
    }

    /* =========================
        SAVE CART ITEM TO DB
    ========================= */
    if (isset($_POST['save_cart_item'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
        $user_id    = intval($_SESSION['user_id']);
        $email      = mysqli_real_escape_string($conn, $_SESSION['email'] ?? '');
        $product_id = intval($_POST['product_id']);
        $title      = mysqli_real_escape_string($conn, $_POST['title']);
        $img        = mysqli_real_escape_string($conn, $_POST['img']);
        $unit_price = floatval($_POST['unit_price']);
        $quantity   = intval($_POST['quantity']);

        $chk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, quantity FROM cart_items WHERE user_id='$user_id' AND product_id='$product_id'"));
    if ($chk) {
        $newQty = $chk['quantity'] + $quantity;
        mysqli_query($conn, "UPDATE cart_items SET quantity='$newQty' WHERE id='{$chk['id']}'");
    } else {
        mysqli_query($conn, "INSERT INTO cart_items (user_id, email, product_id, title, img, unit_price, quantity, added_date)
        VALUES ('$user_id','$email','$product_id','$title','$img','$unit_price','$quantity',NOW())");
    }
    echo json_encode(['success' => true]);
    exit;
}

    /* =========================
        GET MY ORDERS (Tracking)
    ========================= */
    if (isset($_GET['get_my_orders'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'orders' => []]);
        exit;
    }
        $user_id = intval($_SESSION['user_id']);
        //Join with users table to get customer name and email
        $sql = "SELECT o.id, o.product_id, o.product_title, o.product_img, o.quantity, o.unit_price,
           o.shipping_fee, o.total_amount, o.payment_method, o.status,
           o.order_date, o.delivery_address, o.seller_message, o.received_at,
           u.username as customer_name, u.email as customer_email,
           ROW_NUMBER() OVER (PARTITION BY o.user_id ORDER BY o.id) as order_number
        FROM orderss o
        JOIN users u ON o.user_id = u.id
        WHERE o.user_id='$user_id'
        ORDER BY o.order_date DESC";
        $result = mysqli_query($conn, $sql);
        $orders = [];
        while ($row = mysqli_fetch_assoc($result)) $orders[] = $row;
        echo json_encode(['success' => true, 'orders' => $orders]);
    exit;
}

    /* =========================
        CANCEL ORDER
    ========================= */
    if (isset($_POST['cancel_order'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
        $user_id       = intval($_SESSION['user_id']);
        $email         = mysqli_real_escape_string($conn, $_SESSION['email'] ?? '');
        $order_id      = intval($_POST['order_id']);
        $cancel_reason = mysqli_real_escape_string($conn, $_POST['cancel_reason'] ?? 'No reason provided');

        // Only allow cancelling own orders that are still pending
        $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id, status, product_title FROM orderss WHERE id='$order_id' AND user_id='$user_id'"));

    if (!$check) {
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }
    if ($check['status'] !== 'pending') {
        echo json_encode(['success' => false, 'message' => 'Only pending orders can be cancelled.']);
        exit;
    }

        // Update order status
        mysqli_query($conn, "UPDATE orderss SET status='cancelled' WHERE id='$order_id'");

        // ── Restore product stock on cancel ──────────────────
        $cancelled_order = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT product_id, quantity FROM orderss WHERE id='$order_id'"));
        if ($cancelled_order) {
            $c_pid = (int)$cancelled_order['product_id'];
            $c_qty = (int)$cancelled_order['quantity'];
            if ($c_pid > 0 && $c_qty > 0) {
                mysqli_query($conn, "UPDATE products SET stock = stock + $c_qty WHERE id = $c_pid");
            }
        }

        // Insert into order_cancellations table
        $product_title = $check['product_title'];
        mysqli_query($conn, "INSERT INTO order_cancellations (order_id, user_id, email, product_title, cancelled_at, reason)
        VALUES ('$order_id', '$user_id', '$email', '$product_title', NOW(), '$cancel_reason')");

        echo json_encode(['success' => true, 'message' => 'Order cancelled successfully.']);
    exit;
}

    /* =========================
    MARK ORDER AS RECEIVED (USER)
========================= */
if (isset($_POST['mark_order_received'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
    $user_id = intval($_SESSION['user_id']);
    $order_id = intval($_POST['order_id']);
    
    $check = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT id, status FROM orderss WHERE id='$order_id' AND user_id='$user_id'"));
    
    if (!$check) {
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }
    
    if ($check['status'] !== 'delivered') {
        echo json_encode(['success' => false, 'message' => 'Order must be delivered first.']);
        exit;
    }
    
    $update = mysqli_query($conn, "UPDATE orderss SET status='received', received_at=NOW() WHERE id='$order_id'");
    
    if ($update) {
        echo json_encode(['success' => true, 'message' => 'Order marked as received!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    exit;
}

    /* =========================
        SAVE USER ADDRESS
    ========================= */
    if (isset($_POST['save_address'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
        $user_id      = intval($_SESSION['user_id']);
        $username     = mysqli_real_escape_string($conn, $_SESSION['username'] ?? '');
        $email        = mysqli_real_escape_string($conn, $_SESSION['email'] ?? '');
        $street_no    = mysqli_real_escape_string($conn, $_POST['street_no']    ?? '');
        $street       = mysqli_real_escape_string($conn, $_POST['street']       ?? '');
        $barangay     = mysqli_real_escape_string($conn, $_POST['barangay']     ?? '');
        $municipality = mysqli_real_escape_string($conn, $_POST['municipality'] ?? '');
        $country      = mysqli_real_escape_string($conn, $_POST['country']      ?? '');
        $zip          = mysqli_real_escape_string($conn, $_POST['zip']          ?? '');
        $full_address = mysqli_real_escape_string($conn, $_POST['full_address'] ?? '');

    if (empty($barangay) || empty($municipality) || empty($country) || empty($zip)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
        exit;
    }
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_addresses (
        id           INT AUTO_INCREMENT PRIMARY KEY,
        user_id      INT          NOT NULL,
        username     VARCHAR(100) NOT NULL,
        email        VARCHAR(150) NOT NULL,
        street_no    VARCHAR(50)  DEFAULT '',
        street       VARCHAR(150) DEFAULT '',
        barangay     VARCHAR(100) NOT NULL,
        municipality VARCHAR(100) NOT NULL,
        country      VARCHAR(100) NOT NULL,
        zip          VARCHAR(20)  NOT NULL,
        full_address TEXT         NOT NULL,
        created_at   DATETIME     DEFAULT NOW(),
        updated_at   DATETIME     DEFAULT NOW() ON UPDATE NOW(),
        UNIQUE KEY unique_user (user_id)
    )");
    $sql = "INSERT INTO user_addresses (user_id,username,email,street_no,street,barangay,municipality,country,zip,full_address,created_at)
            VALUES ('$user_id','$username','$email','$street_no','$street','$barangay','$municipality','$country','$zip','$full_address',NOW())
            ON DUPLICATE KEY UPDATE
                username='$username',email='$email',street_no='$street_no',street='$street',
                barangay='$barangay',municipality='$municipality',country='$country',
                zip='$zip',full_address='$full_address',updated_at=NOW()";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Address saved.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB error: ' . mysqli_error($conn)]);
    }
    exit;
}

    /* =========================
        GET ALL PRODUCTS
        Called by main.js: fetch('test.php?get_products=1')
    ========================= */
    if (isset($_GET['get_products'])) {
        $sql = "SELECT 
                    p.id,
                    p.title,
                    p.price,
                    p.img,
                    p.description,
                    p.category,
                    p.stock,
                    COALESCE(AVG(r.rating), 0) AS rating,
                    COUNT(r.id) AS review_count
                FROM products p
                LEFT JOIN reviews r ON r.product_id = p.id
                GROUP BY p.id
                ORDER BY p.id ASC";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            echo json_encode(['success' => false, 'products' => [], 'error' => mysqli_error($conn)]);
            exit;
        }
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = [
                'id'           => (int)$row['id'],
                'title'        => $row['title'],
                'price'        => (float)$row['price'],
                'img'          => $row['img'],
                'description'  => $row['description'] ?? '',
                'category'     => $row['category'],
                'stock'        => (int)$row['stock'],
                'rating'       => round((float)$row['rating'], 1),
                'review_count' => (int)$row['review_count'],
            ];
        }
        echo json_encode(['success' => true, 'products' => $products]);
        exit;
    }

    /* =========================
        GET USER ADDRESS
    ========================= */
    if (isset($_GET['get_address'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'address' => null]);
        exit;
    }
        $user_id = intval($_SESSION['user_id']);
        mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_addresses (
        id           INT AUTO_INCREMENT PRIMARY KEY,
        user_id      INT          NOT NULL,
        username     VARCHAR(100) NOT NULL,
        email        VARCHAR(150) NOT NULL,
        street_no    VARCHAR(50)  DEFAULT '',
        street       VARCHAR(150) DEFAULT '',
        barangay     VARCHAR(100) NOT NULL,
        municipality VARCHAR(100) NOT NULL,
        country      VARCHAR(100) NOT NULL,
        zip          VARCHAR(20)  NOT NULL,
        full_address TEXT         NOT NULL,
        created_at   DATETIME     DEFAULT NOW(),
        updated_at   DATETIME     DEFAULT NOW() ON UPDATE NOW(),
        UNIQUE KEY unique_user (user_id)
    )");
        $result = mysqli_query($conn, "SELECT * FROM user_addresses WHERE user_id='$user_id' LIMIT 1");
        $row    = mysqli_fetch_assoc($result);
        echo json_encode(['success' => true, 'address' => $row ?: null]);
    exit;
}

    /* =========================
    MARK ORDER AS RECEIVED (USER)
========================= */
if (isset($_POST['mark_order_received'])) {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not logged in.']);
        exit;
    }
    $user_id = intval($_SESSION['user_id']);
    $order_id = intval($_POST['order_id']);
    
    $check = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT id, status FROM orderss WHERE id='$order_id' AND user_id='$user_id'"));
    
    if (!$check) {
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }
    
    if ($check['status'] !== 'delivered') {
        echo json_encode(['success' => false, 'message' => 'Order must be delivered first.']);
        exit;
    }
    
    $col_check = mysqli_query($conn, "SHOW COLUMNS FROM orderss LIKE 'received_at'");
    if (mysqli_num_rows($col_check) === 0) {
        mysqli_query($conn, "ALTER TABLE orderss ADD COLUMN received_at DATETIME DEFAULT NULL");
    }
    
    $update = mysqli_query($conn, "UPDATE orderss SET status='received', received_at=NOW() WHERE id='$order_id'");
    
    if ($update) {
        echo json_encode(['success' => true, 'message' => 'Order marked as received!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="<?php echo 'style.css'; ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<title>LaShopper Ph Main Interface</title>
</head>

<body>
<script>
    window.serverUser = <?php echo json_encode($serverUser, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;
</script>

<div class="header" id="header">
    <div class="logo-container">
        <img src="logo.png" width="60" height="60" alt="Logo"> 
<div class="name-tagline">
<h1 class="header-link">
    <a href="https://lashopperph.netlify.app/" target="_blank" rel="noopener noreferrer">
        LaShopper
    </a>
</h1>
    <p>
        <a href="https://lashopperph.netlify.app/" target="_blank" rel="noopener noreferrer" class="tagline-link">Your Lifestyle Marketplace</a>
    </p>
</div>
    </div>
    
    <div class="search-row">
        <div class="searchbar">
            <input type="text" class="search-input" id="mainSearchInput" placeholder="Search..." autocomplete="off">
            <button class="search-btn" id="mainSearchBtn" type="submit"><span class="search-icon"></span></button>
            <div id="searchSuggestions"></div> 
        </div>
        <div class="cart header-btn" id="cartBtn"> 
            <img src="cart.png" width="45" height="35" alt="Cart"> 
            <span class="cart-counter" id="cartCounter">0</span>
        </div>

        <!--Tracking button in header, styled same as cart/user buttons -->
        <div class="cart" id="headerTrackingBtn" title="My Orders">
            <img src="track.png" width="28" height="28" alt="Orders"
                 onerror="this.outerHTML='<span style=&quot;font-size:20px;color:white;&quot;>📦</span>'">
            <span class="cart-counter" id="orderCounter" style="display:none;">0</span>
        </div>

        <div class="user header-btn" id="userBtn"> <img src="user.png" width="45" height="35" alt="user"> 
        </div>
    </div>
</div>

<div class="admaincontainer">
    <div class="adsmain" id="mainAdCarousel1"></div>
    <div class="adsright-boxes">
        <div class="adright-box-top"></div>
        <div class="adright-box-bottom"></div>
    </div>
</div>

<div class="categories-header" id="catHeader"><b>Categories</b></div>
    <div class="catcontainer" id="catcontainer">
        </div>

<div class="topproduct-header" id="topProductsHeader"><b>Top Products</b></div>
<div class="top-product-container">
    <div id="topProductsGrid" class="fixed-grid-layout">
        </div>
</div>


<div class="randomproduct-header" id="randomproductHeader"><b>Daily Random Product</b></div>
<div class="random-product-container">
    <div id="randomProductsGrid" class="fixed-grid-layout">
        </div>
</div>

<div id="slider" class="slider">
    <div class="slider-header">
        <div class="back-btn" id="backBtn">←</div>
        <div class="slider-header-main">
            <div id="sliderTitle" class="slider-title">Category Products</div>
            <div class="search-row slider-search-row">
                <div class="searchbar slider-searchbar">
                    <input type="text" 
                           class="search-input" 
                           id="sliderSearchInput" 
                           placeholder="Search products...">
                    <button class="search-btn" id="sliderSearchBtn" type="submit">
                        <span class="search-icon"></span>
                    </button>
                </div>
                <div class="cart" id="sliderCartBtn">
                    <img src="cart.png" width="40" height="30" alt="Cart">
                    <span class="cart-counter" id="sliderCartCounter">0</span>
                </div>
        <div class="user" id="sliderUserBtn"> <img src="user.png" width="45" height="35" alt="user"> 
        </div>
            </div>
        </div>
    </div>
<div class="slider-product-container">
    <div id="sliderGrid" class="fixed-grid-layout">
        </div>
</div>
</div>

<div id="mainProduct" class="main-product">
    <div class="slider-header">
        <div class="back-btn" id="productBack">←</div>
        <div class="auth-title slider-title-grow">PRODUCT DETAILS</div>
        <div class="cart" id="productCartBtn">
            <img src="cart.png" width="40" height="30" alt="Cart">
            <span class="cart-counter" id="productCartCounter">0</span>
        </div>
        <div class="user" id="productUserBtn">
            <img src="user.png" width="45" height="35" alt="user"> 
        </div>
    </div>
    <div class="main-product-container">
        <div class="product-content">
            <img id="productImg" class="main-img" src="" alt="Product Image">
            <div class="product-details-container">
                <div class="product-info-top">
                    <div class="product-name" id="productName">Product Name</div>
                    <div class="product-price-display" id="productPriceDisplay">₱0.00</div>
                    <div class="product-rating" id="productRating"></div> 
                    <div class="product-description" id="productDescription">Product Description goes here. This area supports longer text and is positioned to the right of the image on desktop screens (900px and up).</div>
                </div>
                <div class="actions">
                    <button class="add-cart" id="addCartBtn">Add to Cart</button>
                    <button class="buy-now" id="buyNowBtn">Buy Now</button>
                </div>
            </div>
        </div>
        
        <!--Full reviews section with write-review form and real star ratings -->
        <div class="product-reviews-section">
            <h3>Customer Reviews (<span id="reviewCountDisplay">0</span>)</h3>
            <!-- Star filter buttons -->
            <div class="review-star-filter" id="reviewStarFilter">
                <button class="star-filter-btn active" data-star="0">All</button>
                <button class="star-filter-btn" data-star="5">★ 5</button>
                <button class="star-filter-btn" data-star="4">★ 4</button>
                <button class="star-filter-btn" data-star="3">★ 3</button>
                <button class="star-filter-btn" data-star="2">★ 2</button>
                <button class="star-filter-btn" data-star="1">★ 1</button>
            </div>
            <div id="reviewsContainer" class="reviews-list">
                <p class="reviews-empty-text">No reviews yet. Be the first!</p>
            </div>
            <!-- Purchase-gated review form -->
            <div id="reviewPurchaseNotice" class="review-purchase-notice" style="display:none;"></div>
            <div class="write-review-box" id="writeReviewBox">
                <h4>Write a Review</h4>
                <div class="review-stars-input" id="reviewStarsInput">
                    <span class="star-btn" data-value="1">&#9733;</span>
                    <span class="star-btn" data-value="2">&#9733;</span>
                    <span class="star-btn" data-value="3">&#9733;</span>
                    <span class="star-btn" data-value="4">&#9733;</span>
                    <span class="star-btn" data-value="5">&#9733;</span>
                </div>
                <input type="hidden" id="selectedRating" value="0">
                <textarea id="reviewComment" class="review-comment-textarea" placeholder="Share your experience..." rows="3"></textarea>
                <button id="submitReviewBtn" class="submit-review-btn">Submit Review</button>
            </div>
        </div>
    </div>
</div>
</div> <!-- END mainProduct -->

<div id="checkoutSlider" class="co-slider">
    <div class="slider-header">
        <div class="back-btn" id="checkoutBackBtn">←</div>
        <div class="auth-title">CHECK OUT</div>
    </div>

    <div class="co-content">
        <div class="co-section" id="coAddressSection">
            <div class="co-address-header-row">
                <div class="co-address-header">📍 Delivery Address</div>
                <a href="#" class="co-address-edit-link" id="coAddressEditBtn" style="display:none;">Edit</a>
            </div>

            <!-- Empty state: click to add address -->
            <div id="coAddressEmpty" class="co-address-empty">
                <span>No address yet. <a href="#" id="coAddressAddLink">Click here to add your address.</a></span>
            </div>

            <!-- Filled state: shows saved address -->
            <div id="coAddressFilled" class="co-address-details" style="display:none;">
                <span class="co-user-info">
                    <span id="checkoutCustomerName">Loading...</span>
                </span>
                <div id="checkoutCustomerAddress"></div>
            </div>

            <!-- Address form (hidden by default) -->
            <div id="coAddressForm" class="co-address-form" style="display:none;">
                <div class="co-addr-row">
                    <input type="text" id="addrStreetNo" class="co-addr-input" placeholder="Street No.">
                    <input type="text" id="addrStreet" class="co-addr-input" placeholder="Street Name">
                </div>
                <input type="text" id="addrBarangay" class="co-addr-input co-addr-full" placeholder="Barangay/Village/District">
                <input type="text" id="addrMunicipality" class="co-addr-input co-addr-full" placeholder="Municipality / City">
                <select id="addrCountry" class="co-addr-input co-addr-full">
                    <option value="">-- Select Country --</option>
                    <option value="Philippines" selected>Philippines</option>
                    <option value="United States">United States</option>
                    <option value="Japan">Japan</option>
                    <option value="South Korea">South Korea</option>
                    <option value="Singapore">Singapore</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Vietnam">Vietnam</option>
                    <option value="Australia">Australia</option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="Canada">Canada</option>
                    <option value="Germany">Germany</option>
                    <option value="France">France</option>
                </select>
                <input type="text" id="addrZip" class="co-addr-input co-addr-full" placeholder="ZIP Code" maxlength="10">
                <div class="co-addr-actions">
                    <button type="button" id="addrCancelBtn" class="co-addr-cancel-btn">Cancel</button>
                    <button type="button" id="addrSaveBtn" class="co-addr-save-btn">Save Address</button>
                </div>
            </div>
        </div>

        <div class="co-section co-product-row">
            <img id="checkoutImg" class="co-product-img">
            <div class="co-product-info">
                <div id="checkoutName" class="co-product-title">Product Name</div>
                <div id="checkoutPrice" class="co-product-price">₱0.00</div>
                <div class="co-product-qty">
                    <span>Quantity:</span>
                    <div class="co-qty-controls">
                        <button class="co-qty-btn" id="coDecreaseQty">−</button>
                        <span id="checkoutQty">1</span>
                        <button class="co-qty-btn" id="coIncreaseQty">+</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="co-section">
            <div class="co-label">Payment Method:</div>
            <select id="paymentMethod" class="co-input">
                <option value="cod">Cash on Delivery</option>
                <option value="gcash">GCash</option>
            </select>
            
            <div class="co-label co-label-seller">Message to Seller:</div>
            <textarea id="sellerMessage" class="co-input" placeholder="Optional message" rows="2"></textarea>
        </div>

        
        <div class="co-section"></div>
        
        <div class="co-section">
            <div class="co-summary-row">
                <span>Shipping Fee:</span>
                <span id="shippingFee">₱36.00</span>
            </div>
            <hr class="co-divider">
            <div class="co-summary-row co-subtotal">
                <span>Subtotal:</span>
                <span id="checkoutTotal">₱0.00</span>
            </div>
        </div>
    </div>

    <div class="co-footer cart-footer"> <div class="cart-total-row">
        <span>Total Payment:</span>
        <span id="finalTotalDisplay">₱0.00</span>
    </div>
    <div class="cart-footer-actions">
        <button id="placeOrderBtn" class="place-order-btn">Place Order</button>
    </div>
</div>

</div>

<!--Inline order confirmation panel inside checkout slider -->
<div id="orderConfirmPanel" class="order-confirm-panel">
    <p class="order-confirm-title">Confirm your order?</p>
    <p id="confirmOrderSummary" class="order-confirm-summary"></p>
    <div class="order-confirm-btns">
        <button id="confirmYesBtn" class="order-confirm-yes">Yes, Order!</button>
        <button id="confirmNoBtn" class="order-confirm-no">No, Cancel</button>
    </div>
</div>

<!-- PURCHASE SUCCESS MODAL -->
<div id="purchaseSuccessOverlay" class="purchase-success-overlay" style="display:none;">
    <div class="purchase-success-modal">
        <div class="purchase-success-icon">🎉</div>
        <div class="purchase-success-check">✓</div>
        <h2 class="purchase-success-title">Thank You for Purchasing!</h2>
        <p class="purchase-success-msg">Your order has been received and is now being processed. We'll get it to you soon!</p>
        <div class="purchase-success-details" id="purchaseSuccessDetails"></div>
        <button class="purchase-success-close-btn" id="purchaseSuccessOkBtn">Done</button>
    </div>
</div>

<div id="cartSlider" class="cart-slider">
    <div class="slider-header">
        <div class="back-btn" id="cartBackBtn">←</div>
        <div class="auth-title slider-title-grow">Shopping Cart (<span id="cartCountDisplay">0</span> items)</div>
    </div>
    
    <div class="cart-content">
        <div id="cartItemsContainer">
            </div>
    </div>
    <div class="cart-footer">
        <div class="cart-total-row">
            <span>Total Checked Items:</span>
            <span id="grandTotalDisplay">₱0.00</span>
        </div>
        <div class="cart-footer-actions">
            <button id="removeCheckedBtn">Remove Checked</button>
            <button id="checkoutBtn">Checkout</button>
        </div>
    </div>
</div>

<div id="qtyModal" class="modal">
    <div class="modal-content">
        <h3>Add to Cart</h3>
        <div id="modalProductName" class="modal-product-name">Product Name</div>
        
        <label for="currentQty" class="qty-label">Quantity:</label>
        <div class="modal-qty-controls">
            <button id="decreaseQty">-</button>
            <input type="number" id="currentQty" value="1" min="1" max="99" readonly>
            <button id="increaseQty">+</button>
        </div>
        
        <div class="modal-actions">
            <button id="cancelQtyBtn">Cancel</button>
            <button id="addToCartConfirm">Confirm Add to Cart</button>
        </div>
    </div>
</div>

<div class="footer">
    <a href="#" class="footer-btn">
        <img src="home.png" width="45" height="35" alt="Home"> 
    </a>
  
    <a href="#" class="footer-btn" id="footerTrackingBtn">
        <img src="track.png" width="45" height="35" alt="Track Orders"
             onerror="this.outerHTML='<span style=&quot;font-size:22px;&quot;>📦</span>'">
    </a>
    <a href="#" class="footer-btn" id="footerProfileBtn">
        <img src="user.png" width="45" height="35" alt="Profile"> 
    </a>
</div>
  <footer class="copyright-footer">
        Copyright © 2025 | lashopperph.netlify.app | All Rights Reserved
    </footer>
    
<div id="authSlider" class="slider">
    <div class="slider-header">
        <div class="back-btn" id="authBackBtn">←</div>
        <div class="auth-title slider-title-grow" id="authSliderTitle">Log In to LaShopper</div>
    </div>
    <div class="auth-main">
    <div class="auth-bg"><img src="bg.png" width="450" height="400"></div>
    
    <div class="auth-content">
        <!-- Login Form -->
        <form method="POST" action="test.php" id="loginForm">
            <h3>Welcome To LaShopper!</h3>                                           
            <div class="form-group">
                <label for="loginEmail">Email</label>
                <input type="email" name="login_email" id="loginEmail" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="loginPassword">Password</label>
                <div class="pw-wrap">
                    <input type="password" name="login_password" id="loginPassword" placeholder="Enter your password" required>
                    <button type="button" class="eye-btn" onclick="togglePw('loginPassword',this)"><i class="fas fa-eye-slash"></i></button>
                </div>
                <div class="auth-switch-link-1">
                    <a href="#" id="forgotPasswordLink"><u>Forgot Password</u></a>
                </div>
            </div>
            <button class="auth-action-btn" id="loginSubmitBtn" name="login">Log In</button>
            <div class="auth-switch-link">
                Don't have an account? <a href="#" id="switchToSignup">Sign Up</a>
            </div>
        </form>
        
        <!-- Signup Form -->
        <form method="POST" action="test.php" id="signupForm" class="auth-form-hidden">
            <div class="form-group">
                <label for="signupUsername">Username</label>
                <input type="text" name="username" id="signupUsername" placeholder="Choose a username" required>
            </div>
            <div class="form-group">
                <label for="signupEmail">Email</label>
                <input type="email" name="signup_email" id="signupEmail" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="signupPassword">Password</label>
                <div class="pw-wrap">
                    <input type="password" name="signup_password" id="signupPassword" placeholder="Choose a secure password" required>
                    <button type="button" class="eye-btn" onclick="togglePw('signupPassword',this)"><i class="fas fa-eye-slash"></i></button>
                </div>
            </div>
            <button class="auth-action-btn" id="signupSubmitBtn" name="signup">Sign Up</button>
            <div class="auth-switch-link">
                Already have an account? <a href="#" id="switchToLogin">Log In</a>
            </div>
        </form>
        
        <!-- Forgot Password Form -->
        <!-- Forgot Password Form — 3 steps -->
        <div id="forgotPasswordForm" class="auth-form-hidden">
            <h3>Reset Your Password</h3>

            <!-- Step 1: Enter email + request OTP -->
            <div id="forgotStep1">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="forgotEmailInput" placeholder="Enter your registered email" required>
                </div>
                <button class="auth-action-btn" id="forgotSendOtpBtn">Send Verification Code</button>
                <div class="auth-switch-link"><a href="#" id="switchBackToLogin">Back to Login</a></div>
            </div>

            <!-- Step 2: Enter OTP -->
            <div id="forgotStep2" style="display:none;">
                <p class="forgot-step-note">A 6-digit code was sent to <strong id="forgotEmailDisplay"></strong></p>
                <div class="otp-container">
                    <input type="text" maxlength="1" class="otp-box fp-otp-box" id="fp_c1">
                    <input type="text" maxlength="1" class="otp-box fp-otp-box" id="fp_c2">
                    <input type="text" maxlength="1" class="otp-box fp-otp-box" id="fp_c3">
                    <input type="text" maxlength="1" class="otp-box fp-otp-box" id="fp_c4">
                    <input type="text" maxlength="1" class="otp-box fp-otp-box" id="fp_c5">
                    <input type="text" maxlength="1" class="otp-box fp-otp-box" id="fp_c6">
                </div>
                <button class="auth-action-btn" id="forgotVerifyOtpBtn">Verify Code</button>
                <div class="auth-switch-link"><a href="#" id="forgotResendOtp">Resend Code</a></div>
            </div>

            <!-- Step 3: New password -->
            <div id="forgotStep3" style="display:none;">
                <p class="forgot-step-note">✅ Verified! Enter your new password.</p>
                <div class="form-group">
                    <label>New Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="forgotNewPassword" placeholder="Enter new password" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <div class="pw-wrap">
                        <input type="password" id="forgotConfirmPassword" placeholder="Confirm new password" required>
                        <button type="button" class="eye-btn" onclick="togglePw('forgotConfirmPassword',this)"><i class="fas fa-eye-slash"></i></button>
                    </div>
                </div>
                <button class="auth-action-btn" id="forgotResetBtn">Update Password</button>
            </div>
        </div>
        
        <!-- Verify Email Form -->
        <form method="POST" action="test.php" id="verifyForm" class="auth-form-hidden">
            <h3>Verify Your Email</h3>
            <p>Enter the 6-digit code sent to your email</p>
            
            <div class="otp-container">
                <input type="text" maxlength="1" class="otp-box" name="c1" required>
                <input type="text" maxlength="1" class="otp-box" name="c2" required>
                <input type="text" maxlength="1" class="otp-box" name="c3" required>
                <input type="text" maxlength="1" class="otp-box" name="c4" required>
                <input type="text" maxlength="1" class="otp-box" name="c5" required>
                <input type="text" maxlength="1" class="otp-box" name="c6" required>
            </div>
            
            <button class="auth-action-btn" name="verify">Verify</button>
            <div class="auth-switch-link">
                <a href="#" id="switchBackToLoginVerify">Back to Login</a>
            </div>
        </form>
    </div>
</div>

<div id="userSlider" class="user-slider">
    <div class="slider-header">
        <div class="auth-back-btn" id="userBackBtn">←</div>
        <div class="auth-title slider-title-grow" id="userSliderTitle">User Profile</div>
        <div class="setting" id="settingsBtn">
            <img src="setting.png" width="45" height="35" alt="setting-btn">
        </div>
    </div>

    <div class="user-content">
        <div class="user-info-section">
            <h4>Welcome, <span id="displayUsername">User</span>!</h4>
            <div class="user-info-detail">Email: <span id="displayEmail">user@example.com</span></div>
        </div>
        
        <div class="user-menu-item user-orders-btn" id="userMyOrdersBtn">
            <span class="user-menu-icon">📦</span>
            <span class="user-menu-label">My Orders</span>
            <span class="user-menu-arrow">›</span>
        </div>
        <div class="user-menu-item">
            <span class="user-menu-icon">🎟️</span>
            <span class="user-menu-label">Vouchers & Coupons</span>
            <span class="user-menu-arrow">›</span>
        </div>
        <div class="user-menu-item">
            <span class="user-menu-icon">📍</span>
            <span class="user-menu-label">Addresses</span>
            <span class="user-menu-arrow">›</span>
        </div>
    </div>
</div>

<div id="settingsSlider" class="settings-slider">
    <div class="slider-header">
        <div class="auth-back-btn" id="settingsBackBtn">←</div>
        <div class="auth-title slider-title-grow">Settings</div>
    </div>
        <div class="settings-content">
        <h3>App Settings</h3>
        <div class="settings-toggle-row">
            <span>Night Mode</span>
            <label class="switch">
                <input type="checkbox" id="nightModeToggle">
                <span class="slider-toggle"></span>
            </label>
        </div>
        <p>Future settings will be added soon.</p>
        <button class="auth-action-btn" id="settingsLogoutBtn">Log Out</button>
    </div>

</div>

<!--Tracking slider - full redesign matching app theme -->
    <div id="trackingSlider" class="slider">
    <div class="slider-header">
        <div class="back-btn" id="trackingBackBtn">←</div>
        <div class="auth-title">My Orders</div>
        <a href="#" id="clearCancelledBtn" style="margin-left:auto;margin-right:12px;font-size:13px;color:#e53935;text-decoration:underline;align-self:center;">Clear</a>
    </div>

    <div id="trackingContent" class="tracking-content">
        <p>Loading your orders...</p>
    </div>
</div>

<div id="toast-container"></div>

<div id="custom-confirm-overlay" class="hidden-confirm-overlay">
    <div id="custom-confirm-modal">
        <div id="confirm-message"></div>
        <div id="confirm-buttons">
            <button id="confirm-yes-btn" class="confirm-btn confirm-yes">Yes</button>
            <button id="confirm-no-btn" class="confirm-btn confirm-no">No</button>
        </div>
    </div>
</div>

<!-- Cancel Order Reason Modal -->
<div id="cancel-reason-overlay" class="cancel-reason-overlay">
    <div id="cancel-reason-modal" class="cancel-reason-modal">
        <h3 class="cancel-reason-title">Cancel Order</h3>
        <p class="cancel-reason-subtitle">Please select a reason for cancellation:</p>
        <div id="cancel-reasons-list" class="cancel-reasons-list">
            <label class="cancel-reason-option"><input type="radio" name="cancel_reason" value="I changed my mind"> I changed my mind</label>
            <label class="cancel-reason-option"><input type="radio" name="cancel_reason" value="Found a better price elsewhere"> Found a better price elsewhere</label>
            <label class="cancel-reason-option"><input type="radio" name="cancel_reason" value="Ordered by mistake"> Ordered by mistake</label>
            <label class="cancel-reason-option"><input type="radio" name="cancel_reason" value="Item is taking too long to arrive"> Item is taking too long to arrive</label>
            <label class="cancel-reason-option"><input type="radio" name="cancel_reason" value="Incorrect item or details"> Incorrect item or details</label>
            <label class="cancel-reason-option"><input type="radio" name="cancel_reason" value="Other"> Other</label>
        </div>
        <div class="cancel-reason-btns">
            <button id="cancel-reason-confirm" class="cancel-reason-confirm-btn">Confirm Cancel</button>
            <button id="cancel-reason-dismiss" class="cancel-reason-dismiss-btn">Go Back</button>
        </div>
    </div>
</div>
<script>
// ── Stock badge patch ─────────────────────────────────────
// Intercepts fetch calls to test.php?get_products to inject stock badges
// and enforces quantity limits at add-to-cart / buy-now based on live stock.
(function(){
  const _fetch = window.fetch;
  window.fetch = function(url, opts) {
    const p = _fetch.apply(this, arguments);
    if (typeof url === 'string' && url.includes('get_products')) {
      p.then(r => r.clone().json()).then(data => {
        if (data && data.products) {
          // Store stock map globally so main.js can reference it
          window._stockMap = {};
          data.products.forEach(p => { window._stockMap[p.id] = p.stock; });
          // After a tick, add stock badges to rendered cards
          setTimeout(_injectStockBadges, 400);
          setTimeout(_injectStockBadges, 1200); // retry in case render is slow
        }
      }).catch(()=>{});
    }
    return p;
  };

  function _injectStockBadges() {
    if (!window._stockMap) return;
    // Cards typically have data-id or data-product-id attribute, or we find by title
    // Most common pattern: card element with data-id attribute
    document.querySelectorAll('[data-id],[data-product-id]').forEach(card => {
      const pid = parseInt(card.dataset.id || card.dataset.productId);
      if (!pid || isNaN(pid)) return;
      const stock = window._stockMap[pid];
      if (stock === undefined) return;
      if (card.querySelector('.stock-badge-injected')) return; // already added
      const badge = document.createElement('div');
      badge.className = 'stock-badge-injected';
      badge.style.cssText = 'position:absolute;top:8px;left:8px;z-index:10;font-size:10px;font-weight:800;padding:2px 8px;border-radius:20px;pointer-events:none;';
      if (stock === 0) {
        badge.style.background = '#ef4444'; badge.style.color = '#fff';
        badge.textContent = 'Out of Stock';
      } else if (stock <= 5) {
        badge.style.background = '#f59e0b'; badge.style.color = '#fff';
        badge.textContent = 'Low: ' + stock + ' left';
      } else {
        badge.style.background = 'rgba(34,197,94,0.9)'; badge.style.color = '#fff';
        badge.textContent = stock + ' in stock';
      }
      // ensure card has position for absolute child
      const cs = getComputedStyle(card);
      if (cs.position === 'static') card.style.position = 'relative';
      card.appendChild(badge);
    });
  }

  // Also observe DOM for late-rendered cards
  const obs = new MutationObserver(() => { if(window._stockMap) _injectStockBadges(); });
  obs.observe(document.body, { childList: true, subtree: true });
})();

// Order Received button is now handled directly in main.js
</script>
<script src="main.js"></script>
</body>
</html>