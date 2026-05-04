<?php
require_once "../includes/auth.php";
requireRole("admin");
require_once "../db.php";

// Handle delete
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];

    $stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_books.php");
    exit();
}

// Fetch books
$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
</head>
<body>

<h2>All Books</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Copies</th>
        <th>File</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row["book_id"]; ?></td>
        <td><?php echo $row["title"]; ?></td>
        <td><?php echo $row["author"]; ?></td>
        <td><?php echo $row["available_copies"]; ?></td>

        <td>
            <?php if ($row["file_path"]): ?>
                <a href="../<?php echo $row["file_path"]; ?>" target="_blank">View</a>
            <?php else: ?>
                No File
            <?php endif; ?>
        </td>

        <td>
            <a href="manage_books.php?delete=<?php echo $row["book_id"]; ?>" 
               onclick="return confirm('Delete this book?');">
               Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<br>
<a href="add_book.php">Add New Book</a><br>
<a href="../logout.php">Logout</a>

</body>
</html>