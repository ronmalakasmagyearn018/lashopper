<?php
$host = 'localhost';
$db = 'lashopper';
$user = 'your_db_username';
$pass = 'your_db_password';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

if (isset($_GET['email']) && isset($_GET['token'])) {
    $email = $conn->real_escape_string($_GET['email']);
    $token = $conn->real_escape_string($_GET['token']);

    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND verification_token='$token'");

    if ($result->num_rows === 1) {
        $conn->query("UPDATE users SET is_verified=1, verification_token=NULL WHERE email='$email'");
        echo "Your email has been verified! You can now log in.";
    } else {
        echo "Invalid verification link.";
    }
} else {
    echo "Invalid request.";
}
?>