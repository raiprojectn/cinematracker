<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie</title>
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
                
                <h2 class="page-title text-center">Add Movie</h2>
                <p class="page-subtitle text-center mb-4">Add a new film to your collection</p>

                <div class="form-container">
                    <form action="film_simpan.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Movie Code</label>
                            <input type="text" name="kode_film" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="judul_film" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Release Year</label>
                            <input type="number" name="tahun_rilis" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" name="durasi" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <input type="number" step="0.1" name="rating" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Synopsis</label>
                            <textarea name="sinopsis" rows="5" class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Poster</label>
                            <input type="file" name="poster" class="form-control" required>
                        </div>

                        <div class="pt-2 text-center">
                            <button type="submit" class="btn btn-green px-4 me-2">Save</button>
                            <a href="film_tampil.php" class="btn btn-secondary px-4">Cancel</a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>