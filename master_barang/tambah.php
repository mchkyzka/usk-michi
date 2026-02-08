<?php
include '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    // Menggunakan escape string untuk keamanan dasar
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga_jual  = mysqli_real_escape_string($koneksi, $_POST['harga_jual']);
    $harga_beli  = mysqli_real_escape_string($koneksi, $_POST['harga_beli']);
    $satuan      = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $query = "INSERT INTO master_barang (kode_barang, nama_barang, harga_jual, harga_beli, satuan, kategori) 
              VALUES ('$kode_barang', '$nama_barang', '$harga_jual', '$harga_beli', '$satuan', '$kategori')";

    if (mysqli_query($koneksi, $query)) {
        header("location:index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang</title>
    <link rel="stylesheet" href="../css/master_barang/tambah.css">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Tambah Data Barang</h2>
                <p>Masukkan informasi detail barang di bawah ini.</p>
            </div>

            <form method="post" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" placeholder="Contoh: BRG-001" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" placeholder="0" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" placeholder="0" required>
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" placeholder="Contoh: Pcs, Box, Kg" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" placeholder="Contoh: Elektronik" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="tambah" class="btn-submit">Simpan Data</button>
                    <a href="index.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>