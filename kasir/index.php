<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container mt-4">

    <h3 class="text-center mb-4" style="font-weight:700;color:#111827;">Dashboard Kasir</h3>

    <!-- ===== 4 PANEL INFO ===== -->
    <div class="dashboard-box">
        <div class="row">

            <!-- TOTAL BARANG -->
           <div class="dashboard-box">
    <div class="row">

        <!-- TOTAL BARANG -->
        <div class="col-md-3 mb-3">
            <div class="panel" style="background:#f9fafb;border-radius:10px;box-shadow:0 6px 15px rgba(0,0,0,0.08);transition:0.3s;">
                <div class="panel-heading d-flex align-items-center" style="padding:20px;">
                    <div style="background:#6b7280;color:#fff;border-radius:12px;padding:18px;font-size:1.5rem;margin-right:15px;">
                        <i class="glyphicon glyphicon-folder-open"></i>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:1.6rem;font-weight:700;">
                            <?= mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM barang")); ?>
                        </h3>
                        <small style="color:#6b7280;">Total Barang</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL PENJUALAN -->
        <div class="col-md-3 mb-3">
            <div class="panel" style="background:#f9fafb;border-radius:10px;box-shadow:0 6px 15px rgba(0,0,0,0.08);transition:0.3s;">
                <div class="panel-heading d-flex align-items-center" style="padding:20px;">
                    <div style="background:#4b5563;color:#fff;border-radius:12px;padding:18px;font-size:1.5rem;margin-right:15px;">
                        <i class="glyphicon glyphicon-shopping-cart"></i>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:1.6rem;font-weight:700;">
                            <?= mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM penjualan")); ?>
                        </h3>
                        <small style="color:#6b7280;">Total Penjualan</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL USER -->
        <div class="col-md-3 mb-3">
            <div class="panel" style="background:#f9fafb;border-radius:10px;box-shadow:0 6px 15px rgba(0,0,0,0.08);transition:0.3s;">
                <div class="panel-heading d-flex align-items-center" style="padding:20px;">
                    <div style="background:#9ca3af;color:#fff;border-radius:12px;padding:18px;font-size:1.5rem;margin-right:15px;">
                        <i class="glyphicon glyphicon-user"></i>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:1.6rem;font-weight:700;">
                            <?= mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM user")); ?>
                        </h3>
                        <small style="color:#6b7280;">Total User</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL OMSET -->
        <div class="col-md-3 mb-3">
            <div class="panel" style="background:#f9fafb;border-radius:10px;box-shadow:0 6px 15px rgba(0,0,0,0.08);transition:0.3s;">
                <div class="panel-heading d-flex align-items-center" style="padding:20px;">
                    <div style="background:#6b7280;color:#fff;border-radius:12px;padding:18px;font-size:1.5rem;margin-right:15px;">
                        <i class="glyphicon glyphicon-stats"></i>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:1.6rem;font-weight:700;">
                            <?php
                            $omset = mysqli_fetch_assoc(
                                mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan")
                            );
                            echo "Rp ".number_format($omset['total'] ?? 0);
                            ?>
                        </h3>
                        <small style="color:#6b7280;">Total Omset</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* Hover efek panel */
.panel:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}
</style>

        </div>
    </div>

    <!-- ===== TABEL PENJUALAN ===== -->
    <div style="overflow-x:auto;margin-top:20px;">
        <table class="table" style="background:#ffffff;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.05);border-collapse: separate;border-spacing:0 8px;">
        <thead class="text-center" style="background:linear-gradient(90deg,#6b7280,#4b5563);color:#fff;">
            <tr>
                <th style="border:none;padding:12px 15px;">No</th>
                <th style="border:none;padding:12px 15px;">Invoice</th>
                <th style="border:none;padding:12px 15px;">Tanggal</th>
                <th style="border:none;padding:12px 15px;">Nama Barang</th>
                <th style="border:none;padding:12px 15px;">Total Harga</th>
                <th style="border:none;padding:12px 15px;">Petugas</th>
                <th style="border:none;padding:12px 15px;">Role</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $query = "
            SELECT 
                p.id_jual,
                b.nama_barang,
                p.total_harga,
                p.tgl_jual,
                u.user_nama,
                u.user_status
            FROM penjualan p
            JOIN barang b ON p.id_barang = b.id_barang
            JOIN user u ON p.user_id = u.user_id
            ORDER BY p.id_jual DESC
        ";

        $result = mysqli_query($koneksi, $query);

        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                $role  = ($row['user_status']==1) ? 'admin' : 'kasir';
                $label = ($row['user_status']==1) ? 'primary' : 'success';

                echo "<tr style='background:#f9fafb;'>
                        <td class='text-center'>{$no}</td>
                        <td class='text-center'>INV-{$row['id_jual']}</td>
                        <td class='text-center'>{$row['tgl_jual']}</td>
                        <td>{$row['nama_barang']}</td>
                        <td class='text-center'>Rp ".number_format($row['total_harga'])."</td>
                        <td>{$row['user_nama']}</td>
                        <td class='text-center'>
                            <span class='label label-{$label}'>{$role}</span>
                        </td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr>
                    <td colspan='7' class='text-center'>Belum ada transaksi</td>
                  </tr>";
        }
        ?>
        </tbody>
        </table>
    </div>

</div>

<?php include '../footer.php'; ?>
