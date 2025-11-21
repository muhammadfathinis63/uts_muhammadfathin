<?php
// Panggil file koneksi database
include 'koneksi.php';

// 1. Cek apakah ID Event ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Jika ID tidak ada, redirect ke halaman utama dengan pesan error
    header("Location: index.php?status=error_id_delete");
    exit();
}

// 2. Ambil ID dari URL dan bersihkan
$id_event = mysqli_real_escape_string($koneksi, $_GET['id']);

// 3. Query untuk DELETE data
$sql = "DELETE FROM event WHERE id_event = '$id_event'";

if (mysqli_query($koneksi, $sql)) {
    // Jika berhasil, redirect ke halaman utama dengan pesan sukses
    header("Location: index.php?status=sukses_hapus");
    exit();
} else {
    // Jika gagal, redirect dengan pesan error database
    header("Location: index.php?status=gagal_hapus&error=" . urlencode(mysqli_error($koneksi)));
    exit();
}

// Catatan: Di index.php, Anda bisa menambahkan logika untuk menampilkan pesan
// berdasarkan parameter 'status' di URL (misalnya: status=sukses_hapus).
?>