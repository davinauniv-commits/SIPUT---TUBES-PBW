
<?php

$db = new mysqli('localhost', 'root', '', 'siput_pbw');

if ($db->connect_error) {
    die('Koneksi database gagal: ' . $db->connect_error);
}

$username = 'admin';
$passwordBaru = 'Admin@12345';

$hashBaru = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = $db->prepare(
    "UPDATE pengguna SET password = ? WHERE username = ?"
);

$stmt->bind_param("ss", $hashBaru, $username);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Password admin berhasil diperbarui!";
} else {
    echo "Tidak ada perubahan. Periksa username admin.";
}

$stmt->close();
$db->close();
