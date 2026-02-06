<?php include 'header.php'; ?>

<div class="container">

  <div class="user-card" style="max-width:800px;margin:30px auto;">
    
    <div class="user-card-header">
      <i class="glyphicon glyphicon-plus"></i> Tambah User
    </div>

    <div class="user-card-body">

      <form action="user_aksi.php" method="post">
        <input type="hidden" name="aksi" value="tambah">

        <div class="row">

          <div class="col-md-6">
            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
          </div>

        </div>

        <div class="row">

          <div class="col-md-6">
            <div class="form-group">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label>Status User</label>
              <select name="status" class="form-control" required>
                <option value="">-- Pilih Status --</option>
                <option value="1">Admin</option>
                <option value="2">Kasir</option>
              </select>
            </div>
          </div>

        </div>

        <hr>

        <div class="text-right">
          <a href="user.php" class="btn btn-default">
            <i class="glyphicon glyphicon-arrow-left"></i> Kembali
          </a>
          <button class="btn btn-success">
            <i class="glyphicon glyphicon-save"></i> Simpan User
          </button>
        </div>

      </form>

    </div>
  </div>

</div>
<?php include '../footer.php'; ?>