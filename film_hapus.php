<?php
include 'config/koneksi.php';
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM tb_film WHERE id_film='$id'");

header("Location: film_tampil.php?status=hapus");
?>