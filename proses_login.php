<?php
session_start();
include 'config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM tb_login WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['username'] = $data['username'];
    header("Location: dashboard.php");
    exit;
} else {
    echo "
    <script>
        alert('Login gagal');
        window.location='login.php';
    </script>
    ";
}
?>