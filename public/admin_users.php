<?php
require_once '../config/database.php';
require_once '../classes/User.php';
require_once '../classes/Auth.php';

Auth::checkLogin();
if (!Auth::isAdmin()) {
    echo "Akses ditolak.";
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Hapus user
if (isset($_GET['delete'])) {
    $user->id_user = $_GET['delete'];
    $user->delete();
    header("Location: admin_users.php");
    exit();
}

// Tambah/Edit user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user->id_user = $_POST['id_user'] ?? null;
    $user->nama_lengkap = $_POST['nama_lengkap'];
    $user->email = $_POST['email'];
    $user->no_hp = $_POST['no_hp'];
    $user->password = $_POST['password']; // plain password sesuai permintaan
    $user->role = $_POST['role'];

    if ($user->id_user) $user->update();
    else $User->create();

    header("Location: admin_users.php");
    exit();
}

// Ambil semua user
$users = $user->readAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola User</title>
</head>
<body>
<h2>Kelola User</h2>
<a href="admin_dashboard.php">Kembali Dashboard</a>
<table border="1" cellpadding="5">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>
    <?php while ($u = $users->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><?= htmlspecialchars($u['nama_lengkap']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['no_hp']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
        <td>
            <a href="admin_users.php?edit=<?= $u['id_user'] ?>">Edit</a> |
            <a href="admin_users.php?delete=<?= $u['id_user'] ?>" onclick="return confirm('Hapus user?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h3><?= isset($_GET['edit']) ? 'Edit User' : 'Tambah User' ?></h3>
<form method="POST">
    <input type="hidden" name="id_user" value="<?= $_GET['edit'] ?? '' ?>">
    Nama Lengkap: <input type="text" name="nama_lengkap" required><br>
    Email: <input type="email" name="email" required><br>
    No HP: <input type="text" name="no_hp" required><br>
    Password: <input type="text" name="password" required><br>
    Role:
    <select name="role" required>
        <option value="mahasiswa">Mahasiswa</option>
        <option value="dosen">Dosen</option>
        <option value="admin">Admin</option>
        <option value="warek">Warek</option>
    </select><br>
    <button type="submit">Simpan</button>
</form>
</body>
</html>
