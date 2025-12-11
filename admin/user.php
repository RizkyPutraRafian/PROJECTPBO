<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM user ORDER BY id_user ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data User</title>

<style>
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #ddd; }
th { background:#2c3e50; color:white; }
.action-btn { padding:6px 10px; border-radius:6px; text-decoration:none; }
.edit { background:#3498db; color:white; }
.delete { background:#e74c3c; color:white; }
</style>
</head>

<body>

<h2>Data User</h2>

<table>
    <tr>
        <th>No</th>
        <th>Username</th>
        <th>Email</th>
        <th>Lahir</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($u = mysqli_fetch_assoc($query)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $u['username'] ?></td>
        <td><?= $u['email'] ?></td>
        <td><?= $u['birth_date'] ?></td>
        <td><?= $u['role'] ?></td>
        <td>
            <a href="user_edit.php?id=<?= $u['id_user'] ?>" class="action-btn edit">Edit</a>
            <a href="user_delete.php?id=<?= $u['id_user'] ?>" class="action-btn delete" onclick="return confirm('Hapus user ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
