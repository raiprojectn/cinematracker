<?php
include 'config/koneksi.php';

$kode_film = $_POST['kode_film'];
$judul_film = $_POST['judul_film'];
$genre = $_POST['genre'];
$tahun_rilis = $_POST['tahun_rilis'];
$durasi = $_POST['durasi'];
$rating = $_POST['rating'];
$sinopsis = $_POST['sinopsis'];

$nama_file = $_FILES['poster']['name'];
$tmp_file = $_FILES['poster']['tmp_name'];

move_uploaded_file($tmp_file, "uploads/" . $nama_file);

mysqli_query($conn, "INSERT INTO tb_film (kode_film, judul_film, genre, tahun_rilis, durasi, rating, sinopsis, poster) VALUES ('$kode_film', '$judul_film', '$genre', '$tahun_rilis', '$durasi', '$rating', '$sinopsis', '$nama_file')");

header("Location: film_tampil.php?status=tambah");
?>