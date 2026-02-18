<?php 
include 'includes/koneksi.php'; 

// Ambil ID dari URL
$id = $_GET['id'];

// Query JOIN untuk mengambil data lengkap penjualan dan info barangnya
$query = mysqli_query($conn, "SELECT penjualan.*, barang.nama_barang, barang.kode_barang, barang.image, barang.unit, barang.merek 
                               FROM penjualan 
                               JOIN barang ON penjualan.id_barang = barang.id 
                               WHERE penjualan.id = '$id'");
$d = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$d) {
    header("location:daftar_penjualan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penjualan SL-00<?= $d['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #212529; color: white; padding: 20px; z-index: 1000; }
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .nav-link { color: #adb5bd; margin-bottom: 5px; border-radius: 8px; padding: 10px 15px; display: flex; align-items: center; text-decoration: none; }
        .nav-link.active { background: #0d6efd; color: white; }
        
        /* Styling Card Detail mirip Daftar Produk */
        .detail-card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); background: white; }
        .product-img-container { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100%; min-height: 250px; border-right: 1px solid #eee; }
        .product-img { max-width: 80%; max-height: 200px; object-fit: contain; }
        .info-label { color: #6c757d; font-size: 0.85rem; margin-bottom: 2px; }
        .info-value { font-weight: 600; color: #212529; margin-bottom: 15px; }
        .divider { border-top: 1px dashed #dee2e6; margin: 15px 0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold mb-4">MyStock</h4>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php"><i class="bi bi-box me-2"></i> Produk</a>
        <a class="nav-link active" href="daftar_penjualan.php"><i class="bi bi-cart-check me-2"></i> Penjualan</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Rincian Transaksi</h2>
            <span class="badge bg-primary">No. Referensi: SL-00<?= $d['id'] ?></span>
        </div>
        <a href="daftar_penjualan.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="card detail-card">
        <div class="row g-0">
            <div class="col-md-4 product-img-container">
                <img src="img/<?= $d['image'] ?>" class="product-img" alt="<?= $d['nama_barang'] ?>" onerror="this.src='img/default.png'">
            </div>
            
            <div class="col-md-8">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">TANGGAL TRANSAKSI</div>
                            <div class="info-value"><i class="bi bi-calendar3 me-2"></i><?= date('d F Y', strtotime($d['tanggal'])) ?></div>

                            <div class="info-label">NAMA KONSUMEN</div>
                            <div class="info-value"><i class="bi bi-person me-2"></i><?= $d['pelanggan'] ?: '-' ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">STATUS PEMBAYARAN</div>
                            <div class="info-value"><span class="badge bg-success">LUNAS / SELESAI</span></div>
                            
                            <div class="info-label">PEMASOK / GUDANG</div>
                            <div class="info-value">Gudang Pusat</div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <h5 class="fw-bold mb-3 text-primary">Item Terjual</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">NAMA PRODUK</div>
                            <div class="info-value"><?= $d['nama_barang'] ?> (<?= $d['merek'] ?>)</div>
                            
                            <div class="info-label">KODE PRODUK</div>
                            <div class="info-value"><code><?= $d['kode_barang'] ?></code></div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-label">QTY</div>
                            <div class="info-value"><?= $d['jumlah'] ?> <?= $d['unit'] ?></div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-label">HARGA SATUAN</div>
                            <div class="info-value">Rp <?= number_format($d['harga_jual'], 0, ',', '.') ?></div>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-muted">GRAND TOTAL</span>
                            <h3 class="fw-bold text-dark mb-0">Rp <?= number_format($d['total_harga'], 0, ',', '.') ?></h3>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-2"></i> Cetak Invoice</button>
                        <a href="edit_penjualan.php?id=<?= $d['id'] ?>" class="btn btn-warning text-white"><i class="bi bi-pencil me-2"></i> Edit Data</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>