<?php
session_start();
include "koneksi.php";

// pastikan login
if (!isset($_SESSION['user_id']) && !isset($_SESSION['id_user'])) {
    echo "err";
    exit;
}

// gunakan id_user jika ada, fallback ke user_id session
$id_user = isset($_POST['id_user']) ? (int)$_POST['id_user'] : (isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0));
$id_wisata = isset($_POST['id_wisata']) ? (int)$_POST['id_wisata'] : 0;

if ($id_user <= 0 || $id_wisata <= 0) {
    echo "err";
    exit;
}

// Cek duplicate (kolom sesuai DB: id_user, id_wisata)
$cek = mysqli_query($conn, "SELECT * FROM favorite WHERE id_user = $id_user AND id_wisata = $id_wisata");
if (!$cek) {
    echo "err";
    exit;
}

if (mysqli_num_rows($cek) > 0) {
    echo "exists";
    exit;
}

// Insert (sederhana: hanya id_user,id_wisata — kolom lain pada DB jika ada harus punya default)
$ins = mysqli_query($conn, "INSERT INTO favorite (id_user, id_wisata) VALUES ($id_user, $id_wisata)");
if ($ins) {
    echo "ok";
} else {
    echo "err";
}
