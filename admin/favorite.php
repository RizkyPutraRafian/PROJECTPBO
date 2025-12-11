<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$query = mysqli_query($conn, "
    SELECT f.*, u.username, w.nama_wisata 
    FROM favorite f
    JOIN user u ON f.id_user = u.id_user
    JOIN wisata w ON f.id_wisata = w.id_wisata
    ORDER BY f.tanggal_favorit DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Favorite</title>

<style>
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #ddd; }
th { background:#2c3e50; color:white; }
</style>

</head>
<body>

<h2>Data Favorite</h2>

<table>
    <tr>
        <th>No</th>
        <th>Username</th>
        <th>Nama Wisata</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    <?php $no=1; while($f = mysqli_fetch_assoc($query)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $f['username'] ?></td>
        <td><?= $f['nama_wisata'] ?></td>
        <td><?= $f['tanggal_favorit'] ?></td>
        <td><?= $f['Status'] ?></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
