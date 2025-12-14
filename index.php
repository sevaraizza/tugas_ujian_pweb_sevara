<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Note App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>NoteAPP</h2>

<form action="" method="POST">
    <input type="text" name="title" placeholder="Judul catatan..." required>
    <textarea name="content" placeholder="Isi catatan..." required></textarea>
    <button name="save">Simpan</button>
</form>

<hr>

<h2>Daftar Catatan</h2>

<?php
if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    mysqli_query($conn, "INSERT INTO notes (title, content) VALUES ('$title', '$content')");
    header("Location: index.php");
}
?>

<table border="1" cellpadding="10">
    <tr>
        <th>Judul</th>
        <th>Isi</th>
        <th>Aksi</th>
    </tr>

    <?php
    $notes = mysqli_query($conn, "SELECT * FROM notes ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($notes)) {
    ?>
    <tr>
        <td><?= $row['title'] ?></td>
        <td><?= $row['content'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus catatan?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
