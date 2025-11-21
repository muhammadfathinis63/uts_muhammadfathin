<?php
// Panggil file koneksi database
include 'koneksi.php';

$pesan_error = ""; // Variabel untuk menampung pesan kesalahan

// Cek apakah form sudah disubmit (metode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data dari form dan bersihkan (sanitasi)
    $nama_event = trim(mysqli_real_escape_string($koneksi, $_POST['nama_event']));
    $lokasi = trim(mysqli_real_escape_string($koneksi, $_POST['lokasi']));
    $tanggal_event = mysqli_real_escape_string($koneksi, $_POST['tanggal_event']);
    $jumlah_peserta = (int)$_POST['jumlah_peserta'];

    // 2. Validasi Input (Sesuai Spesifikasi Tugas)
    
    // a. Nama Event dan Lokasi tidak boleh kosong
    if (empty($nama_event) || empty($lokasi)) {
        $pesan_error .= "Nama Event dan Lokasi **tidak boleh kosong**.<br>";
    }

    // b. Jumlah peserta harus berupa angka dengan nilai minimal 1
    if ($jumlah_peserta < 1) {
        $pesan_error .= "Jumlah peserta harus berupa angka dan **minimal 1**.<br>";
    }

    // 3. Jika tidak ada error, lakukan proses INSERT
    if (empty($pesan_error)) {
        
        // Query untuk INSERT data baru
        $sql = "INSERT INTO event (nama_event, lokasi, tanggal_event, jumlah_peserta) 
                VALUES ('$nama_event', '$lokasi', '$tanggal_event', '$jumlah_peserta')";

        if (mysqli_query($koneksi, $sql)) {
            // Jika berhasil, redirect ke halaman utama (index.php)
            header("Location: index.php?status=sukses_tambah");
            exit();
        } else {
            // Jika gagal, tampilkan pesan error database
            $pesan_error = "Error saat menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Event Baru</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 50%; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="date"], input[type="number"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { background-color: #f44336; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .error-message { color: red; margin-bottom: 15px; padding: 10px; border: 1px solid red; background-color: #ffdddd; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Data Event Baru</h2>
        <hr>

        <?php 
        // Tampilkan pesan error jika ada
        if (!empty($pesan_error)) {
            echo '<div class="error-message">'.$pesan_error.'</div>';
        } 
        ?>

        <form action="" method="post">
            
            <div class="form-group">
                <label for="nama_event">Nama Event (Maks. 100 karakter):</label>
                <input type="text" id="nama_event" name="nama_event" 
                       value="<?php echo isset($nama_event) ? htmlspecialchars($nama_event) : ''; ?>" 
                       maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi (Maks. 50 karakter):</label>
                <input type="text" id="lokasi" name="lokasi" 
                       value="<?php echo isset($lokasi) ? htmlspecialchars($lokasi) : ''; ?>" 
                       maxlength="50" required>
            </div>

            <div class="form-group">
                <label for="tanggal_event">Tanggal Event (Date):</label>
                <input type="date" id="tanggal_event" name="tanggal_event" 
                       value="<?php echo isset($tanggal_event) ? htmlspecialchars($tanggal_event) : ''; ?>" 
                       required>
            </div>

            <div class="form-group">
                <label for="jumlah_peserta">Jumlah Peserta (Min. 1):</label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta" 
                       value="<?php echo isset($jumlah_peserta) ? htmlspecialchars($jumlah_peserta) : '1'; ?>" 
                       min="1" required>
            </div>

            <button type="submit" class="btn-submit">Simpan Event</button>
            <a href="index.php" class="btn-back">Batal dan Kembali</a>

        </form>
    </div>
</body>
</html>