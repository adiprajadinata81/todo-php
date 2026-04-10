<?php
include 'koneksi.php';

// Tambah data
if (isset($_POST['tambah'])) {
    $title = $_POST['title'];
    mysqli_query($conn, "INSERT INTO todos (title) VALUES ('$title')");
    header("Location: index.php");
}

// Ambil data
$data = mysqli_query($conn, "SELECT * FROM todos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
</head>
<body>

<h2>To Do List</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Masukkan kegiatan..." required>
    <button type="submit" name="tambah">Tambah</button>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Kegiatan</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['title'] ?></td>
        <td><?= $row['status'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>