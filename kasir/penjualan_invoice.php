<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['cart']) || count($_SESSION['cart'])==0){
    header("Location: penjualan.php"); 
    exit;
}

$tgl = date('d-m-Y');
$jam = date('H:i:s');
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice Penjualan</title>
<link rel="stylesheet" href="../asset/css/bootstrap.css">
<style>
body {
    background-color: #f3f4f6;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.invoice-card {
    max-width: 900px;
    margin: 50px auto;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    background: #fff;
    border-top: 6px solid #4b5563; /* aksen profesional */
}

.invoice-header {
    text-align: center;
    padding: 25px;
    background: linear-gradient(90deg,#6b7280,#4b5563);
    color: #fff;
}

.invoice-header h3 {
    margin-bottom: 5px;
    font-weight: 700;
    letter-spacing: 1px;
}

.invoice-header small {
    font-size: 0.9rem;
    color: #d1d5db;
}

.invoice-info {
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    background: #f9fafb;
    border-bottom: 1px solid #d1d5db;
}

.invoice-info div {
    flex: 1;
    min-width: 120px;
}

.invoice-info p, .invoice-info b {
    margin: 0;
    font-size: 0.95rem;
    color: #111827;
}

/* Tabel Penjualan */
.table-container {
    padding: 25px 30px;
}

.table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
    font-size: 0.95rem;
}

.table thead th {
    background: linear-gradient(90deg,#e5e7eb,#d1d5db);
    color: #111827;
    font-weight: 600;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
}

.table tbody td {
    padding: 12px;
    border: 1px solid #e5e7eb;
    color: #1f2937;
}

.table tbody tr:nth-child(odd) td {
    background: #f9fafb;
}

.table tbody tr:nth-child(even) td {
    background: #f3f4f6;
}

.table tfoot td {
    font-weight: 700;
    background: #e5e7eb;
    border: 1px solid #cbd5e1;
    padding: 12px;
    color: #111827;
}

.btn-print {
    background-color: #4b5563;
    border-color: #4b5563;
    color: #fff;
    transition: 0.3s;
    font-weight: 600;
}

.btn-print:hover {
    background-color: #374151;
    border-color: #374151;
}
</style>
</head>

<body>

<div class="invoice-card">
    <!-- Header -->
    <div class="invoice-header">
        <h3>INVOICE PENJUALAN</h3>
        <small>ATK STORE</small>
    </div>

    <!-- Info Kasir, Tanggal, Jam -->
    <div class="invoice-info">
        <div><b>Kasir:</b> <?= $_SESSION['user_nama'] ?></div>
        <div><b>Tanggal:</b> <?= $tgl ?></div>
        <div><b>Jam:</b> <?= $jam ?></div>
    </div>

    <!-- Tabel Penjualan -->
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no=1; 
            $total=0;
            foreach($_SESSION['cart'] as $v){
                $sub=$v['harga']*$v['jumlah'];
                $total+=$sub;
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $v['nama_barang'] ?></td>
                    <td>Rp <?= number_format($v['harga']) ?></td>
                    <td><?= $v['jumlah'] ?></td>
                    <td>Rp <?= number_format($sub) ?></td>
                </tr>
            <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">TOTAL</td>
                    <td>Rp <?= number_format($total) ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-4">
            <a href="penjualan_invoice_cetak.php" target="_blank" class="btn btn-print btn-lg">
                <i class="glyphicon glyphicon-print"></i> Cetak Struk
            </a>
        </div>
    </div>
</div>

</body>
</html>
