<?php
// Panggil file koneksi database
include 'koneksi.php';

$pesan_error = ""; 

// 1. Ambil ID dari URL (Pastikan ID ada)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?status=error_id");
    exit();
}

$id_event = mysqli_real_escape_string($koneksi, $_GET['id']);

// 2. Ambil data event yang akan diedit (Untuk ditampilkan di form)
$query_data_lama = "SELECT * FROM event WHERE id_event = '$id_event'";
$result_data_lama = mysqli_query($koneksi, $query_data_lama);

// Cek jika data event tidak ditemukan
if (mysqli_num_rows($result_data_lama) == 0) {
    header("Location: index.php?status=data_not_found");
    exit();
}
$data_lama = mysqli_fetch_assoc($result_data_lama);


// 3. Proses Update (Jika form disubmit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data baru dari form
    $nama_event_baru = trim(mysqli_real_escape_string($koneksi, $_POST['nama_event']));
    $lokasi_baru = trim(mysqli_real_escape_string($koneksi, $_POST['lokasi']));
    $tanggal_event_baru = mysqli_real_escape_string($koneksi, $_POST['tanggal_event']);
    $jumlah_peserta_baru = (int)$_POST['jumlah_peserta'];

    // Validasi Input (Sama seperti tambah.php)
    if (empty($nama_event_baru) || empty($lokasi_baru)) {
        $pesan_error .= "Nama Event dan Lokasi **tidak boleh kosong**.<br>";
    }
    if ($jumlah_peserta_baru < 1) {
        $pesan_error .= "Jumlah peserta harus berupa angka dan **minimal 1**.<br>";
    }

    // Jika tidak ada error, lakukan proses UPDATE
    if (empty($pesan_error)) {
        
        // Query untuk UPDATE data
        $sql = "UPDATE event SET 
                    nama_event = '$nama_event_baru',
                    lokasi = '$lokasi_baru',
                    tanggal_event = '$tanggal_event_baru',
                    jumlah_peserta = '$jumlah_peserta_baru'
                WHERE id_event = '$id_event'";

        if (mysqli_query($koneksi, $sql)) {
            // Jika berhasil, redirect ke halaman utama
            header("Location: index.php?status=sukses_update");
            exit();
        } else {
            $pesan_error = "Error saat mengubah data: " . mysqli_error($koneksi);
        }
    } else {
        // Jika ada error validasi, gunakan data POST yang gagal sebagai nilai di form
        $data_lama['nama_event'] = $nama_event_baru;
        $data_lama['lokasi'] = $lokasi_baru;
        $data_lama['tanggal_event'] = $tanggal_event_baru;
        $data_lama['jumlah_peserta'] = $jumlah_peserta_baru;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 50%; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="date"], input[type="number"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #2196F3; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { background-color: #f44336; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .error-message { color: red; margin-bottom: 15px; padding: 10px; border: 1px solid red; background-color: #ffdddd; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Event</h2>
        <hr>

        <?php 
        // Tampilkan pesan error jika ada
        if (!empty($pesan_error)) {
            echo '<div class="error-message">'.$pesan_error.'</div>';
        } 
        ?>

        <form action="" method="post">
            
            <input type="hidden" name="id_event" value="<?php echo htmlspecialchars($id_event); ?>">

            <div class="form-group">
                <label for="nama_event">Nama Event (Maks. 100 karakter):</label>
                <input type="text" id="nama_event" name="nama_event" 
                       value="<?php echo htmlspecialchars($data_lama['nama_event']); ?>" 
                       maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi (Maks. 50 karakter):</label>
                <input type="text" id="lokasi" name="lokasi" 
                       value="<?php echo htmlspecialchars($data_lama['lokasi']); ?>" 
                       maxlength="50" required>
            </div>

            <div class="form-group">
                <label for="tanggal_event">Tanggal Event (Date):</label>
                <input type="date" id="tanggal_event" name="tanggal_event" 
                       value="<?php echo htmlspecialchars($data_lama['tanggal_event']); ?>" 
                       required>
            </div>

            <div class="form-group">
                <label for="jumlah_peserta">Jumlah Peserta (Min. 1):</label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta" 
                       value="<?php echo htmlspecialchars($data_lama['jumlah_peserta']); ?>" 
                       min="1" required>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
            <a href="index.php" class="btn-back">Batal dan Kembali</a>

        </form>
    </div>
</body>
</html>