<?php
require_once '../config/database.php';
require_once '../classes/peminjaman.php';
require_once '../classes/Auth.php';

Auth::checkLogin();
if (!Auth::isAdmin()) {
    echo "Akses ditolak.";
    exit();
}

$database = new Database();
$db = $database->getConnection();
$peminjaman = new Peminjaman($db);
$stmt = $peminjaman->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        h2 { color: #333; }
        .nav a {
            margin-right: 10px;
            text-decoration: none;
            background: #4CAF50;
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
        }
        .nav a:hover { background: #45a049; }
        table { border-collapse: collapse; width: 100%; background: #fff; margin-top: 20px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
<h2>Laporan Peminjaman Ruang</h2>

<div class="nav">
    <a href="admin_dashboard.php">Kembali ke Dashboard</a>
</div>

<table>
    <tr>
        <th>Nama</th>
        <th>Ruang</th>
        <th>Tanggal & Jam</th>
        <th>Status</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><?= isset($row['nama_lengkap']) ? htmlspecialchars($row['nama_lengkap']) : '-'; ?></td>
        <td><?= isset($row['nama_ruangan']) ? htmlspecialchars($row['nama_ruangan']) : '-'; ?></td>
        <td>
            <?= isset($row['tanggal_pinjam']) ? htmlspecialchars($row['tanggal_pinjam']) : '-'; ?>
            <?= isset($row['waktu_mulai']) ? htmlspecialchars($row['waktu_mulai']) : ''; ?> - 
            <?= isset($row['waktu_selesai']) ? htmlspecialchars($row['waktu_selesai']) : ''; ?>
        </td>
        <td><?= isset($row['status']) ? htmlspecialchars($row['status']) : '-'; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
