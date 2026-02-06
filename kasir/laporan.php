<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container mt-4">
    <div class="panel" style="background:#f8fafc;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.08);">
        <div class="panel-heading" style="padding:15px 20px;background:linear-gradient(90deg,#1e3a8a,#111827);color:#fff;border-radius:8px 8px 0 0;">
            <h4 style="margin:0;">Filter Laporan Penjualan</h4>
        </div>
        <div class="panel-body" style="padding:20px;">
            <form action="laporan.php" method="get">
                <table class="table table-borderless">
                    <tr>
                        <th>Dari Tanggal</th>
                        <th>Sampai Tanggal</th>
                        <th width="1%"></th>
                    </tr>
                    <tr>
                        <td><input type="date" name="tgl_dari" class="form-control" required></td>
                        <td><input type="date" name="tgl_sampai" class="form-control" required></td>
                        <td><input type="submit" class="btn btn-primary" value="Filter"></td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

<?php
if(isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])){
    $dari = $_GET['tgl_dari'];
    $sampai = $_GET['tgl_sampai'];
?>
    <div class="panel mt-4" style="background:#f8fafc;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.08);">
        <div class="panel-heading" style="padding:15px 20px;background:linear-gradient(90deg,#1e3a8a,#374151);color:#fff;border-radius:8px 8px 0 0;">
            <h4 style="margin:0;">Data Penjualan dari <b><?= $dari ?></b> sampai <b><?= $sampai ?></b></h4>
        </div>
        <div class="panel-body" style="padding:20px;">
            <a href="cetak_laporan.php?dari=<?= $dari ?>&sampai=<?= $sampai ?>" target="_blank" class="btn btn-primary mb-3">
                <i class="glyphicon glyphicon-print"></i> Cetak
            </a>

            <div style="overflow-x:auto;">
            <table class="table table-striped table-bordered" style="background:#ffffff;border-radius:8px;overflow:hidden;">
                <thead style="background:linear-gradient(90deg,#1e40af,#1e3a8a);color:#fff;">
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no=1;
                $query = "
                    SELECT p.id_jual, p.tgl_jual, b.nama_barang, p.total_harga, p.user_id, u.user_nama
                    FROM penjualan p
                    JOIN barang b ON p.id_barang = b.id_barang
                    JOIN user u ON p.user_id = u.user_id
                    WHERE DATE(p.tgl_jual) BETWEEN '$dari' AND '$sampai'
                    ORDER BY p.id_jual DESC
                ";
                $result = mysqli_query($koneksi, $query);

                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                                <td>{$no}</td>
                                <td>INV-{$row['id_jual']}</td>
                                <td>{$row['tgl_jual']}</td>
                                <td>{$row['nama_barang']}</td>
                                <td>Rp ".number_format($row['total_harga'])."</td>
                                <td>1</td>
                                <td>Rp ".number_format($row['total_harga'])."</td>
                                <td>{$row['user_nama']}</td>
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center'>Belum ada penjualan</td></tr>";
                }
                ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
<?php } ?>
</div>

<?php include '../footer.php'; ?>
