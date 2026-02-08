<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem POS - Utama</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <div class="dashboard-wrapper">
        <header class="main-header">
            <div class="brand">
                <i class="fas fa-store-alt"></i>
                <h1>TokoKu<span>POS</span></h1>
            </div>
            <p>Sistem Manajemen Barang dan Penjualan Terintegrasi</p>
        </header>

        <nav class="menu-selection">
            <a href="master_barang/index.php" class="card-item">
                <div class="card-icon blue-gradient">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <div class="card-content">
                    <h2>Master Barang</h2>
                    <p>Atur inventaris, update stok, harga jual-beli, dan kelola kategori produk.</p>
                    <div class="card-footer">
                        <span>Buka Inventory</span>
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </a>

            <a href="penjualan/data_penjualan.php" class="card-item">
                <div class="card-icon green-gradient">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="card-content">
                    <h2>Data Penjualan</h2>
                    <p>Pantau riwayat transaksi, rekap pendapatan, dan detail laporan penjualan.</p>
                    <div class="card-footer">
                        <span>Lihat Laporan</span>
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </a>
        </nav>

        <footer class="main-footer">
            <p>&copy; 2026 TokoKu POS System &bull; Versi 1.0</p>
        </footer>
    </div>

</body>

</html>