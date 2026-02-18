<?php 
include 'includes/koneksi.php'; 

$id = $_GET['id'];
// Ambil data penjualan dan info barang terkait
$query = mysqli_query($conn, "SELECT penjualan.*, barang.nama_barang, barang.kuantitas as stok_sekarang 
                               FROM penjualan 
                               JOIN barang ON penjualan.id_barang = barang.id 
                               WHERE penjualan.id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { header("location:daftar_penjualan.php"); exit; }

// Ambil semua daftar barang untuk pilihan dropdown
$barang_list = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penjualan SL-00<?= $id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #212529; color: white; padding: 20px; z-index: 1000; }
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .card-edit { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold mb-4">MyStock</h4>
    <nav class="nav flex-column">
        <a class="nav-link text-white" href="index.php"><i class="bi bi-box me-2"></i> Produk</a>
        <a class="nav-link text-white active" href="daftar_penjualan.php"><i class="bi bi-cart-check me-2"></i> Penjualan</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Edit Transaksi SL-00<?= $id ?></h2>
        <a href="daftar_penjualan.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
    </div>

    <div class="card card-edit p-4">
        <form action="proses_penjualan.php" method="POST">
            <input type="hidden" name="id_penjualan" value="<?= $data['id'] ?>">
            <input type="hidden" name="jumlah_lama" value="<?= $data['jumlah'] ?>">
            <input type="hidden" name="id_barang_lama" value="<?= $data['id_barang'] ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nama Pelanggan</label>
                    <input type="text" name="pelanggan" class="form-control" value="<?= $data['pelanggan'] ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Pilih Barang</label>
                <select name="id_barang" id="id_barang" class="form-select" required onchange="updateHarga()">
                    <?php while($b = mysqli_fetch_assoc($barang_list)): ?>
                        <option value="<?= $b['id'] ?>" 
                                data-harga="<?= (int)$b['harga'] ?>" 
                                <?= ($b['id'] == $data['id_barang']) ? 'selected' : '' ?>>
                            <?= $b['nama_barang'] ?> (Harga: Rp<?= number_format($b['harga']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" id="harga_jual" class="form-control" value="<?= (int)$data['harga_jual'] ?>" required oninput="hitungTotal()">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Jumlah Beli</label>
                    <input type="number" name="jumlah_baru" id="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required oninput="hitungTotal()">
                </div>
            </div>

            <div class="p-3 bg-light rounded-3 mb-4 text-end">
                <span class="text-muted d-block">Total Pembayaran Baru:</span>
                <h2 class="fw-bold text-primary mb-0">Rp <span id="total_tampil"><?= number_format($data['total_harga'], 0, ',', '.') ?></span></h2>
            </div>

            <button type="submit" name="update_penjualan" class="btn btn-primary w-100 py-2 fw-bold">
                <i class="bi bi-save me-2"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
function updateHarga() {
    const select = document.getElementById('id_barang');
    const selected = select.options[select.selectedIndex];
    const harga = selected.getAttribute('data-harga');
    document.getElementById('harga_jual').value = harga;
    hitungTotal();
}

function hitungTotal() {
    const harga = document.getElementById('harga_jual').value || 0;
    const jumlah = document.getElementById('jumlah').value || 0;
    const total = harga * jumlah;
    document.getElementById('total_tampil').innerText = total.toLocaleString('id-ID');
}
</script>
</body>
</html>