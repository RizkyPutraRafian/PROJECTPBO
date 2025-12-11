<?php
require 'koneksi.php';

// ganti ini sesuai username yang kamu tes
$username_to_test = 'admin';
// ganti ini sesuai password yang kamu masukkan di form saat tes
$password_input = 'admin123';

echo "<h3>Debug login untuk username: <b>$username_to_test</b></h3>";

$stmt = $conn->prepare("SELECT id_user, username, password FROM user WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username_to_test);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
    echo "<p style='color:orange'>User tidak ditemukan (cek nama user persis sama, case-sensitive).</p>";
    exit;
}

$row = $res->fetch_assoc();
$db_hash = $row['password'];

echo "<p><b>ID:</b> {$row['id_user']}</p>";
echo "<p><b>Hash di DB:</b><br><code>{$db_hash}</code></p>";

// Cek panjang hash
echo "<p><b>Panjang hash:</b> " . strlen($db_hash) . " karakter</p>";

// Cek apakah password_verify benar
$ok = password_verify($password_input, $db_hash) ? 'YES' : 'NO';
echo "<p><b>password_verify('$password_input', db_hash) =></b> <span style='color:".($ok==='YES'?'green':'red')."'>$ok</span></p>";

// Jika NO, berikan beberapa kemungkinan
if ($ok === 'NO') {
    echo "<hr><h4>Possible causes:</h4>";
    echo "<ul>
        <li>Yang kamu ketik di form bukan <code>$password_input</code> (cek spasi/upper-lower).</li>
        <li>Hash di DB bukan hasil <code>password_hash</code> (mungkin tersimpan plain atau md5).</li>
        <li>Kamu terhubung ke database yang salah (cek koneksi dan nama database).</li>
        <li>Kolom password terpotong (cek panjang VARCHAR, harus cukup, mis. 255).</li>
        <li>Password mungkin sudah di-hash dua kali secara tidak sengaja sebelum disimpan.</li>
    </ul>";
}

echo "<hr><p>Jika ingin, ubah <code>\$username_to_test</code> dan <code>\$password_input</code> untuk tes lain.</p>";
