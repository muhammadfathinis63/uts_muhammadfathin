<?php
// Pengaturan Koneksi Database
$host = "localhost"; // Biasanya 'localhost'
$user = "root";      // Ganti dengan username database Anda
$pass = "";          // Ganti dengan password database Anda
$db = "db_event_manager"; // Ganti dengan nama database yang telah Anda buat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Memeriksa koneksi
if (mysqli_connect_errno()) {
    // Jika koneksi gagal, tampilkan pesan error
    echo "Koneksi database gagal: " . mysqli_connect_error();
    // Hentikan eksekusi script
    exit(); 
}

// Jika koneksi berhasil, tidak ada output yang ditampilkan
// Anda bisa menguji koneksi dengan menjalankan file ini sendirian.
?>