<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy session
session_destroy();

// Redirect to login (same root level)
header("Location: login.php");
exit();
?>