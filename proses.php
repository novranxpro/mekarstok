<?php
include 'includes/koneksi.php';

if (isset($_POST['simpan_penjualan'])) {
    $id_barang = $_POST['id_barang'];
    $tgl       = $_POST['tanggal'];
    $pelanggan = $_POST['pelanggan'];
    $jumlah    = $_POST['jumlah'];
    $harga     = $_POST['harga_jual'];
    $total     = $jumlah * $harga;

    // 1. Simpan ke tabel penjualan
    $query_jual = "INSERT INTO penjualan (tanggal, id_barang, pelanggan, jumlah, total_harga) 
                   VALUES ('$tgl', '$id_barang', '$pelanggan', '$jumlah', '$total')";
    
    if (mysqli_query($conn, $query_jual)) {
        // 2. Update (Kurangi) stok di tabel barang
        mysqli_query($conn, "UPDATE barang SET kuantitas = kuantitas - $jumlah WHERE id = '$id_barang'");
        
        header("location:daftar_penjualan.php?pesan=sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// LOGIKA SIMPAN
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $merek = $_POST['merek'];
    $kat  = $_POST['kategori'];
    $biaya = $_POST['biaya'];
    $harga = $_POST['harga'];
    $qty   = $_POST['kuantitas'];
    $unit  = $_POST['unit'];

    $img = $_FILES['image']['name'];
    if($img != "") {
        move_uploaded_file($_FILES['image']['tmp_name'], "img/".$img);
    } else { $img = "default.png"; }

    mysqli_query($conn, "INSERT INTO barang (image, kode_barang, nama_barang, merek, kategori, biaya, harga, kuantitas, unit) 
                         VALUES ('$img', '$kode', '$nama', '$merek', '$kat', '$biaya', '$harga', '$qty', '$unit')");
    header("location:index.php");
}

// LOGIKA UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $merek = $_POST['merek'];
    $kat = $_POST['kategori'];
    $biaya = $_POST['biaya'];
    $harga = $_POST['harga'];
    $qty = $_POST['kuantitas'];
    $unit = $_POST['unit'];

    $img = $_FILES['image']['name'];
    if($img != "") {
        move_uploaded_file($_FILES['image']['tmp_name'], "img/".$img);
        $sql = "UPDATE barang SET image='$img', kode_barang='$kode', nama_barang='$nama', merek='$merek', kategori='$kat', biaya='$biaya', harga='$harga', kuantitas='$qty', unit='$unit' WHERE id='$id'";
    } else {
        $sql = "UPDATE barang SET kode_barang='$kode', nama_barang='$nama', merek='$merek', kategori='$kat', biaya='$biaya', harga='$harga', kuantitas='$qty', unit='$unit' WHERE id='$id'";
    }
    mysqli_query($conn, $sql);
    header("location:index.php");
}

// LOGIKA HAPUS & DUPLIKAT (Tetap seperti kode sebelumnya)
if (isset($_GET['aksi'])) {
    $id = $_GET['id'];
    if ($_GET['aksi'] == 'hapus') {
        mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");
    } elseif ($_GET['aksi'] == 'duplikat') {
        $d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'"));
        $k = $d['kode_barang']."-COPY";
        mysqli_query($conn, "INSERT INTO barang (image, kode_barang, nama_barang, merek, kategori, biaya, harga, kuantitas, unit) 
                             VALUES ('{$d['image']}', '$k', '{$d['nama_barang']} (Copy)', '{$d['merek']}', '{$d['kategori']}', '{$d['biaya']}', '{$d['harga']}', '{$d['kuantitas']}', '{$d['unit']}')");
    }
    header("location:index.php");
}
?>