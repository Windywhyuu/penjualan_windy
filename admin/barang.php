<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
/* ===== CARD CONTAINER ===== */
.card-table {
    background: #ffffff;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

/* ===== TABLE STYLE ===== */
.table-elegant {
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 0;
}

.table-elegant thead {
    background: #1f2937;
    color: #fff;
}

.table-elegant thead th {
    text-align: center;
    border: none;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.table-elegant tbody td {
    vertical-align: middle;
    border-top: 1px solid #e5e7eb;
}

.table-elegant tbody tr:hover {
    background: #f1f5f9;
    transition: 0.2s;
}

/* ===== BUTTON STYLE ===== */
.btn-soft {
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 13px;
}

.btn-warning {
    background: #facc15;
    border: none;
    color: #1f2937;
}

.btn-warning:hover {
    background: #eab308;
}

.btn-danger {
    background: #ef4444;
    border: none;
}

.btn-danger:hover {
    background: #dc2626;
}

/* ===== HEADER JUDUL ===== */
.page-title {
    font-weight: 700;
    color: #1f2937;
}
</style>

<div class="container mt-4">

    <h3 class="text-center mb-4 page-title">Data Barang</h3>

    <a href="barang_tambah.php" class="btn btn-primary mb-3">
        <i class="glyphicon glyphicon-plus"></i> Tambah Barang
    </a>

    <div class="card-table">
        <table class="table table-elegant">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th width="80">Stok</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $query = "SELECT * FROM barang ORDER BY id_barang DESC";
            $result = mysqli_query($koneksi, $query);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                            <td class='text-center'>{$no}</td>
                            <td>{$row['nama_barang']}</td>
                            <td>Rp ".number_format($row['harga_beli'])."</td>
                            <td>Rp ".number_format($row['harga_jual'])."</td>
                            <td class='text-center'>{$row['stok']}</td>
                            <td class='text-center'>
                                <a href='barang_edit.php?id={$row['id_barang']}' class='btn btn-warning btn-soft'>
                                    <i class='glyphicon glyphicon-pencil'></i>
                                </a>
                                <a href='barang_hapus.php?id={$row['id_barang']}' 
                                   class='btn btn-danger btn-soft'
                                   onclick='return confirm(\"Yakin ingin menghapus?\");'>
                                    <i class='glyphicon glyphicon-trash'></i>
                                </a>
                            </td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr>
                        <td colspan='6' class='text-center text-muted'>
                            Belum ada data barang
                        </td>
                      </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
