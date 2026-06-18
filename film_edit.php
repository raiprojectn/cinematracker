<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tb_film WHERE id_film='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand logo" href="#">Cinemas</a>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="film_tampil.php" class="btn btn-orange">Movies</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-center">
            <div class="w-100" style="max-width: 600px;">
                
                <h2 class="page-title text-center">Edit Movie</h2>
                <p class="page-subtitle text-center mb-4">Update movie information</p>

                <div class="form-container">
                    <form action="film_update.php" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="id_film" value="<?= $data['id_film']; ?>">
                        <input type="hidden" name="poster_lama" value="<?= $data['poster']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Movie Code</label>
                            <input type="text" name="kode_film" class="form-control" value="<?= $data['kode_film']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="judul_film" class="form-control" value="<?= $data['judul_film']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" value="<?= $data['genre']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Release Year</label>
                            <input type="number" name="tahun_rilis" class="form-control" value="<?= $data['tahun_rilis']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" name="durasi" class="form-control" value="<?= $data['durasi']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <input type="number" step="0.1" name="rating" class="form-control" value="<?= $data['rating']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Synopsis</label>
                            <textarea name="sinopsis" rows="5" class="form-control"><?= $data['sinopsis']; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Current Poster</label>
                            <br>
                            <img src="uploads/<?= $data['poster']; ?>" width="150" class="rounded mb-3">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Poster (optional)</label>
                            <input type="file" name="poster" class="form-control">
                        </div>

                        <div class="pt-2 text-center">
                            <button type="submit" class="btn btn-green px-4 me-2">Update</button>
                            <a href="film_tampil.php" class="btn btn-secondary px-4">Cancel</a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>