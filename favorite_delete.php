<?php
session_start();
require 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
    "UPDATE favorite SET status='Dihapus' WHERE id_favorite='$id'"
);

header("Location: favorite_list.php");
?>
