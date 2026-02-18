<?php 
include 'includes/koneksi.php';
$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - MyStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
.sidebar { 
    width: 250px; 
    height: 100vh; 
    position: fixed; 
    background: #212529; 
    color: white; padding: 20px; 
    z-index: 1000; 
}
    .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }        .main-content { margin-left: 250px; padding: 30px; 
}
    .nav-link { color: #adb5bd; margin-bottom: 5px; border-radius: 8px; transition: all 0.3s ease; padding: 10px 15px; display: flex; align-items: center; 
}
    .nav-link:hover { color: white; background: rgba(255, 255, 255, 0.1); 
}
    .nav-link[data-bs-toggle="collapse"][aria-expanded="true"] {
        background-color: #0d6efd !important;
        color: white !important;
        font-weight: 600;
        }

    .sidebar .collapse { background: rgba(255, 255, 255, 0.03); border-radius: 0 0 8px 8px; margin-bottom: 10px; 
}
    .sidebar .collapse .nav-link { font-size: 0.85rem; padding-left: 40px; 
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
                    <li><a class="nav-link" href="#"><i class="bi bi-plus-circle me-2"></i> Tambah Penjualan</a></li>
                    <li><a class="nav-link" href="#"><i class="bi bi-cash-stack me-2"></i> Tambah Pembayaran</a></li>
                    <li><a class="nav-link" href="#"><i class="bi bi-truck me-2"></i> Pengiriman</a></li>
                </ul>
            </div>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 800px;">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4 text-warning">Edit Produk</h4>
            <form action="proses.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Kode Barang</label>
            <input type="text" name="kode_barang" class="form-control" value="<?= $row['kode_barang'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang'] ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label small fw-bold">Merek</label>
            <select name="merek" class="form-select">
                <option value="FLOWER" <?= ($row['merek'] == 'FLOWER') ? 'selected' : '' ?>>FLOWER</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Kategori</label>
            <select name="kategori" class="form-select">
                <?php 
                $kats = ["Balet", "Balet 3cm", "Flatshoes", "Hells", "Hells 5cm", "Sandal", "Sepatu hak 2 cm", "Sepatu Hells", "Sepatu Sport"];
                foreach($kats as $k) {
                    $sel = ($row['kategori'] == $k) ? 'selected' : '';
                    echo "<option value='$k' $sel>$k</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label text-danger">Biaya Beli (Rp)</label>
            <input type="number" name="biaya" class="form-control" value="<?= (int)$row['biaya'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label text-success">Harga Jual (Rp)</label>
            <input type="number" name="harga" class="form-control" value="<?= (int)$row['harga'] ?>" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Kuantitas</label>
            <input type="number" name="kuantitas" step="0.01" class="form-control" value="<?= $row['kuantitas'] ?>" required>
        </div>
        <div class="col-md-6">
    <label class="form-label">Unit</label>
    <select name="unit" class="form-select" required>
        <option value="KODI" <?= ($row['unit'] == 'KODI') ? 'selected' : '' ?>>KODI</option>
        <option value="PASANG" <?= ($row['unit'] == 'PASANG') ? 'selected' : '' ?>>PASANG</option>
    </select>
</div>
    </div>

    <div class="mb-4">
        <label class="form-label">Foto Baru (Kosongkan jika tidak diganti)</label>
        <input type="file" name="image" class="form-control">
        <small class="text-muted">File saat ini: <?= $row['image'] ?></small>
    </div>

    <button type="submit" name="update" class="btn btn-warning px-5 fw-bold text-white">Update Produk</button>
</form>
        </div>
    </div>
</div>
</body>
</html>