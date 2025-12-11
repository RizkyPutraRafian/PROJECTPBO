<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn,
    "SELECT f.id_favorite, w.*
     FROM favorite f
     JOIN wisata w ON f.id_wisata = w.id_wisata
     WHERE f.id_user='$id_user' AND f.status='Favorite'
     ORDER BY f.tanggal_favorit DESC"
);
?>

<h2>Daftar Favorit Saya</h2>

<div class="row">
<?php while ($row = mysqli_fetch_assoc($query)) { ?>
    <div class="col-md-4">
        <div class="card mb-3">
            <img src="uploads/<?= $row['gambar_wisata']; ?>" class="card-img-top">

            <div class="card-body">
                <h5><?= $row['nama_wisata']; ?></h5>
                <p><?= $row['deskripsi']; ?></p>

                <a href="favorite_delete.php?id=<?= $row['id_favorite']; ?>"
                   class="btn btn-danger btn-sm">Hapus</a>
            </div>
        </div>
    </div>
<?php } ?>
</div>
