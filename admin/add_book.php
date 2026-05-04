<?php
require_once "../includes/auth.php";
requireRole("admin");
require_once "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $author = $_POST["author"];
    $copies = $_POST["copies"];

    $file_path = NULL;

    // Handle file upload
    if (isset($_FILES["file"]) && $_FILES["file"]["error"] == 0) {
        $filename = time() . "_" . basename($_FILES["file"]["name"]);
        $target = "../uploads/" . $filename;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target)) {
            $file_path = "uploads/" . $filename;
        }
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO books (title, author, available_copies, file_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $title, $author, $copies, $file_path);

    if ($stmt->execute()) {
        $message = "Book added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>

<h2>Add Book</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Title" required><br><br>
    <input type="text" name="author" placeholder="Author" required><br><br>
    <input type="number" name="copies" placeholder="Available Copies" required><br><br>
    
    <input type="file" name="file"><br><br>

    <button type="submit">Add Book</button>
</form>

<p><?php echo $message; ?></p>

<a href="manage_books.php">View Books</a><br>
<a href="../logout.php">Logout</a>

</body>
</html>