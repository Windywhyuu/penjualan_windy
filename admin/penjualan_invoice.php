<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: penjualan.php");
    exit;
}

$tanggal = date('d-m-Y');
$jam     = date('H:i:s');
?>
<!DOCTYPE html>
<html>
<head>
<title>Invoice Penjualan</title>

<link rel="stylesheet" href="../asset/css/bootstrap.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
/* ===== BODY ===== */
body{
    background:#f4f6f9;
    font-family:'Segoe UI', Tahoma, sans-serif;
    color:#1f2937;
    position:relative;
    overflow-x:hidden;
}

/* ===== ICON BACKGROUND FULL ===== */
body::before{
    content:
    "\f07a   \f0f6   \f108   \f15c   \f07a   \f0f6   \f108   \f15c
     \f108   \f15c   \f07a   \f0f6   \f108   \f15c   \f07a   \f0f6
     \f07a   \f0f6   \f108   \f15c   \f07a   \f0f6   \f108   \f15c
     \f07a   \f0f6   \f108   \f15c   \f07a   \f0f6   \f108   \f15c
     \f07a   \f0f6   \f108   \f15c   \f07a   \f0f6   \f108   \f15c
     \f07a   \f0f6   \f108   \f15c   \f07a   \f0f6   \f108   \f15c
     \f07a   \f0f6   \f108   \f15c   \f07a   \f0f6   \f108   \f15c";
    font-family:"FontAwesome";
    position:fixed;
    inset:0;
    font-size:44px;
    line-height:120px;
    letter-spacing:90px;
    color:rgba(59,130,246,.10);
    z-index:0;
    pointer-events:none;
    white-space:pre-wrap;
    padding:40px;
}

/* ===== INVOICE WRAPPER ===== */
.invoice-wrapper{
    max-width:900px;
    margin:55px auto;
    background:linear-gradient(180deg,#f1f5ff,#ffffff);
    border-radius:16px;
    box-shadow:
        0 14px 34px rgba(30,64,175,.18),
        0 4px 10px rgba(0,0,0,.06);
    overflow:hidden;
    position:relative;
    z-index:1;
}

/* ===== HEADER ===== */
.invoice-header{
    padding:34px 30px;
    background:linear-gradient(90deg,#e8f0ff,#f8fbff);
    border-bottom:1px solid #dbeafe;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.invoice-title{
    display:flex;
    gap:14px;
    align-items:center;
}

.invoice-title i{
    font-size:34px;
    color:#2563eb;
}

.invoice-title h2{
    margin:0;
    font-size:22px;
    font-weight:600;
}

.invoice-title small{
    font-size:13px;
    color:#64748b;
}

.invoice-meta{
    text-align:right;
    font-size:14px;
    color:#374151;
}

/* ===== BODY ===== */
.invoice-body{
    padding:34px;
    background:#ffffff;
}

/* INFO */
.info-box{
    display:flex;
    justify-content:space-between;
    background:linear-gradient(180deg,#f1f5ff,#ffffff);
    padding:20px 24px;
    border-radius:12px;
    border:1px solid #e0e7ff;
    margin-bottom:28px;
    font-size:14px;
}

/* ===== TABLE ===== */
.table thead th{
    background:#f3f4f6;
    color:#374151;
    text-align:center;
    font-weight:600;
    padding:14px;
    border-bottom:2px solid #e5e7eb;
}

.table td{
    padding:14px;
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#f9fafb;
}

.text-right{ text-align:right; }
.text-center{ text-align:center; }

/* TOTAL */
.total-row td{
    background:#eef2ff;
    font-size:18px;
    font-weight:600;
    border-top:2px solid #c7d2fe;
}

/* ACTION */
.invoice-action{
    text-align:center;
    margin-top:28px;
}

.btn-print{
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    padding:13px 40px;
    border-radius:40px;
    font-size:15px;
    font-weight:600;
    border:none;
    box-shadow:0 8px 22px rgba(37,99,235,.35);
    transition:.3s;
}

.btn-print i{
    margin-right:8px;
}

.btn-print:hover{
    background:linear-gradient(135deg,#1e3a8a,#1d4ed8);
    box-shadow:0 10px 26px rgba(37,99,235,.45);
    transform:translateY(-2px);
    color:#fff;
}

/* FOOTER */
.invoice-footer{
    text-align:center;
    padding:24px;
    border-top:1px solid #e5e7eb;
    background:#f8fafc;
    font-size:14px;
    color:#64748b;
}
</style>
</head>

<body>

<div class="invoice-wrapper">

    <!-- HEADER -->
    <div class="invoice-header">
        <div class="invoice-title">
            <i class="fa fa-file-text-o"></i>
            <div>
                <h2>Invoice Penjualan</h2>
                <small>Sistem Kasir • ATK Store</small>
            </div>
        </div>
        <div class="invoice-meta">
            <b>Tanggal</b> : <?= $tanggal ?><br>
            <b>Jam</b> : <?= $jam ?>
        </div>
    </div>

    <!-- BODY -->
    <div class="invoice-body">

        <div class="info-box">
            <div>
                <b>Kasir</b><br>
                <?= $_SESSION['user_nama'] ?>
            </div>
            <div style="text-align:right">
                <b>Status</b><br>
                Transaksi Selesai
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Barang</th>
                    <th width="140">Harga</th>
                    <th width="80">Qty</th>
                    <th width="160">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $total = 0;
            foreach($_SESSION['cart'] as $item){
                $subtotal = $item['harga'] * $item['jumlah'];
                $total += $subtotal;
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $item['nama_barang'] ?></td>
                    <td class="text-right">Rp <?= number_format($item['harga']) ?></td>
                    <td class="text-center"><?= $item['jumlah'] ?></td>
                    <td class="text-right"><b>Rp <?= number_format($subtotal) ?></b></td>
                </tr>
            <?php } ?>
                <tr class="total-row">
                    <td colspan="4" class="text-right">TOTAL BAYAR</td>
                    <td class="text-right">
                        Rp <?= number_format($total) ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="invoice-action">
            <a href="penjualan_invoice_cetak.php" target="_blank" class="btn btn-print">
                <i class="glyphicon glyphicon-print"></i>
                Cetak Struk
            </a>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="invoice-footer">
        Terima kasih telah berbelanja • Simpan struk ini sebagai bukti transaksi
    </div>

</div>

</body>
</html>
