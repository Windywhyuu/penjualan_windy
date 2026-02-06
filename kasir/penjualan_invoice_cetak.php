<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$tgl=date('d-m-Y'); $jam=date('H:i:s');
?>

<!DOCTYPE html>
<html>
<head>
<title>Cetak Struk</title>
<style>
*{font-family:Courier New;font-size:12px}
.print-box{
width:300px;margin:auto;
border:2px solid #000;padding:12px
}
table{width:100%}
.total{font-weight:bold;border-top:1px solid #000}
@media print{
@page{size:80mm auto;margin:0}
}
</style>
</head>

<body onload="window.print()">

<div class="print-box">
<center>
<b>ATK STORE</b><br>
Jl. Raya Sekolah No.12<br>Kendal
</center>
<hr>

Tanggal: <?= $tgl ?><br>
Jam: <?= $jam ?><br>
Kasir: <?= $_SESSION['user_nama'] ?>

<hr>

<table>
<tr><th>Barang</th><th>Qty</th><th>Total</th></tr>

<?php
$total=0;
foreach($_SESSION['cart'] as $v){
$sub=$v['harga']*$v['jumlah'];
$total+=$sub;
?>
<tr>
<td><?= $v['nama_barang'] ?></td>
<td align="center"><?= $v['jumlah'] ?></td>
<td align="right"><?= number_format($sub) ?></td>
</tr>
<?php } ?>

<tr class="total">
<td colspan="2">TOTAL</td>
<td align="right"><?= number_format($total) ?></td>
</tr>
</table>

<hr>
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
