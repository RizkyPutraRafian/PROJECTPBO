<?php
include "koneksi.php";
session_start();

$user_id = $_SESSION['user_id'] ?? 0;
$wisata_id = $_POST['wisata_id'];

mysqli_query($conn, "
    INSERT INTO favorite(user_id, wisata_id)
    VALUES ($user_id, $wisata_id)
");

header("Location: index.php");
exit;
