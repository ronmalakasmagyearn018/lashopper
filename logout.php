<?php
session_start();

// Destroy the session completely
session_destroy();

// Clear all session variables
$_SESSION = [];

// Redirect back to main page
header("Location: test.php?auth=login");
exit;
?>
