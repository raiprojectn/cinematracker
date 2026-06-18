<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM tb_film");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand logo" href="#">Cinemas</a>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="film_tambah.php" class="btn btn-green">Add Film</a>
                <a href="laporan_pdf.php" class="btn btn-orange">Export PDF</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Films Collection</h2>
        <p class="movie-info">Manage and organize your movie library.</p>

        <div class="row mt-4">
            <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card movie-card">
                        <img src="uploads/<?= $data['poster']; ?>" class="card-img-top poster" alt="Poster">
                        
                        <div class="card-body">
                            <div class="movie-title">
                                <?= $data['judul_film']; ?>
                            </div>
                            
                            <div class="movie-info">
                                <?= $data['genre']; ?> • <?= $data['tahun_rilis']; ?>
                            </div>

                            <span class="text-warning small" style="cursor: pointer; display: inline-block; margin: 8px 0;" data-bs-toggle="modal" data-bs-target="#sinopsisModal<?= $data['id_film']; ?>">
                                Lihat Sinopsis
                            </span>

                            <div class="rating">
                                Rating <?= $data['rating']; ?>
                            </div>
                            
                            <div class="mt-3">
                                <a href="film_edit.php?id=<?= $data['id_film']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="film_hapus.php?id=<?= $data['id_film']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this movie?')">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="sinopsisModal<?= $data['id_film']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?= $data['judul_film']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p class="text-muted small">Genre: <?= $data['genre']; ?> | Tahun: <?= $data['tahun_rilis']; ?></p>
                                <hr>
                                <h6><b>Sinopsis:</b></h6>
                                <p style="text-align: justify; line-height: 1.5;">
                                    <?= nl2br($data['sinopsis']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    <?php if(isset($_GET['status'])) : ?>
        <?php if($_GET['status'] == "tambah") : ?>
            toastr.success("Movie added successfully");
        <?php elseif($_GET['status'] == "edit") : ?>
            toastr.info("Movie updated successfully");
        <?php elseif($_GET['status'] == "hapus") : ?>
            toastr.warning("Movie deleted successfully");
        <?php endif; ?>
    <?php endif; ?>
</script>
</body>
</html>