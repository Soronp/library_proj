<?php
require_once "includes/auth.php";

// Debug line (TEMPORARY — remove later)
echo "Dashboard reached<br>";

if ($_SESSION["role"] === "admin") {
    echo "Redirecting to admin...";  // DEBUG
    header("Location: admin/add_book.php");
    exit();
} elseif ($_SESSION["role"] === "user") {
    echo "Redirecting to user...";   // DEBUG
    header("Location: user/view_books.php");
    exit();
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>