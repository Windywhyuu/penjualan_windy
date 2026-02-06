<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
/* ===== JUDUL DASHBOARD ===== */
.dashboard-title {
    background: linear-gradient(135deg, #020617, #1f2937);
    color: #fff;
    padding: 14px 22px;
    border-radius: 14px;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 25px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* ===== BOX PEMBUNGKUS ===== */
.dashboard-box {
    background: #ffffff;
    padding: 25px;
    border-radius: 18px;
    margin-bottom: 30px;
    box-shadow: 0 14px 35px rgba(0,0,0,0.08);
}

/* ===== PANEL STATISTIK ===== */
.panel-stat {
    border: none;
    border-radius: 16px;
    color: #fff;
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.panel-stat:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.35);
}

.panel-stat .panel-heading {
    border-radius: 16px;
    padding: 22px;
    position: relative;
    overflow: hidden;
}

.panel-stat h3 {
    font-size: 30px;
    font-weight: 700;
    margin: 0;
}

.panel-stat small {
    display: block;
    margin-top: 6px;
    font-size: 14px;
    opacity: 0.85;
}

.icon-bg {
    position: absolute;
    right: 18px;
    bottom: 10px;
    font-size: 64px;
    opacity: 0.12;
}

/* ===== WARNA ===== */
.bg-barang {
    background: linear-gradient(135deg, #1f2937, #2563eb);
}
.bg-penjualan {
    background: linear-gradient(135deg, #111827, #1e40af);
}
.bg-user {
    background: linear-gradient(135deg, #1f2937, #0ea5e9);
}
.bg-omset {
    background: linear-gradient(135deg, #020617, #1d4ed8);
}

/* ===== TABEL ===== */
.table-card {
    background: #ffffff;
    padding: 22px;
    border-radius: 18px;
    box-shadow: 0 14px 35px rgba(0,0,0,0.08);
}

.table thead th {
    background: #1f2937;
    color: #fff;
    text-align: center;
    vertical-align: middle !important;
}

.table tbody tr:hover {
    background: #f1f5f9;
    transition: 0.2s;
}
</style>

<div class="container mt-4">

    <!-- ===== JUDUL ===== -->
    <div class="dashboard-title">
        <i class="glyphicon glyphicon-dashboard"></i> Dashboard Admin
    </div>

    <!-- ===== PANEL INFO ===== -->
    <div class="dashboard-box">
        <div class="row">

            <div class="col-md-3">
                <div class="panel panel-stat bg-barang">
                    <div class="panel-heading">
                        <div class="icon-bg">
                            <i class="glyphicon glyphicon-folder-open"></i>
                        </div>
                        <h3>
                            <?= mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM barang")); ?>
                        </h3>
                        <small>Total Barang</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-stat bg-penjualan">
                    <div class="panel-heading">
                        <div class="icon-bg">
                            <i class="glyphicon glyphicon-shopping-cart"></i>
                        </div>
                        <h3>
                            <?= mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM penjualan")); ?>
                        </h3>
                        <small>Total Penjualan</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-stat bg-user">
                    <div class="panel-heading">
                        <div class="icon-bg">
                            <i class="glyphicon glyphicon-user"></i>
                        </div>
                        <h3>
                            <?= mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM user")); ?>
                        </h3>
                        <small>Total User</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-stat bg-omset">
                    <div class="panel-heading">
                        <div class="icon-bg">
                            <i class="glyphicon glyphicon-stats"></i>
                        </div>
                        <h3>
                            <?php
                            $omset = mysqli_fetch_assoc(
                                mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan")
                            );
                            echo "Rp ".number_format($omset['total'] ?? 0);
                            ?>
                        </h3>
                        <small>Total Omset</small>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ===== TABEL TRANSAKSI ===== -->
    <div class="table-card">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Total Harga</th>
                    <th>Petugas</th>
                    <th>Role</th>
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
                    $role = ($row['user_status']==1) ? 'Admin' : 'Kasir';
                    $label = ($row['user_status']==1) ? 'primary' : 'success';

                    echo "<tr>
                        <td class='text-center'>{$no}</td>
                        <td class='text-center'>INV-{$row['id_jual']}</td>
                        <td>{$row['tgl_jual']}</td>
                        <td>{$row['nama_barang']}</td>
                        <td>Rp ".number_format($row['total_harga'])."</td>
                        <td>{$row['user_nama']}</td>
                        <td class='text-center'>
                            <span class='label label-{$label}'>{$role}</span>
                        </td>
                    </tr>";
                    $no++;
                }
            } else {
                echo "<tr>
                        <td colspan='7' class='text-center'>Belum ada data penjualan</td>
                      </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../footer.php'; ?>
