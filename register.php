<?php
require 'config/db.php';
session_start();

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Validasi input
    if (empty($username) || empty($password) || empty($confirm)) {
        $error = "Semua field harus diisi.";
    } elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak cocok.";
    } else {
        // Cek apakah username sudah ada
        $check = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            $error = "Username sudah terdaftar.";
        } else {
            // Simpan user baru dengan password MD5
            $hashed = md5($password); // CATATAN: Gunakan password_hash() di aplikasi asli
            $insert = "INSERT INTO users (username, password) VALUES ('$username', '$hashed')";

            if ($conn->query($insert)) {
                $success = "Registrasi berhasil. Silakan login.";
            } else {
                $error = "Gagal registrasi. Silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <h3 class="text-center mb-4">Register</h3>

        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

        <form method="POST">
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
          <button class="btn btn-success w-100">Daftar</button>
        </form>

        <p class="text-center mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
      </div>
    </div>
  </div>
</body>
</html>
