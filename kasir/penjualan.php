<?php
include 'header.php';
include '../koneksi.php';
 ?>

<div class="container mt-4">

<h3 class="text-center mb-4">
    <i class="glyphicon glyphicon-shopping-cart"></i>
    Penjualan Kasir
</h3>

<div class="row">

<!-- ===== PILIH BARANG ===== -->
<div class="col-md-4">
<div class="panel panel-default">
<div class="panel-heading"><b>Tambah Barang</b></div>
<div class="panel-body">

<form method="post" action="penjualan_tambah.php">
    <label>Barang</label>
    <select name="id_barang" class="form-control" required>
        <option value="">-- Pilih Barang --</option>
        <?php
        $brg = mysqli_query($koneksi,"SELECT * FROM barang");
        while($b = mysqli_fetch_assoc($brg)){
            echo "<option value='$b[id_barang]'>
                $b[nama_barang] - Rp ".number_format($b['harga_jual'])."
            </option>";
        }
        ?>
    </select>

    <label class="mt-2">Jumlah</label>
    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>

    <button class="btn btn-success btn-block mt-3">
        <i class="glyphicon glyphicon-plus"></i> Tambah
    </button>
</form>

</div>
</div>
</div>

<!-- ===== KERANJANG ===== -->
<div class="col-md-8">
<div class="panel panel-default">
<div class="panel-heading"><b>Keranjang Belanja</b></div>

<table class="table table-bordered">
<thead>
<tr>
<th>No</th>
<th>Barang</th>
<th>Qty</th>
<th>Harga</th>
<th>Subtotal</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
$no=1; $total=0;
foreach($_SESSION['cart'] as $key=>$v){
$sub=$v['harga']*$v['jumlah'];
$total+=$sub;
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $v['nama_barang'] ?></td>
<td>
<form method="post" action="penjualan_edit.php" class="form-inline">
<input type="hidden" name="key" value="<?= $key ?>">
<input type="number" name="jumlah" value="<?= $v['jumlah'] ?>" class="form-control input-sm" style="width:70px">
<button class="btn btn-warning btn-sm">
<i class="glyphicon glyphicon-refresh"></i>
</button>
</form>
</td>
<td>Rp <?= number_format($v['harga']) ?></td>
<td><b>Rp <?= number_format($sub) ?></b></td>
<td>
<a href="penjualan_hapus.php?key=<?= $key ?>" class="btn btn-danger btn-sm">
<i class="glyphicon glyphicon-trash"></i>
</a>
</td>
</tr>
<?php } ?>
<tr>
<td colspan="4" align="right"><b>Total</b></td>
<td colspan="2"><h4 class="text-success">Rp <?= number_format($total) ?></h4></td>
</tr>
<?php } else { ?>
<tr><td colspan="6" align="center">Keranjang kosong</td></tr>
<?php } ?>

</tbody>
</table>

<?php if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){ ?>
<div class="panel-footer text-right">
<a href="penjualan_invoice.php" class="btn btn-info btn-lg">
<i class="glyphicon glyphicon-file"></i> Invoice
</a>
<form method="post" action="penjualan_simpan.php" style="display:inline">
<button class="btn btn-primary btn-lg">
<i class="glyphicon glyphicon-ok-circle"></i> Simpan
</button>
</form>
</div>
<?php } ?>

</div>
</div>

</div>
</div>

<?php include '../footer.php'; ?>
