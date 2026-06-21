<?php
// Konfigurasi Database
$host = "localhost"; // Nama host server database, default untuk server lokal (XAMPP/Laragon) adalah localhost
$username = "root"; // Username default database lokal MySQL
$pass = ""; // Password default database lokal (biasanya dibiarkan kosong)
$db = "akademik"; // Nama database yang ingin dihubungkan

// Membuat koneksi ke database menggunakan fungsi mysqli_connect
$koneksi = mysqli_connect($host, $username, $pass, $db);

// Cek apakah koneksi berhasil atau tidak
if (!$koneksi) {
    // Jika gagal terkoneksi, hentikan script dan tampilkan pesan error ini
    die("Tidak Bisa Koneksi Ke Database");
}
?>