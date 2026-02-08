<?php

include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal_faktur'];
    $nomor = $_POST['nomor_faktur'];
    $konsumen = $_POST['nama_konsumen'];
    $kode = $_POST['kode_barang'];
    $jumlah = $_POST['jumlah'];

    $data = mysqli_query($koneksi, "SELECT harga_jual FROM master_barang WHERE kode_barang='$kode'");
    $barang = mysqli_fetch_assoc($data);

    $harga_satuan = $barang['harga_jual'];
    $harga_total =  $jumlah * $harga_satuan;

    mysqli_query($koneksi, "INSERT INTO penjualan (tanggal_faktur, nomor_faktur, nama_konsumen, kode_barang, jumlah, harga_satuan, harga_total) 
    VALUES ('$tanggal', '$nomor', '$konsumen', '$kode', '$jumlah', '$harga_satuan', '$harga_total')");

    header("location:data_penjualan.php");
}
