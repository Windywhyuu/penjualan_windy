<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['cart'])) {
    exit;
}

$tanggal = date('d-m-Y');
$jam     = date('H:i:s');
?>

<!DOCTYPE html>
<html>
<head>
<title>Cetak Struk</title>

<style>
*{
    font-family: 'Courier New', monospace;
    font-size: 12px;
}
body{
    background:#f3f4f6;
}
.print-box{
    width:300px;
    margin:auto;
    background:#fff;
    padding:12px;
    border:1px dashed #000;
}
.header{
    text-align:center;
    margin-bottom:8px;
}
.header h3{
    margin:0;
    font-size:16px;
    letter-spacing:1px;
}
.header p{
    margin:2px 0;
    font-size:11px;
}
.line{
    border-top:1px dashed #000;
    margin:8px 0;
}
.info{
    margin-bottom:6px;
}
.info span{
    display:block;
}
table{
    width:100%;
    border-collapse:collapse;
}
table th{
    text-align:left;
    border-bottom:1px dashed #000;
    padding-bottom:4px;
}
table td{
    padding:4px 0;
}
.qty{
    text-align:center;
}
.price{
    text-align:right;
}
.total{
    font-weight:bold;
    border-top:1px dashed #000;
}
.footer{
    text-align:center;
    margin-top:8px;
    font-size:11px;
}
@media print {
    @page {
        size: 80mm auto;
        margin: 0;
    }
    body {
        background: #fff;
.print-box {
    border: 2px solid #000;
}

}

</style>

</head>

<body onload="window.print()">

<div class="print-box">

    <div class="header">
        <h3>ATK STORE</h3>
        <p>Jl. Pendidikan No.12</p>
        <p>Kendal</p>
    </div>

    <div class="line"></div>

    <div class="info">
        <span>Tanggal : <?= $tanggal ?></span>
        <span>Jam     : <?= $jam ?></span>
        <span>Kasir   : <?= $_SESSION['user_nama'] ?></span>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <th>Barang</th>
            <th class="qty">Qty</th>
            <th class="price">Subtotal</th>
        </tr>

        <?php
        $total = 0;
        foreach($_SESSION['cart'] as $item){
            $subtotal = $item['harga'] * $item['jumlah'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $item['nama_barang'] ?></td>
            <td class="qty"><?= $item['jumlah'] ?></td>
            <td class="price"><?= number_format($subtotal) ?></td>
        </tr>
        <?php } ?>

        <tr class="total">
            <td colspan="2">TOTAL</td>
            <td class="price"><?= number_format($total) ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <center>
    <small>
        Terima kasih atas kepercayaan Anda <br>
        Barang yang sudah dibeli tidak dapat dikembalikan
    </small><br><br>
    <span style="font-size:14px">★ ATK STORE ★</span>
</center>


</div>

</body>
</html>
