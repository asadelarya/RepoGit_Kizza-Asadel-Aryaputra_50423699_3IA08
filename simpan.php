<?php
include 'db.php';
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
mysqli_query($conn, "INSERT INTO mahasiswa VALUES('', '$nama', '$jurusan')");
header("location:index.php");
?>