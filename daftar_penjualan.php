<?php 
include 'includes/koneksi.php'; 

// Query untuk mengambil data penjualan gabung dengan tabel barang
$query = mysqli_query($conn, "SELECT penjualan.*, barang.nama_barang 
                               FROM penjualan 
                               JOIN barang ON penjualan.id_barang = barang.id 
                               ORDER BY penjualan.id DESC");
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Penjualan - MyStock</title>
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
                    <li><a class="nav-link bg-secondary text-white" href="daftar_penjualan.php"><i class="bi bi-receipt me-2"></i> Daftar Penjualan</a></li>
                    <li><a class="nav-link" href="tambah_penjualan.php"><i class="bi bi-plus-circle me-2"></i> Tambah Penjualan</a></li>
                    <li><a class="nav-link" href="#"><i class="bi bi-cash-stack me-2"></i> Tambah Pembayaran</a></li>
                    <li><a class="nav-link" href="#"><i class="bi bi-truck me-2"></i> Pengiriman</a></li>
                </ul>
            </div>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-receipt me-2"></i>Daftar Penjualan</h2>
        <div class="input-group style="width: 300px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari Penjualan...">
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Tanggal</th>
                            <th>No Referensi</th>
                            <th>Pemasok</th>
                            <th>Konsumen</th>
                            <th>Status Pembayaran</th>
                            <th>Grand Total</th>
                            <th>Terbayar</th>
                            <th>Status Terbayar</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="salesTable">
    <?php while($row = mysqli_fetch_assoc($query)): ?>
    <tr class="sales-row">
        <td><input type="checkbox" class="form-check-input select-item"></td>
        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
        <td><span class="badge bg-light text-dark border">SL-00<?= $row['id'] ?></span></td>
        <td>Gudang Pusat</td>
        <td><?= htmlspecialchars($row['pelanggan']) ?></td>
        <td><span class="badge bg-success">Selesai</span></td>
        <td class="fw-bold text-dark">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
        <td class="text-success">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
        <td><span class="badge rounded-pill bg-success">Lunas</span></td>
        <td>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Action</button>
                <ul class="dropdown-menu shadow">
    <li>
        <a class="dropdown-item" href="detail_penjualan.php?id=<?= $row['id'] ?>">
            <i class="bi bi-eye me-2"></i> Detail
        </a>
    </li>
    <li>
        <a class="dropdown-item" href="edit_penjualan.php?id=<?= $row['id'] ?>">
            <i class="bi bi-pencil me-2"></i> Edit
        </a>
    </li>
    <li><hr class="dropdown-divider"></li>
    <li>
        <a class="dropdown-item text-danger" href="proses_penjualan.php?aksi=hapus&id=<?= $row['id'] ?>" 
           onclick="return confirm('Yakin ingin menghapus data ini? Stok akan dikembalikan otomatis.')">
            <i class="bi bi-trash me-2"></i> Hapus
        </a>
    </li>
</ul>
            </div>
        </td>
    </tr>
    <?php endwhile; ?>

    <?php if(mysqli_num_rows($query) == 0): ?>
    <tr>
        <td colspan="10" class="text-center text-muted py-4">Belum ada data penjualan.</td>
    </tr>
    <?php endif; ?>
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// FITUR SELECT ALL CHECKBOX
document.getElementById('selectAll').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('.select-item');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// FITUR PENCARIAN
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.sales-row');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>