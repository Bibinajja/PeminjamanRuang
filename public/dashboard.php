<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/Database.php';

// Ambil data user dari session
$user = $_SESSION['user'];
$id_user = $user['id_user'];

$database = new Database();
$db = $database->getConnection();

// Ambil daftar peminjaman ruang berdasarkan user login
$query = "SELECT p.id_peminjaman, r.nama_ruangan, p.tanggal_pinjam, p.waktu_mulai, 
                 p.waktu_selesai, p.status, p.keperluan
          FROM peminjaman p
          JOIN ruangan r ON p.id_ruangan = r.id_ruangan
          WHERE p.id_user = :id_user
          ORDER BY p.created_at DESC";

$stmt = $db->prepare($query);
$stmt->bindParam(':id_user', $id_user);
$stmt->execute();
$peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    h2 { color: #03626f; }
    h3 { margin-top: 40px; color: #03626f; }
    ul { padding: 0; list-style: none; margin-bottom: 20px; }
    ul li { display: inline-block; margin-right: 10px; }
    ul li a { text-decoration: none; background: #4CAF50; color: #fff; padding: 8px 15px; border-radius: 5px; }
    ul li a:hover { background: #45a049; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th { background: #03626f; color: white; }
    tr:nth-child(even) { background: #f8f8f8; }
    .status {
      padding: 5px 10px;
      border-radius: 5px;
      font-weight: bold;
      text-transform: capitalize;
    }
    .status.ditunda { background: #f7c948; color: #000; }
    .status.diproses { background: #4098d7; color: #fff; }
    .status.dikonfirmasi { background: #38a169; color: #fff; }
    .status.dibatalkan { background: #e53e3e; color: #fff; }
    .status.selesai { background: #718096; color: #fff; }
  </style> 
</head>
<body>

<h2>Selamat datang, <?= htmlspecialchars($user['nama_lengkap'] ?? '-') ?>!</h2>
<p>Role Anda: <?= htmlspecialchars($user['role'] ?? '-') ?></p>

<ul>
  <li><a href="form_peminjaman.php">Ajukan Peminjaman</a></li>
  <li><a href="logout.php">logout</a></li>
</ul>

<h3>Daftar Peminjaman Anda</h3>

<table>
  <tr>
    <th>No</th>
    <th>Nama Ruangan</th>
    <th>Tanggal</th>
    <th>Waktu Mulai</th>
    <th>Waktu Selesai</th>
    <th>Keperluan</th>
    <th>Status</th>
  </tr>
  <?php if (!empty($peminjaman)): ?>
    <?php foreach ($peminjaman as $i => $row): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row['nama_ruangan'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['tanggal_pinjam'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['waktu_mulai'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['waktu_selesai'] ?? '-') ?></td>
        <td><?= htmlspecialchars($row['keperluan'] ?? '-') ?></td>
        <td><span class="status <?= htmlspecialchars($row['status'] ?? '') ?>"><?= htmlspecialchars($row['status'] ?? '-') ?></span></td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr><td colspan="7" style="text-align:center;">Belum ada data peminjaman</td></tr>
  <?php endif; ?>
</table>

</body>
</html>
