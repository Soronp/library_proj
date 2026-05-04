<?php
require_once "../includes/auth.php";
requireRole("admin");
require_once "../db.php";

// JOIN across users + books + borrow
$query = "
    SELECT 
        borrow.borrow_id,
        users.name AS user_name,
        users.email,
        books.title AS book_title,
        books.author,
        borrow.borrow_date,
        borrow.return_date
    FROM borrow
    JOIN users ON borrow.user_id = users.user_id
    JOIN books ON borrow.book_id = books.book_id
    ORDER BY borrow.borrow_date DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Records</title>
</head>
<body>

<h2>All Borrow Records</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Email</th>
        <th>Book</th>
        <th>Author</th>
        <th>Borrow Date</th>
        <th>Return Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row["borrow_id"]; ?></td>
        <td><?php echo htmlspecialchars($row["user_name"]); ?></td>
        <td><?php echo htmlspecialchars($row["email"]); ?></td>
        <td><?php echo htmlspecialchars($row["book_title"]); ?></td>
        <td><?php echo htmlspecialchars($row["author"]); ?></td>
        <td><?php echo $row["borrow_date"]; ?></td>
        <td>
            <?php echo $row["return_date"] ? $row["return_date"] : "Not Returned"; ?>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<br>
<a href="view_books.php">View Books</a><br>
<a href="manage_books.php">Manage Books</a><br>
<a href="../logout.php">Logout</a>

</body>
</html>