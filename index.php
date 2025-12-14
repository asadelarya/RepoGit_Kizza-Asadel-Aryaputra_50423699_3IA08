<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>
</head>
<body>
<h2>Data Mahasiswa</h2>
<a href="tambah.php">Tambah Data</a>
<table border="1" cellpadding="5">
<tr>
<th>ID</th>
<th>Nama</th>
<th>Jurusan</th>
<th>Aksi</th>
</tr>
<?php
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
<td><?= $d['id']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['jurusan']; ?></td>
<td>
<a href="edit.php?id=<?= $d['id']; ?>">Edit</a> |
<a href="hapus.php?id=<?= $d['id']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</body>
</html>