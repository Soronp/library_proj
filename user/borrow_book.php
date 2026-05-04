<?php
require_once "../includes/auth.php";
requireRole("user");
require_once "../db.php";

if (!isset($_GET["book_id"])) {
    header("Location: view_books.php");
    exit();
}

$book_id = $_GET["book_id"];
$user_id = $_SESSION["user_id"];

$message = "";

try {
    $stmt = $conn->prepare("INSERT INTO borrow (user_id, book_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();

    $message = "Book borrowed successfully!";

} catch (mysqli_sql_exception $e) {
    // This catches trigger errors (like no copies available)
    $message = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
</head>
<body>

<h2>Borrow Book</h2>

<p><?php echo $message; ?></p>

<a href="view_books.php">Back to Books</a><br>
<a href="my_books.php">My Books</a>

</body>
</html>