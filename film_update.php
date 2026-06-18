<?php
include 'config/koneksi.php';

$id = $_POST['id_film'];
$kode = $_POST['kode_film'];
$judul = $_POST['judul_film'];
$genre = $_POST['genre'];
$tahun = $_POST['tahun_rilis'];
$durasi = $_POST['durasi'];
$rating = $_POST['rating'];
$sinopsis = $_POST['sinopsis'];
$poster_lama = $_POST['poster_lama'];

$nama_file = $_FILES['poster']['name'];
$tmp_file = $_FILES['poster']['tmp_name'];

if ($nama_file != '') {
    move_uploaded_file($tmp_file, "uploads/" . $nama_file);
} else {
    $nama_file = $poster_lama;
}

mysqli_query($conn, "UPDATE tb_film SET kode_film='$kode', judul_film='$judul', genre='$genre', tahun_rilis='$tahun', durasi='$durasi', rating='$rating', sinopsis='$sinopsis', poster='$nama_file' WHERE id_film='$id'");

header("Location: film_tampil.php?status=edit");
?>