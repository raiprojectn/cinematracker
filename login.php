<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login CineTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body class="login-body">

    <div class="login-card text-white">
        <div class="text-center mb-4">
            <h1 class="logo-title mb-1">CineTrack</h1>
            <p class="text-muted small">Manage and organize your movie library</p>
        </div>

        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small text-uppercase text-light">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required autocomplete="off">
            </div>

            <div class="mb-4">
                <label class="form-label small text-uppercase text-light">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-warning w-100 py-2 mt-2">Sign In</button>
        </form>
    </div>

</body>
</html>