<?php
require_once "../includes/auth.php";
requireRole("user");
require_once "../db.php";

$user_id = $_SESSION["user_id"];

// JOIN query to fetch user's borrowed books
$stmt = $conn->prepare("
    SELECT borrow.borrow_id, books.title, books.author, borrow.borrow_date, borrow.return_date
    FROM borrow
    JOIN books ON borrow.book_id = books.book_id
    WHERE borrow.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Books</title>
</head>
<body>

<h2>My Borrowed Books</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Borrow Date</th>
        <th>Return Date</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row["borrow_id"]; ?></td>
        <td><?php echo htmlspecialchars($row["title"]); ?></td>
        <td><?php echo htmlspecialchars($row["author"]); ?></td>
        <td><?php echo $row["borrow_date"]; ?></td>
        <td>
            <?php echo $row["return_date"] ? $row["return_date"] : "Not Returned"; ?>
        </td>

        <td>
            <?php if (!$row["return_date"]): ?>
                <a href="return_book.php?borrow_id=<?php echo $row["borrow_id"]; ?>">
                    Return
                </a>
            <?php else: ?>
                —
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<br>
<a href="view_books.php">Back to Books</a><br>
<a href="../logout.php">Logout</a>

</body>
</html>