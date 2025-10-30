<?php
require 'auth.php';
require 'config/db.php';

// Debug koneksi database
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $jumlah = intval($_POST['jumlah']);
    $kondisi = trim($_POST['kondisi']);
    $lokasi = trim($_POST['lokasi']);

    // Validasi input
    if (empty($nama) || $jumlah <= 0 || empty($kondisi) || empty($lokasi)) {
        echo "Semua kolom harus diisi dengan benar.";
    } else {
        // Gunakan prepared statement
        $stmt = $conn->prepare("INSERT INTO inventaris (nama_barang, jumlah, kondisi, lokasi) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("Kesalahan pada prepared statement: " . $conn->error);
        }
        $stmt->bind_param("siss", $nama, $jumlah, $kondisi, $lokasi);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            echo "Gagal menambahkan data: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Barang Inventaris</h3>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kondisi</label>
      <select name="kondisi" class="form-control" required>
        <option value="">-- Pilih Kondisi --</option>
        <option value="Baik">Baik</option>
        <option value="Rusak">Rusak</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Lokasi</label>
      <input type="text" name="lokasi" class="form-control" required>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
