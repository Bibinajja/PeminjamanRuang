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

// Persetujuan peminjaman
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    if ($action == 'setujui') {
        $peminjaman->updateStatus($id, 'dikonfirmasi'); // diteruskan ke Warek
    } elseif ($action == 'batal') {
        $peminjaman->updateStatus($id, 'dibatalkan');
    }
    header("Location: admin_dashboard.php");
    exit();
}

$stmt = $peminjaman->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        h2, h3 { color: #333; }
        .nav { margin-bottom: 20px; }
        .nav a {
            margin-right: 10px;
            text-decoration: none;
            background: #4CAF50;
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
        }
        .nav a:hover { background: #45a049; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        a.action-btn { text-decoration: none; color: #fff; padding: 5px 10px; border-radius: 3px; }
        a.approve { background: #28a745; }
        a.reject { background: #dc3545; }
        a.approve:hover { background: #218838; }
        a.reject:hover { background: #c82333; }
    </style>
</head>
<body>
<h2>Dashboard Admin</h2>

<div class="nav">
    <a href="admin_dashboard.php">Peminjaman Ruang</a>
    <a href="admin_users.php">Kelola User</a>
    <a href="admin_laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<h3>Persetujuan Peminjaman Ruang</h3>
<table>
    <tr>
        <th>Nama</th>
        <th>Ruang</th>
        <th>Tanggal & Jam</th>
        <th>Status</th>
        <th>Aksi</th>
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
        <td>
            <?php if (isset($row['status']) && $row['status'] == 'ditunda'): ?>
                <a class="action-btn approve" href="?action=setujui&id=<?= $row['id_peminjaman'] ?>">Setujui</a>
                <a class="action-btn reject" href="?action=batal&id=<?= $row['id_peminjaman'] ?>">Batalkan</a>
            <?php else: ?>
                <?= isset($row['status']) ? htmlspecialchars($row['status']) : '-'; ?>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
