<?php

include '../config/koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM master_barang");

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data Barang</title>
    <link rel="stylesheet" href="../css/master_barang/index.css">
</head>

<body>

    <h1 class="title">Data Master Barang</h1>
    <div class="container">
        <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Harga Jual</th>
                        <th>Harga Beli</th>
                        <th>Satuan</th>
                        <th>Kategori</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td data-label="Kode"><?= $row['kode_barang']; ?></td>
                            <td data-label="Nama Barang"><strong><?= $row['nama_barang']; ?></strong></td>
                            <td data-label="Harga Jual">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                            <td data-label="Harga Beli">Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                            <td data-label="Satuan"><?= $row['satuan']; ?></td>
                            <td data-label="Kategori"><span class="badge"><?= $row['kategori']; ?></span></td>
                            <td data-label="Aksi" class="action-group">
                                <a href="edit.php?kode_barang=<?= $row['kode_barang']; ?>" class="btn-edit">Edit</a>
                                <a href="hapus.php?kode_barang=<?= $row['kode_barang']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>