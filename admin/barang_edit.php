<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga_beli  = (int) $_POST['harga_beli'];
    $harga_jual  = (int) $_POST['harga_jual'];
    $stok        = (int) $_POST['stok'];

    mysqli_query($koneksi, "UPDATE barang SET
        nama_barang='$nama_barang',
        harga_beli=$harga_beli,
        harga_jual=$harga_jual,
        stok=$stok
        WHERE id_barang='$id'");

    header("Location: barang.php");
    exit;
}
?>

<div class="container" style="margin-top:50px; margin-bottom:50px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width:500px; margin:auto; background:#f3f4f6; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1); padding:30px;">

        <!-- Header Form dengan Ikon -->
        <div style="display:flex; align-items:center; margin-bottom:25px;">
            <div style="background:#2563eb; color:#fff; border-radius:50%; width:50px; height:50px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-right:15px;">
                <i class="glyphicon glyphicon-shopping-cart"></i>
            </div>
            <h3 style="margin:0; color:#1f2937; font-weight:700;">Edit Barang</h3>
        </div>

        <form method="POST">

            <div style="margin-bottom:15px;">
                <label style="font-weight:600; color:#374151;">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" 
                       value="<?= $row['nama_barang']; ?>"
                       style="width:100%; padding:12px 15px; border-radius:8px; border:1px solid #cbd5e1; font-size:1rem;">
            </div>

            <div style="margin-bottom:15px;">
                <label style="font-weight:600; color:#374151;">Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control" 
                       value="<?= $row['harga_beli']; ?>"
                       style="width:100%; padding:12px 15px; border-radius:8px; border:1px solid #cbd5e1; font-size:1rem;">
            </div>

            <div style="margin-bottom:15px;">
                <label style="font-weight:600; color:#374151;">Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control" 
                       value="<?= $row['harga_jual']; ?>"
                       style="width:100%; padding:12px 15px; border-radius:8px; border:1px solid #cbd5e1; font-size:1rem;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-weight:600; color:#374151;">Stok</label>
                <input type="number" name="stok" class="form-control" 
                       value="<?= $row['stok']; ?>"
                       style="width:100%; padding:12px 15px; border-radius:8px; border:1px solid #cbd5e1; font-size:1rem;">
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" name="submit" 
                        style="flex:1; padding:12px; background:linear-gradient(90deg,#3b82f6,#1e40af); color:#fff; font-weight:600; border:none; border-radius:8px; font-size:1rem; cursor:pointer; transition:0.3s;">
                    <i class="glyphicon glyphicon-save"></i> Simpan
                </button>
                <a href="barang.php" 
                   style="flex:1; padding:12px; text-align:center; background:#9ca3af; color:#fff; font-weight:600; border-radius:8px; text-decoration:none; font-size:1rem; transition:0.3s;">
                   Kembali
                </a>
            </div>

        </form>
    </div>
</div>

<?php include '../footer.php'; ?>
