<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container" style="margin-top:40px; margin-bottom:40px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <!-- FILTER LAPORAN -->
    <div style="
        background:#eef4ff;
        border-radius:14px;
        box-shadow:0 8px 22px rgba(30,58,138,0.18);
        padding:26px;
        margin-bottom:35px;
        border-left:6px solid #1e3a8a;
    ">
        <h4 style="color:#1e3a8a; font-weight:700; margin-bottom:20px;">
            Filter Laporan Penjualan
        </h4>

        <form action="laporan.php" method="get"
              style="display:flex; gap:18px; flex-wrap:wrap; align-items:flex-end;">

            <div style="flex:1; min-width:180px;">
                <label style="font-weight:600; color:#374151;">Dari Tanggal</label>
                <input type="date" name="tgl_dari" required
                       class="form-control"
                       style="padding:11px; border-radius:8px; border:1px solid #cbd5e1;">
            </div>

            <div style="flex:1; min-width:180px;">
                <label style="font-weight:600; color:#374151;">Sampai Tanggal</label>
                <input type="date" name="tgl_sampai" required
                       class="form-control"
                       style="padding:11px; border-radius:8px; border:1px solid #cbd5e1;">
            </div>

            <div>
                <button type="submit"
                        style="
                        padding:11px 30px;
                        border:none;
                        border-radius:8px;
                        background:linear-gradient(90deg,#2563eb,#1e40af);
                        color:#fff;
                        font-weight:600;
                        cursor:pointer;">
                    Filter
                </button>
            </div>
        </form>
    </div>

<?php
if(isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])){
    $dari   = $_GET['tgl_dari'];
    $sampai = $_GET['tgl_sampai'];
?>

    <!-- DATA LAPORAN -->
    <div style="
        background:#ffffff;
        border-radius:14px;
        box-shadow:0 10px 26px rgba(30,64,175,0.15);
        padding:24px;
        border-top:5px solid #1e40af;
    ">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h4 style="margin:0; font-weight:700; color:#1e3a8a;">
                Data Penjualan
                <span style="font-size:0.95rem; color:#475569;">
                    (<?= $dari ?> s/d <?= $sampai ?>)
                </span>
            </h4>

            <a href="cetak_laporan.php?dari=<?= $dari ?>&sampai=<?= $sampai ?>"
               target="_blank"
               style="
               padding:9px 22px;
               background:linear-gradient(90deg,#2563eb,#1e40af);
               color:#fff;
               border-radius:8px;
               text-decoration:none;
               font-weight:600;">
                <i class="glyphicon glyphicon-print"></i> Cetak
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table style="
                width:100%;
                border-collapse:separate;
                border-spacing:0 10px;
                font-size:0.95rem;
            ">
                <thead style="background:linear-gradient(90deg,#1e40af,#1e3a8a); color:#fff;">
                    <tr>
                        <th style="padding:12px;">No</th>
                        <th style="padding:12px;">Invoice</th>
                        <th style="padding:12px;">Tanggal</th>
                        <th style="padding:12px;">Barang</th>
                        <th style="padding:12px;">Harga</th>
                        <th style="padding:12px;">Qty</th>
                        <th style="padding:12px;">Total</th>
                        <th style="padding:12px;">Kasir</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $no = 1;
                $query = "
                    SELECT p.id_jual, p.tgl_jual, b.nama_barang, p.total_harga, u.user_nama
                    FROM penjualan p
                    JOIN barang b ON p.id_barang = b.id_barang
                    JOIN user u ON p.user_id = u.user_id
                    WHERE DATE(p.tgl_jual) BETWEEN '$dari' AND '$sampai'
                    ORDER BY p.id_jual DESC
                ";
                $result = mysqli_query($koneksi, $query);

                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        echo "
                        <tr style='
                            background:#f1f5ff;
                            border-radius:8px;
                            transition:0.2s;
                        '
                        onmouseover=\"this.style.background='#e0e7ff'\"
                        onmouseout=\"this.style.background='#f1f5ff'\">
                            <td style='padding:12px; text-align:center;'>{$no}</td>
                            <td style='padding:12px; text-align:center;'>INV-{$row['id_jual']}</td>
                            <td style='padding:12px; text-align:center;'>{$row['tgl_jual']}</td>
                            <td style='padding:12px;'>{$row['nama_barang']}</td>
                            <td style='padding:12px; text-align:right;'>Rp ".number_format($row['total_harga'])."</td>
                            <td style='padding:12px; text-align:center;'>1</td>
                            <td style='padding:12px; text-align:right;'>Rp ".number_format($row['total_harga'])."</td>
                            <td style='padding:12px;'>{$row['user_nama']}</td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr>
                        <td colspan='8' style='text-align:center; padding:14px; color:#64748b;'>
                            Belum ada penjualan
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

<?php } ?>

</div>

<?php include '../footer.php'; ?>
