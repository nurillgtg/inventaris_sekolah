<?php
require 'auth.php';
require 'config/db.php';

// Ambil data inventaris dari database, termasuk tanggal peminjaman dan pengembalian
$query = "SELECT id, nama_barang, jumlah, kondisi, lokasi, tanggal_peminjaman, tanggal_pengembalian FROM inventaris";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Dashboard Inventaris</h3>
  <a href="tambah.php" class="btn btn-primary mb-3">Tambah Barang</a>
  <a href="logout.php" class="btn btn-danger mb-2 float-end">Logout</a>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Kondisi</th>
        <th>Lokasi</th>
        <th>Tanggal Peminjaman</th>
        <th>Tanggal Pengembalian</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= htmlspecialchars($row['kondisi']); ?></td>
            <td><?= htmlspecialchars($row['lokasi']); ?></td>
            <td><?= $row['tanggal_peminjaman'] ? htmlspecialchars($row['tanggal_peminjaman']) : '-'; ?></td>
            <td><?= $row['tanggal_pengembalian'] ? htmlspecialchars($row['tanggal_pengembalian']) : '-'; ?></td>
            <td>
              <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center">Tidak ada data.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
