<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: penjualan.php?pesan=kosong");
    exit;
}

$user_id = $_SESSION['user_id'];
$tgl = date('Y-m-d');

mysqli_begin_transaction($koneksi);

try {

    foreach ($_SESSION['cart'] as $item) {

        $id_barang = (int)$item['id_barang'];
        $jumlah    = (int)$item['jumlah'];
        $harga     = (int)$item['harga'];

        if ($jumlah < 1) {
            throw new Exception("Jumlah tidak valid");
        }

        // cek stok
        $cek = mysqli_query($koneksi, "
            SELECT stok FROM barang 
            WHERE id_barang='$id_barang'
        ");
        $data = mysqli_fetch_assoc($cek);

        if ($data['stok'] < $jumlah) {
            throw new Exception("Stok tidak mencukupi");
        }

        $total_harga = $harga * $jumlah;

        // SIMPAN PENJUALAN (LENGKAP)
        mysqli_query($koneksi, "
            INSERT INTO penjualan 
            (id_barang, jumlah, user_id, tgl_jual, total_harga)
            VALUES 
            ('$id_barang','$jumlah','$user_id','$tgl','$total_harga')
        ");

        // UPDATE STOK
        mysqli_query($koneksi, "
            UPDATE barang 
            SET stok = stok - $jumlah
            WHERE id_barang='$id_barang'
        ");
    }

    mysqli_commit($koneksi);

    unset($_SESSION['cart']);

    // 👉 LANGSUNG KE INVOICE
    header("Location: penjualan_invoice.php?tgl=$tgl");
    exit;

} catch (Exception $e) {

    mysqli_rollback($koneksi);
    header("Location: penjualan.php?pesan=gagal");
    exit;
}
