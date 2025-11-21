<?php
// Panggil file koneksi
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Event Manager - Daftar Event</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 90%; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-right: 5px; }
        .btn-tambah { background-color: #4CAF50; color: white; }
        .btn-edit { background-color: #2196F3; color: white; }
        .btn-hapus { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aplikasi Pengelolaan Data Event (Event Manager)</h1>
        <hr>

        <a href="tambah.php" class="btn btn-tambah">Tambah Event Baru</a>
        <br><br>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Event</th>
                    <th>Lokasi</th>
                    <th>Tanggal Event</th>
                    <th>Jumlah Peserta</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query untuk mengambil semua data event
                $query = "SELECT * FROM event ORDER BY tanggal_event DESC";
                $result = mysqli_query($koneksi, $query);

                $no = 1; // Variabel untuk nomor urut
                
                // Perulangan untuk menampilkan data per baris
                while ($data = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $data['nama_event']; ?></td>
                    <td><?php echo $data['lokasi']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($data['tanggal_event'])); ?></td>
                    <td><?php echo $data['jumlah_peserta']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $data['id_event']; ?>" class="btn btn-edit">Edit</a>
                        
                        <a href="hapus.php?id=<?php echo $data['id_event']; ?>" class="btn btn-hapus" 
                           onclick="return confirm('Yakin ingin menghapus event ini?')">Hapus</a>
                    </td>
                </tr>
                <?php
                } // Akhir perulangan while
                ?>

                <?php 
                // Cek jika tidak ada data
                if (mysqli_num_rows($result) == 0) {
                    echo '<tr><td colspan="6" style="text-align: center;">Belum ada data event.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>