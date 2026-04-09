<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
</head>
<body>

<h2>To-Do List</h2>

<form action="tambah.php" method="POST">
    <input type="text" name="task" placeholder="Masukkan tugas..." required>
    <button type="submit">Tambah</button>
</form>

<hr>

<?php
$result = mysqli_query($conn, "SELECT * FROM tasks");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>";
    
    if ($row['status'] == 1) {
        echo "<s>" . $row['task'] . "</s>";
    } else {
        echo $row['task'];
    }

    echo " 
    <a href='selesai.php?id=".$row['id']."'>✔</a>
    <a href='hapus.php?id=".$row['id']."'>❌</a>
    </p>";
}
?>

</body>
</html>