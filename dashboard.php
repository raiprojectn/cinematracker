<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$query_total = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_film");
$total = mysqli_fetch_assoc($query_total);
$query_genre = mysqli_query($conn, "SELECT genre, COUNT(*) AS jumlah FROM tb_film GROUP BY genre ORDER BY jumlah DESC LIMIT 1");
$genre = mysqli_fetch_assoc($query_genre);

$query_best = mysqli_query($conn, "SELECT judul_film, rating FROM tb_film ORDER BY rating DESC LIMIT 1");
$best = mysqli_fetch_assoc($query_best);

$query_durasi = mysqli_query($conn, "SELECT SUM(durasi) AS total_durasi FROM tb_film");
$durasi = mysqli_fetch_assoc($query_durasi);

$jam = floor($durasi['total_durasi'] / 60);
$menit = $durasi['total_durasi'] % 60;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <span class="logo">Cinemas</span>
        </div>
    </nav>

    <div class="container mt-5 text-center">
        <h2>Welcome back, <?= $_SESSION['username']; ?></h2>
        <p>Track, organize and discover movies.</p>

        <div class="row justify-content-center g-4 mt-3">

    <div class="col-md-3">
        <div class="card card-custom p-4">
            <h5>Total Movies</h5>
            <div class="stat-number"><?= $total['total']; ?></div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-4">
            <h5>Favorite Genre</h5>
            <p><?= $genre['genre']; ?></p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-4">
            <h5>Highest Rated</h5>
            <p><?= $best['judul_film']; ?></p>
            <small> <?= $best['rating']; ?></small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-custom p-4">
            <h5>Watch Time</h5>
            <p><?= $jam; ?> h <?= $menit; ?> min</p>
        </div>
    </div>

</div>
        <div class="mt-5">
            <a href="film_tampil.php" class="btn btn-green">Manage Movies</a>
            <a href="laporan_pdf.php" class="btn btn-orange">Export PDF</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

</body>
</html>