<?php
include 'includes/koneksi.php';

if (isset($_POST['simpan_penjualan'])) {
    $tgl        = $_POST['tanggal'];
    $id_barang  = $_POST['id_barang'];
    $pelanggan  = mysqli_real_escape_string($conn, $_POST['pelanggan']);
    $jumlah     = $_POST['jumlah'];
    $harga_jual = $_POST['harga_jual'];
    $total      = $jumlah * $harga_jual;

    // 1. Simpan Transaksi ke Tabel Penjualan
    $query_simpan = "INSERT INTO penjualan (tanggal, id_barang, pelanggan, jumlah, harga_jual, total_harga) 
                     VALUES ('$tgl', '$id_barang', '$pelanggan', '$jumlah', '$harga_jual', '$total')";
    
    if (mysqli_query($conn, $query_simpan)) {
        // 2. Update Stok Barang (Kurangi jumlah)
        mysqli_query($conn, "UPDATE barang SET kuantitas = kuantitas - $jumlah WHERE id = '$id_barang'");
        
        // Redirect ke daftar penjualan
        header("location:daftar_penjualan.php?status=sukses");
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
}

// Tambahkan logika ini di file proses_penjualan.php
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];

    // 1. Ambil data penjualan dulu untuk tahu jumlah barang yang akan dikembalikan ke stok
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_barang, jumlah FROM penjualan WHERE id='$id'"));
    $id_barang = $data['id_barang'];
    $jumlah    = $data['jumlah'];

    // 2. Kembalikan stok ke tabel barang
    mysqli_query($conn, "UPDATE barang SET kuantitas = kuantitas + $jumlah WHERE id = '$id_barang'");

    // 3. Hapus data penjualan
    mysqli_query($conn, "DELETE FROM penjualan WHERE id='$id'");

    header("location:daftar_penjualan.php?pesan=terhapus");
}

// Tambahkan di proses_penjualan.php

if (isset($_POST['update_penjualan'])) {
    $id_penjualan   = $_POST['id_penjualan'];
    $id_barang_lama = $_POST['id_barang_lama'];
    $jumlah_lama    = $_POST['jumlah_lama'];

    $tgl            = $_POST['tanggal'];
    $id_barang_baru = $_POST['id_barang'];
    $pelanggan      = mysqli_real_escape_string($conn, $_POST['pelanggan']);
    $jumlah_baru    = $_POST['jumlah_baru'];
    $harga_jual     = $_POST['harga_jual'];
    $total_baru     = $jumlah_baru * $harga_jual;

    // LANGKAH 1: Kembalikan stok lama
    mysqli_query($conn, "UPDATE barang SET kuantitas = kuantitas + $jumlah_lama WHERE id = '$id_barang_lama'");

    // LANGKAH 2: Kurangi stok baru
    mysqli_query($conn, "UPDATE barang SET kuantitas = kuantitas - $jumlah_baru WHERE id = '$id_barang_baru'");

    // LANGKAH 3: Update data penjualan
    $sql_update = "UPDATE penjualan SET 
                    tanggal = '$tgl', 
                    id_barang = '$id_barang_baru', 
                    pelanggan = '$pelanggan', 
                    jumlah = '$jumlah_baru', 
                    harga_jual = '$harga_jual', 
                    total_harga = '$total_baru' 
                   WHERE id = '$id_penjualan'";

    if (mysqli_query($conn, $sql_update)) {
        header("location:daftar_penjualan.php?status=updated");
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>