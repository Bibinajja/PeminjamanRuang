<?php
session_start();
include_once '../config/database.php';
include_once '../classes/peminjaman.php';
include_once '../classes/ruangan.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$ruangan = new Ruangan($db);
$ruangList = $ruangan->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
        }
        h2 { color: #03626f; margin-bottom: 20px; }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 500px;
        }
        label { display: block; margin-top: 10px; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="date"], input[type="time"], select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea { height: 80px; resize: vertical; }
        button {
            margin-top: 15px;
            padding: 10px 20px;
            background: #03626f;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #024f57; }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #03626f;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<h2>Form Peminjaman Ruangan</h2>

<form action="proses_peminjaman.php" method="POST">
    <label>Nama Ruangan:</label>
    <select name="id_ruangan" required>
        <option value="">--Pilih Ruangan--</option>
        <?php while ($row = $ruangList->fetch(PDO::FETCH_ASSOC)) { ?>
            <option value="<?= htmlspecialchars($row['id_ruangan']) ?>"><?= htmlspecialchars($row['nama_ruangan']) ?></option>
        <?php } ?>
    </select>

    <label>Tanggal Mulai:</label>
    <input type="date" name="tanggal_pinjam" required>

    <label>Waktu Mulai:</label>
    <input type="time" name="waktu_mulai" required>

    <label>Tanggal Selesai:</label>
    <input type="date" name="tanggal_selesai" required>

    <label>Waktu Selesai:</label>
    <input type="time" name="waktu_selesai" required>

    <label>Keperluan:</label>
    <textarea name="keperluan" required></textarea>

    <button type="submit">Ajukan Peminjaman</button>
</form>

<a href="dashboard.php">Kembali ke Dashboard</a>
</body>
</html>
