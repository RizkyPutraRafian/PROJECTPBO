<?php
include "koneksi.php";

$password_plain = "admin123";
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

mysqli_query($conn, "DELETE FROM user WHERE role='admin'");

$sql = "INSERT INTO user (username, password, role) VALUES 
       ('admin', '$hash', 'admin')";

if (mysqli_query($conn, $sql)) {
    echo "Admin berhasil dibuat!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "Hash: $hash<br>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
