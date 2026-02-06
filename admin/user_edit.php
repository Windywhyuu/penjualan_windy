<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<?php
$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM user WHERE user_id='$id'"));
?>

<div class="container">
  <div class="user-card">

    <div class="user-card-header">
      <i class="glyphicon glyphicon-edit"></i> Edit User
    </div>

    <div class="user-card-body">

      <form action="user_aksi.php" method="post">
        <input type="hidden" name="aksi" value="update">
        <input type="hidden" name="id" value="<?= $d['user_id']; ?>">

        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" value="<?= $d['user_nama']; ?>" class="form-control" required>
        </div>

        <!-- INI YANG SEBELUMNYA HILANG -->
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" value="<?= $d['username']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Password Baru</label>
          <input type="password" name="password" class="form-control">
          <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="1" <?= ($d['user_status']==1)?'selected':'' ?>>Admin</option>
            <option value="2" <?= ($d['user_status']==2)?'selected':'' ?>>Kasir</option>
          </select>
        </div>

        <button class="btn btn-primary">
          <i class="glyphicon glyphicon-save"></i> Update
        </button>
        <a href="user.php" class="btn btn-default">Kembali</a>
      </form>

    </div>
  </div>
</div>
