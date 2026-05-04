<?php
require_once "../includes/auth.php";
requireRole("user");
require_once "../db.php";

if (!isset($_GET["borrow_id"])) {
    header("Location: my_books.php");
    exit();
}

$borrow_id = $_GET["borrow_id"];
$user_id = $_SESSION["user_id"];

$message = "";

// Step 1: Get book_id and check ownership
$stmt = $conn->prepare("
    SELECT book_id, return_date 
    FROM borrow 
    WHERE borrow_id = ? AND user_id = ?
");
$stmt->bind_param("ii", $borrow_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $message = "Invalid request.";
} else {
    $row = $result->fetch_assoc();

    if ($row["return_date"] !== NULL) {
        $message = "Book already returned.";
    } else {
        $book_id = $row["book_id"];

        // Step 2: Update return date
        $stmt = $conn->prepare("
            UPDATE borrow 
            SET return_date = NOW() 
            WHERE borrow_id = ?
        ");
        $stmt->bind_param("i", $borrow_id);
        $stmt->execute();

        // Step 3: Increase available copies
        $stmt = $conn->prepare("
            UPDATE books 
            SET available_copies = available_copies + 1 
            WHERE book_id = ?
        ");
        $stmt->bind_param("i", $book_id);
        $stmt->execute();

        $message = "Book returned successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
</head>
<body>

<h2>Return Book</h2>

<p><?php echo $message; ?></p>

<a href="my_books.php">Back to My Books</a><br>
<a href="view_books.php">View Books</a>

</body>
</html>