<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
body{
    background:#eef2f7;
}

/* PANEL */
.panel{
    border-radius:10px;
    border:1px solid #dbe1ea;
    box-shadow:0 6px 16px rgba(30,64,175,0.18);
}

.panel-heading{
    background:linear-gradient(90deg,#e8eefc,#dbeafe) !important;
    color:#1e3a8a !important;
    font-weight:600;
    border-bottom:1px solid #c7d2fe;
    border-radius:10px 10px 0 0;
}

.panel-body{
    background:#ffffff;
}

/* TABLE */
.table thead{
    background:#e8eefc;
}
.table thead th{
    color:#1e3a8a;
    font-weight:600;
    border-bottom:1px solid #c7d2fe;
}
.table tbody tr{
    background:#ffffff;
}
.table tbody tr:hover{
    background:#f1f5ff;
}

/* TOTAL */
.total-box{
    background:#eef2ff;
    border-left:5px solid #6366f1;
    padding:15px;
    border-radius:8px;
}

/* FOOTER */
.panel-footer{
    background:#f1f5f9;
    border-top:1px solid #c7d2fe;
}
</style>

<div class="container mt-4">
    <h3 class="mb-4" style="color:#1e3a8a;font-weight:600">
        <i class="glyphicon glyphicon-shopping-cart"></i>
        Transaksi Penjualan
    </h3>

    <!-- FORM TAMBAH BARANG -->
    <div class="panel">
        <div class="panel-heading">Tambah Barang</div>
        <div class="panel-body">
            <form method="post" action="penjualan_tambah.php">
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Barang</label>
                        <select name="id_barang" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $brg = mysqli_query($koneksi, "SELECT * FROM barang");
                            while($b = mysqli_fetch_assoc($brg)){
                                echo "<option value='{$b['id_barang']}'>
                                        {$b['nama_barang']} 
                                        (Rp ".number_format($b['harga_jual']).") 
                                        | Stok: {$b['stok']}
                                      </option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="glyphicon glyphicon-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- KERANJANG -->
    <div class="panel mt-4">
        <div class="panel-heading">Keranjang Belanja</div>
        <div class="panel-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

<?php
if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){
    $no = 1;
    $total = 0;
    foreach($_SESSION['cart'] as $key => $value){
        $subtotal = $value['harga'] * $value['jumlah'];
        $total += $subtotal;
?>
                <tr>
                    <td><?= $no ?></td>
                    <td><?= $value['nama_barang'] ?></td>
                    <td><?= $value['jumlah'] ?></td>
                    <td>Rp <?= number_format($value['harga']) ?></td>
                    <td><b>Rp <?= number_format($subtotal) ?></b></td>
                    <td class="text-center">
                        <a href="penjualan_hapus.php?key=<?= $key ?>"
                           class="btn btn-danger btn-sm">
                           <i class="glyphicon glyphicon-trash"></i>
                        </a>
                        
                    </td>
                </tr>
<?php
        $no++;
    }
?>
                <tr>
                    <td colspan="6">
                        <div class="total-box text-right">
                            <small>Total Bayar</small>
                            <h4 style="margin:0;color:#1e3a8a">
                                Rp <?= number_format($total) ?>
                            </h4>
                        </div>
                    </td>
                </tr>
<?php
}else{
    echo "<tr>
            <td colspan='6' class='text-center text-muted'>
                Keranjang masih kosong
            </td>
          </tr>";
}
?>

                </tbody>
            </table>
        </div>

        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){ ?>
      <div class="panel-footer text-right">
    <a href="penjualan_invoice.php" class="btn btn-info btn-lg">
        <i class="glyphicon glyphicon-file"></i>
        Invoice
    </a>

    <form method="post" action="penjualan_simpan.php" style="display:inline-block">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="glyphicon glyphicon-ok-circle"></i>
            Simpan Transaksi
        </button>
    </form>
</div>

        <?php } ?>
    </div>
</div>

<?php include '../footer.php'; ?>
