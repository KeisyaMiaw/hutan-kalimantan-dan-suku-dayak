<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email     = mysqli_real_escape_string($koneksi, $_POST['email']);
    $isi_saran = mysqli_real_escape_string($koneksi, $_POST['isi_saran']);
    $tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);

    // Query sesuai database
    $query = "INSERT INTO db_saran (nama, email, isi_saran, tanggal)
              VALUES ('$nama', '$email', '$isi_saran', '$tanggal')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: saran_db.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>