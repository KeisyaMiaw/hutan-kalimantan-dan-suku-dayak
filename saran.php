<?php
$conn = new mysqli("localhost", "root", "", "db_saran");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = htmlspecialchars(trim($_POST['nama']));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $isi     = htmlspecialchars(trim($_POST['isi_saran']));
    $tanggal = date('Y-m-d H:i:s');

    $stmt = $conn->prepare(
        "INSERT INTO saran (nama, email, isi_saran, tanggal) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $email, $isi, $tanggal);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: index.php?status=sukses#saran");
exit;