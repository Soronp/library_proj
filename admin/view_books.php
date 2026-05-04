<?php
require_once "../includes/auth.php";
requireRole("admin");
require_once "../db.php";

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books (Admin)</title>
</head>
<body>

<h2>All Books (Admin View)</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Copies</th>
        <th>File</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row["book_id"]; ?></td>
        <td><?php echo htmlspecialchars($row["title"]); ?></td>
        <td><?php echo htmlspecialchars($row["author"]); ?></td>
        <td><?php echo $row["available_copies"]; ?></td>

        <td>
            <?php if ($row["file_path"]): ?>
                <a href="../<?php echo $row["file_path"]; ?>" target="_blank">View</a>
            <?php else: ?>
                No File
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<br>
<a href="add_book.php">Add Book</a><br>
<a href="manage_books.php">Manage Books</a><br>
<a href="view_borrow.php">View Borrow Records</a><br>
<a href="../logout.php">Logout</a>

</body>
</html>