<?php
include '../koneksi.php';

$dari   = $_GET['dari'];
$sampai = $_GET['sampai'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Penjualan</title>
    <style>
        body{
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background:#fff;
            color:#111827;
        }

        .wrapper{
            width: 100%;
            padding: 20px;
        }

        .header{
            text-align:center;
            margin-bottom:25px;
        }

        .header h2{
            margin:0;
            font-size:22px;
            letter-spacing:1px;
        }

        .header p{
            margin:5px 0;
            font-size:14px;
            color:#374151;
        }

        hr{
            border:0;
            border-top:2px solid #1e3a8a;
            margin:20px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
            font-size:14px;
        }

        th{
            background:#1e3a8a;
            color:#fff;
            padding:10px;
            border:1px solid #1f2937;
            text-align:center;
        }

        td{
            padding:8px;
            border:1px solid #d1d5db;
            text-align:center;
        }

        tr:nth-child(even){
            background:#f9fafb;
        }

        .total{
            font-weight:bold;
            background:#e5e7eb;
        }

        .footer{
            margin-top:40px;
            text-align:right;
            font-size:13px;
            color:#374151;
        }

        @media print{
            body{
                margin:0;
            }
        }
    </style>
</head>

<body onload="window.print()">

<div class="wrapper">

    <div class="header">
        <h2>LAPORAN PENJUALAN</h2>
        <p>ATK STORE</p>
        <p>Periode: <b><?= $dari ?></b> s/d <b><?= $sampai ?></b></p>
    </div>

    <hr>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Harga</th>
                <th>Kasir</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $grand_total = 0;

        $query = "
            SELECT p.id_jual, p.tgl_jual, b.nama_barang, p.total_harga, u.user_nama
            FROM penjualan p
            JOIN barang b ON p.id_barang = b.id_barang
            JOIN user u ON p.user_id = u.user_id
            WHERE DATE(p.tgl_jual) BETWEEN '$dari' AND '$sampai'
            ORDER BY p.tgl_jual ASC
        ";

        $data = mysqli_query($koneksi, $query);

        if(mysqli_num_rows($data) > 0){
            while($d = mysqli_fetch_assoc($data)){
                $grand_total += $d['total_harga'];
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>INV-<?= $d['id_jual'] ?></td>
                <td><?= $d['tgl_jual'] ?></td>
                <td><?= $d['nama_barang'] ?></td>
                <td>Rp <?= number_format($d['total_harga']) ?></td>
                <td><?= $d['user_nama'] ?></td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
        }
        ?>
        </tbody>

        <tfoot>
            <tr class="total">
                <td colspan="4">TOTAL PENJUALAN</td>
                <td colspan="2">Rp <?= number_format($grand_total) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak pada: <?= date('d-m-Y H:i') ?>
    </div>

</div>

</body>
</html>
