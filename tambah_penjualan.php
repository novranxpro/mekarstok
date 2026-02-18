<?php 
include 'includes/koneksi.php'; 
$current_page = basename($_SERVER['PHP_SELF']); 

$barang_query = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penjualan - MyStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* Layout Dasar */
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #212529; color: white; padding: 20px; z-index: 1000; }
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }

        /* --- STYLING SIDEBAR --- */
        .nav-link { color: #adb5bd; margin-bottom: 5px; border-radius: 8px; transition: all 0.3s ease; padding: 10px 15px; display: flex; align-items: center; }
        .nav-link:hover { color: white; background: rgba(255, 255, 255, 0.1); }

        /* Kotak Biru saat Dropdown Terbuka */
        .nav-link[data-bs-toggle="collapse"][aria-expanded="true"] {
            background-color: #0d6efd !important;
            color: white !important;
            font-weight: 600;
        }

        .sidebar .collapse { background: rgba(255, 255, 255, 0.03); border-radius: 0 0 8px 8px; margin-bottom: 10px; }
        .sidebar .collapse .nav-link { font-size: 0.85rem; padding-left: 40px; }

        /* --- STYLING TABEL --- */
        .table-bordered, .table-bordered td, .table-bordered th { border: 1px solid #dee2e6 !important; }
        .table-light th { background-color: #f2f2f2; text-align: center; vertical-align: middle; }
        .table td { text-align: center; vertical-align: middle; }
        
        /* Dropdown Fix */
        .table-responsive { overflow: visible !important; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold mb-4"><i class="bi bi-box2-fill me-2"></i>MyStock</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#menuInventory" aria-expanded="false">
                <span><i class="bi bi-box-seam me-2"></i> Inventory</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse show" id="menuInventory">
                <ul class="nav flex-column">
                    <li><a class="nav-link" href="index.php"><i class="bi bi-grid-3x3-gap me-2"></i> Daftar Produk</a></li>
                    <li><a class="nav-link" href="tambah.php"><i class="bi bi-plus-square me-2"></i> Tambah Produk</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-item mt-2">
            <a class="nav-link d-flex justify-content-between align-items-center active-menu" data-bs-toggle="collapse" href="#menuPenjualan" aria-expanded="true">
                <span><i class="bi bi-cart-check me-2"></i> Penjualan</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse show" id="menuPenjualan">
                <ul class="nav flex-column">
                    <li><a class="nav-link" href="daftar_penjualan.php"><i class="bi bi-receipt me-2"></i> Daftar Penjualan</a></li>
                    <li><a class="nav-link bg-secondary text-white" href="tambah_penjualan.php"><i class="bi bi-plus-circle me-2"></i> Tambah Penjualan</a></li>
                    <li><a class="nav-link" href="#"><i class="bi bi-cash-stack me-2"></i> Tambah Pembayaran</a></li>
                    <li><a class="nav-link" href="#"><i class="bi bi-truck me-2"></i> Pengiriman</a></li>
                </ul>
            </div>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Input Penjualan Baru</h2>
        <a href="daftar_penjualan.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="form-container">
                <form action="proses_penjualan.php" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Pelanggan (Opsional)</label>
                            <input type="text" name="pelanggan" class="form-control" placeholder="Nama pembeli...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Produk</label>
                        <select name="id_barang" id="id_barang" class="form-select" required onchange="updateHarga()">
                            <option value="">-- Pilih Barang --</option>
                            <?php while($b = mysqli_fetch_assoc($barang_query)): ?>
                                <option value="<?= $b['id'] ?>" data-harga="<?= $b['harga'] ?>" data-stok="<?= $b['kuantitas'] ?>">
                                    <?= $b['nama_barang'] ?> (Stok: <?= $b['kuantitas'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga Satuan (Rp)</label>
                            <input type="number" id="harga_tampil" class="form-control" readonly>
                            <input type="hidden" name="harga_jual" id="harga_hidden">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Beli</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required oninput="hitungTotal()">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Total Tagihan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" id="total_bayar" class="form-control form-control-lg fw-bold text-primary" readonly placeholder="0">
                        </div>
                    </div>

                    <button type="submit" name="simpan_penjualan" class="btn btn-primary w-100 py-2 fw-bold">
                        <i class="bi bi-cart-plus me-2"></i> Simpan Transaksi
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Info Stok</h5>
                    <p class="text-muted small">Pastikan jumlah penjualan tidak melebihi sisa stok yang tersedia di gudang.</p>
                    <hr>
                    <div id="info-stok" class="text-center py-3">
                        <span class="text-muted">Pilih produk untuk melihat sisa stok</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateHarga() {
    const select = document.getElementById('id_barang');
    const selectedOption = select.options[select.selectedIndex];
    
    if(selectedOption.value !== "") {
        const harga = selectedOption.getAttribute('data-harga');
        const stok = selectedOption.getAttribute('data-stok');
        
        document.getElementById('harga_tampil').value = harga;
        document.getElementById('harga_hidden').value = harga;
        document.getElementById('info-stok').innerHTML = `<h3 class="fw-bold text-success">${stok}</h3> <span class="text-muted">Unit Tersedia</span>`;
        document.getElementById('jumlah').max = stok;
    } else {
        document.getElementById('harga_tampil').value = "";
        document.getElementById('info-stok').innerHTML = `<span class="text-muted">Pilih produk untuk melihat sisa stok</span>`;
    }
    hitungTotal();
}

function hitungTotal() {
    const harga = document.getElementById('harga_hidden').value || 0;
    const jumlah = document.getElementById('jumlah').value || 0;
    const total = harga * jumlah;
    
    document.getElementById('total_bayar').value = total.toLocaleString('id-ID');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>