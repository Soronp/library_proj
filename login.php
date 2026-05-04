<?php
session_start();
require_once "db.php";

// Enable MySQLi exceptions (VERY useful for debugging)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    try {
        $stmt = $conn->prepare("SELECT user_id, name, role, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                // Set session
                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["role"] = $user["role"];
                $_SESSION["name"] = $user["name"];

                // ✅ IMPORTANT: relative redirect (NOT /dashboard.php)
                header("Location: dashboard.php");
                exit();

            } else {
                $message = "Invalid password";
            }
        } else {
            $message = "User not found";
        }

    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

<h2>Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<p><?php echo $message; ?></p>

<a href="register.php">Register</a>

</div>

</body>
</html>