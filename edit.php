<?php
include "db.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM notes WHERE id=$id");
$note = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn, "UPDATE notes SET title='$title', content='$content' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Catatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Catatan</h2>

<form method="POST">
    <input type="text" name="title" value="<?= $note['title'] ?>" required>
    <textarea name="content" required><?= $note['content'] ?></textarea>
    <button name="update">Update</button>
</form>

</body>
</html>
