<?php
include 'db.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Mahasiswa</h2>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">
    Nama: <input type="text" name="nama" value="<?= $d['nama']; ?>"><br><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $d['jurusan']; ?>"><br><br>
    <button type="submit">Update</button>
</form>

</body>
</html>
