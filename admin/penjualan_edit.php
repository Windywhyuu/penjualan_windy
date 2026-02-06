<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['cart'])) {
    header("Location: penjualan.php");
    exit;
}

if (isset($_POST['key'], $_POST['jumlah'], $_POST['id_barang'])) {

    $key = (int) $_POST['key'];
    $jumlah = (int) $_POST['jumlah'];
    $id_barang = (int) $_POST['id_barang'];

    if ($jumlah < 1) {
        $jumlah = 1;
    }

    $q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id_barang'");
    $barang = mysqli_fetch_assoc($q);

    if ($barang && isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key] = [
            'id_barang'   => $barang['id_barang'],
            'nama_barang' => $barang['nama_barang'],
            'harga'       => $barang['harga_jual'],
            'jumlah'      => $jumlah
        ];
    }
}

header("Location: penjualan.php");
exit;
?>
