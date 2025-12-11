<?php
session_start();
require "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Validasi ID ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: wisata.php");
    exit;
}

$id = intval($_GET['id']);

// --- Ambil data kategori ---
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// --- Ambil data wisata berdasarkan ID ---
$q = mysqli_query($conn, "SELECT * FROM wisata WHERE id_wisata = $id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: wisata.php");
    exit;
}

// --- Proses Update ---
if (isset($_POST['update'])) {
    $nama   = $_POST['nama_wisata'];
    $lokasi = $_POST['lokasi'];
    $desk   = $_POST['deskripsi'];
    $kat    = $_POST['kategori'];

    $nama_file_baru = $data['gambar_wisata'];

    // Jika ada upload gambar baru
    if ($_FILES['gambar']['error'] === 0) {
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];

        $nama_file_baru = time() . "_" . $gambar;
        move_uploaded_file($tmp, "../gambar/" . $nama_file_baru);

        // hapus gambar lama
        if (file_exists("../gambar/" . $data['gambar_wisata'])) {
            unlink("../gambar/" . $data['gambar_wisata']);
        }
    }

    mysqli_query($conn, "UPDATE wisata SET
        nama_wisata = '$nama',
        lokasi = '$lokasi',
        deskripsi = '$desk',
        id_kategori = '$kat',
        gambar_wisata = '$nama_file_baru'
    WHERE id_wisata = $id");

    header("Location: wisata.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Wisata</title>
<style>
body { margin:0; font-family:Arial; background:#f5f6fa; display:flex; }
.container { margin:auto; width:500px; background:white; padding:20px; border-radius:10px; }
input, textarea, select, button { width:100%; padding:10px; margin-bottom:10px; }
button { background:#2980b9; color:white; border:none; cursor:pointer; }
button:hover { opacity:.8; }
</style>
</head>
<body>
<div class="container">
<h2>Edit Data Wisata</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nama_wisata" value="<?= $data['nama_wisata'] ?>" required>
    <input type="text" name="lokasi" value="<?= $data['lokasi'] ?>" required>

    <select name="kategori">
        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
            <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
                <?= $k['kategori'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea>

    <label>Gambar Saat Ini:</label><br>
    <img src="../gambar/<?= $data['gambar_wisata'] ?>" width="150" style="margin-bottom:10px;">

    <label>Ganti Gambar (opsional):</label>
    <input type="file" name="gambar">

    <button type="submit" name="update">UPDATE</button>
</form>

<a href="wisata.php">&laquo; Kembali</a>
</div>
</body>
</html>
