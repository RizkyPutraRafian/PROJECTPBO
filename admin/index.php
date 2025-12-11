<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Hitung data ---
$jUser     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM user"))['total'];
$jWisata   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM wisata"))['total'];
$jKategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori"))['total'];

// --- Ambil data wisata ---
$wisataQuery = mysqli_query($conn, "
    SELECT w.*, k.kategori
    FROM wisata w
    JOIN kategori k ON w.id_kategori = k.id_kategori
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<style>
    body {
        margin: 0;
        display: flex;
        font-family: Arial, sans-serif;
        background: #f5f6fa;
    }

    /* SIDEBAR */
    .sidebar {
        width: 230px;
        background: #2c3e50;
        height: 100vh;
        padding-top: 30px;
        color: white;
        position: fixed;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: white;
        text-decoration: none;
        margin-bottom: 8px;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: #34495e;
    }

    /* CONTENT */
    .content {
        margin-left: 250px;
        padding: 20px;
        width: calc(100% - 250px);
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        margin-bottom: 25px;
    }

    .cards {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }

    .card {
        flex: 1;
        background: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .card h3 {
        margin: 0;
        color: #2c3e50;
    }

    .card p {
        font-size: 30px;
        margin-top: 10px;
        font-weight: bold;
        color: #27ae60;
    }

    /* TABLE */
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
        table-layout: fixed; /* BIAR KOLOMnNYA RAPI */
    }

    th, td {
        padding: 14px;
        border-bottom: 1px solid #ddd;
        text-align: left;
        vertical-align: top; /* TEKS JADI RATA DAN RAPI */
    }

    th {
        background: #2c3e50;
        color: white;
    }

    tr:hover {
        background: #f1f1f1;
    }
</style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>ADMIN PANEL</h2>
        <a href="index.php">Dashboard</a>
        <a href="wisata.php">Data Wisata</a>
        <a href="favorite.php">Data Favorite</a>
        <a href="user.php">Data User</a>
        <a href="../logout.php" style="background:#e74c3c;">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="top-bar">
            <h2>Dashboard Admin</h2>
            <p>Halo, <?= $_SESSION['username'] ?> 👋</p>
        </div>

        <!-- CARDS -->
        <div class="cards">
            <div class="card">
                <h3>Total User</h3>
                <p><?= $jUser ?></p>
            </div>

            <div class="card">
                <h3>Total Wisata</h3>
                <p><?= $jWisata ?></p>
            </div>

            <div class="card">
                <h3>Total Kategori</h3>
                <p><?= $jKategori ?></p>
            </div>
        </div>

        <!-- TABEL WISATA -->
        <h3>Data Tempat Wisata</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Wisata</th>
                <th>Kategori</th>
                <th>Lokasi</th>
            </tr>

            <?php $no = 1; while ($w = mysqli_fetch_assoc($wisataQuery)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $w['nama_wisata'] ?></td>
                <td><?= $w['kategori'] ?></td>
                <td><?= $w['lokasi'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

    </div>

</body>
</html>
