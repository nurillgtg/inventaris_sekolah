<?php
require 'auth.php';
require 'config/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM inventaris WHERE id = $id")->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = $_POST['nama'];
    $jumlah  = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi  = $_POST['lokasi'];
    $tanggal_peminjaman = $_POST['tanggal_peminjaman'];
    $tanggal_pengembalian = $_POST['tanggal_pengembalian'];

    $query = "UPDATE inventaris 
              SET nama_barang = '$nama', jumlah = $jumlah, kondisi = '$kondisi', lokasi = '$lokasi', 
                  tanggal_peminjaman = '$tanggal_peminjaman', tanggal_pengembalian = '$tanggal_pengembalian' 
              WHERE id = $id";

    if ($conn->query($query) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Edit Barang Inventaris</h3>
  <form method="POST">
    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama" value="<?= $data['nama_barang'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jumlah</label>
      <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kondisi</label>
      <select name="kondisi" class="form-control" required>
        <option value="Baik" <?= $data['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
        <option value="Rusak" <?= $data['kondisi'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Lokasi</label>
      <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tanggal Peminjaman</label>
      <input type="date" name="tanggal_peminjaman" value="<?= $data['tanggal_peminjaman'] ?>" class="form-control">
    </div>
    <div class="mb-3">
      <label>Tanggal Pengembalian</label>
      <input type="date" name="tanggal_pengembalian" value="<?= $data['tanggal_pengembalian'] ?>" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
