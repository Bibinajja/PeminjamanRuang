<?php
ob_start();
session_start();
include_once '../config/database.php';
include_once '../classes/peminjaman.php';
include_once '../classes/ruangan.php';

$message = ""; // untuk notifikasi

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $peminjaman = new Peminjaman($db);
    $ruangan = new Ruangan($db);

    $peminjaman->id_user = $_SESSION['user']['id_user'];
    $peminjaman->id_ruangan = $_POST['id_ruangan'] ?? null;
    $peminjaman->tanggal_pinjam = $_POST['tanggal_pinjam'] ?? null;
    $peminjaman->tanggal_selesai = $_POST['tanggal_selesai'] ?? null;
    $peminjaman->waktu_mulai = $_POST['waktu_mulai'] ?? null;
    $peminjaman->waktu_selesai = $_POST['waktu_selesai'] ?? null;
    $peminjaman->keperluan = $_POST['keperluan'] ?? null;
    $peminjaman->status = 'ditunda';

    if (!$peminjaman->id_ruangan || !$peminjaman->tanggal_pinjam || !$peminjaman->waktu_mulai) {
        $message = "Form tidak lengkap!";
    } else if ($peminjaman->create()) {
        $ruangan->id_ruangan = $peminjaman->id_ruangan;
        $ruangan->updateStatus('dipinjam');
        $message = "Peminjaman berhasil diajukan!";
    } else {
        $message = "Gagal mengajukan peminjaman!";
    }
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Proses Peminjaman</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 40px;
}
.container {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 {
    color: #03626f;
    text-align: center;
}
.message {
    margin: 20px 0;
    padding: 15px;
    border-radius: 5px;
    text-align: center;
    font-weight: bold;
}
.success { background: #38a169; color: #fff; }
.error { background: #e53e3e; color: #fff; }
a { display: inline-block; margin-top: 10px; text-decoration: none; color: #03626f; }
</style>
</head>
<body>
<div class="container">
    <h2>Proses Peminjaman Ruangan</h2>

    <?php if ($message): ?>
        <div class="message <?= strpos($message, 'berhasil') !== false ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
        <a href="status_peminjaman.php">Lihat Status Peminjaman</a>
    <?php else: ?>
        <p>Silakan submit form peminjaman melalui form sebelumnya.</p>
        <a href="form_peminjaman.php">Kembali ke Form</a>
    <?php endif; ?>
</div>
</body>
</html>
