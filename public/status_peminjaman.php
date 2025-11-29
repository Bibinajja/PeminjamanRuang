<?php
ob_start();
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

$peminjaman = new Peminjaman($db);
$ruangan = new Ruangan($db);

// Tandai selesai
if (isset($_GET['selesai'])) {
    $id = $_GET['selesai'];
    if ($peminjaman->markAsSelesai($id)) {
        $_SESSION['notif'] = "Status peminjaman ruang telah diperbarui menjadi: selesai";

        // Update ruangan jadi tersedia
        $list = $peminjaman->getByUser($_SESSION['user']['id_user']);
        while($row = $list->fetch(PDO::FETCH_ASSOC)) {
            if($row['id_peminjaman'] == $id){
                $ruangan->id_ruangan = $row['id_ruangan'];
                $ruangan->updateStatus('tersedia');
            }
        }
    } else {
        $_SESSION['notif'] = "Gagal memperbarui status peminjaman.";
    }
    header("Location: status_peminjaman.php");
    exit();
}

$list = $peminjaman->getByUser($_SESSION['user']['id_user']);
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Peminjaman Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f4f4;
        }
        h2 {
            color: #03626f;
        }
        p.notif {
            background: #d1f0d1;
            padding: 10px;
            border-left: 5px solid #38a169;
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
        .status.selesai { background: #718096; color: #fff; }

        a {
            text-decoration: none;
            color: #03626f;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        button {
            padding: 6px 12px;
            background: #03626f;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #024c57;
        }
    </style>
</head>
<body>
<h2>Status Peminjaman Ruangan</h2>

<?php
if (isset($_SESSION['notif'])) {
    echo "<p class='notif'>" . htmlspecialchars($_SESSION['notif']) . "</p>";
    unset($_SESSION['notif']);
}
?>

<table>
    <tr>
        <th>Nama Ruangan</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Keperluan</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $list->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_ruangan']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_pinjam']); ?> - <?= htmlspecialchars($row['tanggal_selesai']); ?></td>
            <td><?= htmlspecialchars($row['waktu_mulai']); ?> - <?= htmlspecialchars($row['waktu_selesai']); ?></td>
            <td><?= htmlspecialchars($row['keperluan']); ?></td>
            <td><span class="status <?= htmlspecialchars($row['status']); ?>"><?= $row['status']; ?></span></td>
            <td>
                <?php if ($row['status'] == 'dikonfirmasi') { ?>
                    <a href="?selesai=<?= $row['id_peminjaman']; ?>">Tandai Selesai</a>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<br>
<a href="dashboard.php">⬅ Kembali ke Dashboard</a>
</body>
</html>
