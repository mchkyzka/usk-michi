<?php
include '../config/koneksi.php';

// Mengambil data berdasarkan kode_barang dari URL
$kode_barang = mysqli_real_escape_string($koneksi, $_GET['kode_barang']);
$query_data = mysqli_query($koneksi, "SELECT * FROM master_barang WHERE kode_barang='$kode_barang'");
$row = mysqli_fetch_assoc($query_data);

// Jika data tidak ditemukan
if (!$row) {
    header("location:index.php?pesan=notfound");
    exit;
}

if (isset($_POST['update'])) {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga_jual  = mysqli_real_escape_string($koneksi, $_POST['harga_jual']);
    $harga_beli  = mysqli_real_escape_string($koneksi, $_POST['harga_beli']);
    $satuan      = mysqli_real_escape_string($koneksi, $_POST['satuan']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $update = mysqli_query($koneksi, "UPDATE master_barang SET 
        nama_barang='$nama_barang', 
        harga_jual='$harga_jual', 
        harga_beli='$harga_beli', 
        satuan='$satuan', 
        kategori='$kategori' 
        WHERE kode_barang='$kode_barang'");

    if ($update) {
        header("location:index.php?status=sukses");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Barang</title>
    <link rel="stylesheet" href="../css/master_barang/tambah.css">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

    <div class="container">
        <div class="card">
            <div class="card-header" style="background: #f6c23e;">
                <h2>Edit Data Barang</h2>
                <p>Ubah informasi barang: <strong><?= $row['kode_barang']; ?></strong></p>
            </div>

            <form method="post" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Kode Barang (Tidak dapat diubah)</label>
                        <input type="text" name="kode_barang" value="<?= $row['kode_barang']; ?>" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" value="<?= $row['nama_barang']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" value="<?= $row['harga_jual']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" value="<?= $row['harga_beli']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" value="<?= $row['satuan']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" value="<?= $row['kategori']; ?>" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="btn-submit" style="background: #f6c23e;">Update Data</button>
                    <a href="index.php" class="btn-cancel">Kembali</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>