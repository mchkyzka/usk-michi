<?php
include '../config/koneksi.php';
$barang = mysqli_query($koneksi, "SELECT * FROM master_barang");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penjualan</title>
    <link rel="stylesheet" href="../css/penjualan/index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Form Transaksi Penjualan</h2>
                <p>Input data penjualan barang secara akurat</p>
            </div>

            <form action="proses.php" method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal Faktur</label>
                        <input type="date" name="tanggal_faktur" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor Faktur</label>
                        <input type="text" name="nomor_faktur" placeholder="Contoh: INV-2023001" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Nama Konsumen</label>
                        <input type="text" name="nama_konsumen" placeholder="Masukkan nama lengkap pembeli" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <select name="kode_barang" required>
                            <option value="">Pilih Barang </option>
                            <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                                <option value="<?= $b['kode_barang']; ?>">
                                    <?= $b['kode_barang']; ?> - <?= $b['nama_barang']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Beli</label>
                        <input type="number" name="jumlah" min="1" placeholder="0" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn-submit">Proses Transaksi</button>
                    <a href="data_penjualan.php" class="btn-view">Lihat Riwayat</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>