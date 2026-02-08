<?php

include '../config/koneksi.php';

$kode = $_GET['kode_barang'];
$data = mysqli_query($koneksi, "DELETE FROM master_barang WHERE kode_barang='$kode'");

header("location:index.php");
