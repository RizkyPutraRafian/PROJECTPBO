<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Ambil kategori ---
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// --- Proses Tambah Data ---
if (isset($_POST['tambah'])) {
    $nama   = $_POST['nama_wisata'];
    $lokasi = $_POST['lokasi'];
    $desk   = $_POST['deskripsi'];
    $kat    = $_POST['kategori'];

    // Upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    $nama_file = time() . "_" . $gambar;
    move_uploaded_file($tmp, "../gambar/" . $nama_file);

    mysqli_query($conn, "
        INSERT INTO wisata (nama_wisata, gambar_wisata, lokasi, deskripsi, id_kategori) 
        VALUES ('$nama', '$nama_file', '$lokasi', '$desk', '$kat')
    ");

    header("Location: wisata.php");
    exit;
}

// --- Hapus Data ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Ambil nama file gambar
    $g = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar_wisata FROM wisata WHERE id_wisata=$id"));
    if ($g && file_exists("../gambar/" . $g['gambar_wisata'])) {
        unlink("../gambar/" . $g['gambar_wisata']);
    }

    mysqli_query($conn, "DELETE FROM wisata WHERE id_wisata=$id");
    header("Location: wisata.php");
    exit;
}

// --- Ambil semua data wisata ---
$wisata = mysqli_query($conn, "
    SELECT w.*, k.kategori 
    FROM wisata w
    JOIN kategori k ON w.id_kategori = k.id_kategori
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Wisata</title>

<style>
/* DESAIN TETAP SESUAI PUNYAMU */
body { margin:0; font-family:Arial; background:#f5f6fa; display:flex; }
.sidebar { width:230px; background:#2c3e50; height:100vh; padding-top:30px; color:white; position:fixed; }
.sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; margin-bottom:8px; }
.sidebar a:hover { background:#34495e; }
.content { margin-left:250px; padding:20px; width:calc(100% - 250px); }
table { width:100%; border-collapse:collapse; background:white; margin-top:20px; }
th,td { padding:12px; border:1px solid #ddd; }
th { background:#2c3e50; color:white; }
input, textarea, select, button {
    width:100%; padding:10px; margin-bottom:10px;
}
button { background:#27ae60; color:white; border:none; cursor:pointer; }
button:hover { opacity:.8; }
</style>

</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">ADMIN</h2>
    <a href="index.php">Dashboard</a>
    <a href="wisata.php" style="background:#34495e;">Data Wisata</a>
    <a href="favorite.php">Data Favorite</a>
    <a href="user.php">Data User</a>
    <a href="../logout.php" style="background:#e74c3c;">Logout</a>
</div>

<div class="content">

    <h2>Data Tempat Wisata</h2>

    <h3>Tambah Wisata</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_wisata" placeholder="Nama Wisata" required>
        <input type="text" name="lokasi" placeholder="Lokasi" required>

        <select name="kategori">
            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                <option value="<?= $k['id_kategori'] ?>"><?= $k['kategori'] ?></option>
            <?php endwhile; ?>
        </select>

        <textarea name="deskripsi" placeholder="Deskripsi" required></textarea>

        <label>Gambar:</label>
        <input type="file" name="gambar" required>

        <button type="submit" name="tambah">SIMPAN</button>
    </form>

    <h3>List Wisata</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Wisata</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1; 
        while ($w = mysqli_fetch_assoc($wisata)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $w['nama_wisata'] ?></td>
            <td><?= $w['kategori'] ?></td>
            <td><?= $w['lokasi'] ?></td>
            <td style="max-width:250px;">
            <?= nl2br(substr($w['deskripsi'], 0, 120)) ?>...
            </td>
            <td><img src="../gambar/<?= $w['gambar_wisata'] ?>" width="70"></td>
            <td>

                <a href="wisata_edit.php?id=<?= $w['id_wisata'] ?>">Edit</a> | 
                <a href="?hapus=<?= $w['id_wisata'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
