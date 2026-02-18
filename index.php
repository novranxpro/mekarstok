<?php include 'includes/koneksi.php'; 
$total_stok_query = mysqli_query($conn, "SELECT SUM(kuantitas) as total_stok FROM barang");
$total_data = mysqli_fetch_assoc($total_stok_query);
$total_stok = $total_data['total_stok'] ?? 0;
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MyStock - Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
    /* Layout Dasar */
    body { background-color: #f8f9fa; }
    .sidebar { 
    width: 250px; 
    height: 100vh; 
    position: fixed; 
    background: #212529; 
    color: white; padding: 20px; 
    z-index: 1000; }
    .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }

    /* --- STYLING SIDEBAR --- */
    .nav-link { 
    color: #adb5bd; 
    margin-bottom: 5px; 
    border-radius: 8px; 
    transition: all 0.3s ease; 
    padding: 10px 15px; 
    display: flex; 
    align-items: center; }
        
    .nav-link:hover { 
        color: white; 
        background: rgba(255, 255, 255, 0.1); 
    }

    /* EFEK KOTAK BIRU: Saat dropdown diklik/terbuka */
    .nav-link[data-bs-toggle="collapse"][aria-expanded="true"] {
            background-color: #0d6efd !important;
            color: white !important;
            font-weight: 600;
        }

    /* Memutar ikon panah saat dropdown terbuka */
    .nav-link[aria-expanded="true"] .bi-chevron-down {
        transform: rotate(180deg);
        color: white !important;
    }

    .bi-chevron-down {
        transition: transform 0.3s ease;
        font-size: 0.8rem;
    }

    /* Styling Sub-menu */
    .sidebar .collapse { 
        background: rgba(255, 255, 255, 0.03); 
        border-radius: 0 0 8px 8px; 
        margin-bottom: 10px; 
    }
        
    .sidebar .collapse .nav-link { 
        font-size: 0.85rem; 
        padding-left: 40px; 
    }


    /* --- STYLING TABEL --- */
    /* Membuat garis pada tabel */
    .table-bordered, .table-bordered td, .table-bordered th {
        border: 1px solid #dee2e6 !important;
    }

    /* Header Tabel */
    .table-light th {
        background-color: #f2f2f2;
        border-bottom: 2px solid #dee2e6 !important;
        text-align: center;
    }

    /* Isi Tabel Rata Tengah */
    .table td {
        text-align: center;
        vertical-align: middle;
    }

    /* Pengecualian: Kolom Nama Barang (kolom ke-3) tetap Rata Kiri */
    .table td:nth-child(3) {
        text-align: left;
    }

    /* Responsive & Dropdown Fix */
    .table-responsive, .card, .card-body { 
        overflow: visible !important; 
    }

    /* Foto Produk di Tabel */
    .product-img { 
        width: 45px; 
        height: 45px; 
        object-fit: cover; 
        border-radius: 6px; 
        cursor: pointer; 
        border: 1px solid #ddd; 
        transition: transform 0.2s;
    }
    .product-img:hover { transform: scale(1.1); }

    /* Modal Gambar Full */
    .modal-full-img { 
        max-width: 90%; 
        max-height: 85vh; 
        border-radius: 8px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
</style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold mb-4"><i class="bi bi-box2-fill me-2"></i>MyStock</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center active-menu" data-bs-toggle="collapse" href="#menuInventory" aria-expanded="true">
                <span><i class="bi bi-box-seam me-2"></i> Inventory</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse show" id="menuInventory">
                <ul class="nav flex-column">
                    <li><a class="nav-link bg-secondary text-white" href="index.php"><i class="bi bi-grid-3x3-gap me-2"></i> Daftar Produk</a></li>
                    <li><a class="nav-link" href="tambah.php"><i class="bi bi-plus-square me-2"></i> Tambah Produk</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-item mt-2">
            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#menuPenjualan" aria-expanded="false">
                <span><i class="bi bi-cart-check me-2"></i> Penjualan</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse show" id="menuPenjualan">
                <ul class="nav flex-column">
                    <li><a class="nav-link" href="daftar_penjualan.php"><i class="bi bi-receipt me-2"></i> Daftar Penjualan</a></li>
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
        <div>
            <h2 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>Daftar Produk</h2>
        </div>
        
        <div class="bg-white p-3 rounded-3 shadow-sm border d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                <i class="bi bi-boxes text-primary fs-4"></i>
            </div>
            <div>
                <small class="text-muted d-block">Total Seluruh Stok</small>
                <h4 class="fw-bold mb-0"><?= number_format($total_stok, 0, ',', '.') ?> <span class="fs-6 fw-normal text-muted">KODI</span></h4>
            </div>
        </div>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">Inventaris Barang</h5>
            <div style="max-width: 300px;">
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari produk...">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Code</th>
                            <th>Nama</th>
                            <th>Merek</th>
                            <th>Kategori</th>
                            <th>Biaya</th>
                            <th>Harga</th>
                            <th>Kuantitas</th>
                            <th>Unit</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="productTable">
                        <?php
                        $sql = "SELECT * FROM barang ORDER BY id DESC";
                        $query = mysqli_query($conn, $sql);
                        while($row = mysqli_fetch_assoc($query)):
                        ?>
                        <tr class="product-row">
                            <td>
                                <img src="img/<?= $row['image'] ?>" 
                                    class="product-img" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#viewFullImg<?= $row['id'] ?>" 
                                    onerror="this.src='https://placehold.co/50'">
                            </td>
                            <td><small class="fw-bold text-muted"><?= $row['kode_barang'] ?></small></td>
                            <td><?= $row['nama_barang'] ?></td>
                            <td><?= $row['merek'] ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $row['kategori'] ?></span></td>
                            <td class="text-danger">Rp<?= number_format((float)($row['biaya'] ?? 0)) ?></td>
                            <td class="text-success fw-bold">Rp<?= number_format((float)($row['harga'] ?? 0)) ?></td>
                            <td class="fw-bold"><?= $row['kuantitas'] ?></td>
                            <td><small class="text-muted"><?= $row['unit'] ?></small></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#dtlModal<?= $row['id'] ?>"><i class="bi bi-eye me-2"></i> Detail Produk</a></li>
                                        <li><a class="dropdown-item" href="proses.php?aksi=duplikat&id=<?= $row['id'] ?>"><i class="bi bi-copy me-2"></i> Duplikasi</a></li>
                                        <li><a class="dropdown-item text-warning" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-square me-2"></i> Ubah Produk</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="proses.php?aksi=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')"><i class="bi bi-trash me-2"></i> Hapus</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="viewFullImg<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0"> 
            <div class="modal-body text-center p-0">
                <img src="img/<?= $row['image'] ?>" class="modal-full-img shadow-lg" style="cursor: pointer;" data-bs-dismiss="modal">
                <p class="text-white mt-3 fw-bold"><?= $row['nama_barang'] ?></p>
            </div>
        </div>
    </div>
</div>

                        <div class="modal fade" id="dtlModal<?= $row['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Detail: <?= $row['nama_barang'] ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-3">
                                            <img src="img/<?= $row['image'] ?>" style="max-width: 200px;" class="rounded shadow-sm">
                                        </div>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between"><span>Merek:</span> <strong><?= $row['merek'] ?></strong></li>
                                            <li class="list-group-item d-flex justify-content-between"><span>Kategori:</span> <strong><?= $row['kategori'] ?></strong></li>
                                            <li class="list-group-item d-flex justify-content-between"><span>Biaya Beli:</span> <strong class="text-danger">Rp<?= number_format((float)$row['biaya']) ?></strong></li>
                                            <li class="list-group-item d-flex justify-content-between"><span>Harga Jual:</span> <strong class="text-success">Rp<?= number_format((float)$row['harga']) ?></strong></li>
                                            <li class="list-group-item d-flex justify-content-between"><span>Stok:</span> <strong><?= $row['kuantitas'] ?> <?= $row['unit'] ?></strong></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
    <tr>
        <td colspan="7" class="text-end py-3">TOTAL BARANG :</td>
        
        <td class="text-primary fs-5 text-center"><?= number_format($total_stok, 0, ',', '.') ?></td>
        
        <td colspan="2"></td>
    </tr>
</tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Pencarian otomatis tanpa merubah struktur tabel
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.product-row');
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
document.querySelectorAll('.modal.fade').forEach(modal => {
        modal.addEventListener('click', function (e) {
            // Jika yang diklik adalah area di luar gambar atau gambar itu sendiri
            var bootstrapModal = bootstrap.Modal.getInstance(this);
            bootstrapModal.hide();
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>