<?php
session_start();
require_once '../config/database.php';
require_once '../classes/peminjaman.php';
require_once '../classes/Auth.php';

// Cek login dan role warek
Auth::checkLogin();
if (!Auth::isWarek()) {
    echo "Akses ditolak.";
    exit();
}

// Koneksi DB
$database = new Database();
$db = $database->getConnection();
$peminjaman = new Peminjaman($db);

// Tangani aksi approve/reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    if ($action == 'approve') {
        $peminjaman->updateStatus($id, 'dikonfirmasi');
    } elseif ($action == 'reject') {
        $peminjaman->updateStatus($id, 'dibatalkan');
    }

    header("Location: warek_dashboard.php");
    exit();
}

// Ambil semua peminjaman yang sudah disetujui admin (atau sesuai logika)
$stmt = $peminjaman->readByStatus('diproses'); // pastikan method ini ada di class Peminjaman
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Warek</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 40px;
        background: #f4f4f4;
    }
    h2 {
        color: #03626f;
    }
    a {
        text-decoration: none;
        color: #03626f;
        font-weight: bold;
    }
    a:hover {
        text-decoration: underline;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        background: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }
    th {
        background: #03626f;
        color: #fff;
    }
    tr:nth-child(even) {
        background: #f8f8f8;
    }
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
    button, .aksi-link {
        padding: 5px 10px;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        font-weight: bold;
        text-decoration: none;
    }
    .aksi-link.approve { background: #38a169; color: #fff; }
    .aksi-link.reject { background: #e53e3e; color: #fff; }
    .aksi-link.approve:hover { background: #2f855a; }
    .aksi-link.reject:hover { background: #c53030; }
</style>
</head>
<body>

<h2>Persetujuan Peminjaman Ruang - Warek</h2>
<a href="dashboard.php">⬅ Kembali Dashboard</a>

<table>
    <tr>
        <th>Nama</th>
        <th>Ruang</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['nama_ruangan'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['tanggal_pinjam'] ?? '-') ?></td>
            <td><?= htmlspecialchars(($row['waktu_mulai'] ?? '-') . ' - ' . ($row['waktu_selesai'] ?? '-')) ?></td>
            <td><span class="status <?= htmlspecialchars($row['status'] ?? '') ?>"><?= htmlspecialchars($row['status'] ?? '-') ?></span></td>
            <td>
                <?php if (($row['status'] ?? '') == 'diproses'): ?>
                    <a class="aksi-link approve" href="?action=approve&id=<?= $row['id_peminjaman'] ?>">Disetujui</a>
                    <a class="aksi-link reject" href="?action=reject&id=<?= $row['id_peminjaman'] ?>">Dibatalkan</a>
                <?php else: ?>
                    <?= htmlspecialchars($row['status'] ?? '-') ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
