
<?php

$db = new mysqli('localhost', 'root', '', 'siput_pbw');

if ($db->connect_error) {
    die('Koneksi gagal: ' . $db->connect_error);
}

$username = 'admin';
$password = 'Admin@12345';

$stmt = $db->prepare("SELECT username, password, role FROM pengguna WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "USERNAME TIDAK DITEMUKAN";
} else {
    echo "Username: " . $data['username'] . "<br>";
    echo "Role: " . $data['role'] . "<br>";
    echo "Panjang hash: " . strlen($data['password']) . "<br>";

    if (password_verify($password, $data['password'])) {
        echo "PASSWORD BENAR";
    } else {
        echo "PASSWORD SALAH";
    }
}
