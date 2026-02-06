<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<style>
.user-card {
  background: #ffffff;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  overflow: hidden;
  margin-top: 25px;
}

.user-card-header {
  background: linear-gradient(135deg, #020617, #1f2937);
  color: #fff;
  padding: 15px 20px;
  font-size: 16px;
  font-weight: 600;
}

.user-card-body {
  padding: 20px;
}

.user-info {
  background: #f1f5f9;
  padding: 12px 15px;
  border-radius: 8px;
  margin-bottom: 15px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.table-user th {
  background: #0f172a;
  color: #fff;
}

.table-user td {
  vertical-align: middle !important;
}

.badge-admin {
  background: #2563eb;
}
.badge-user {
  background: #64748b;
}
</style>

<div class="container">

  <div class="user-card">

    <div class="user-card-header">
      <i class="glyphicon glyphicon-user"></i> Manajemen User
    </div>

    <div class="user-card-body">

      <?php
      $data = mysqli_query($koneksi,"SELECT * FROM user");
      $jumlah = mysqli_num_rows($data);
      ?>

      <div class="user-info">
        <div>
          Total User: <b><?= $jumlah; ?></b>
        </div>
        <a href="user_tambah.php" class="btn btn-primary btn-sm">
          <i class="glyphicon glyphicon-plus"></i> Tambah User
        </a>
      </div>

      <!-- TABEL -->
      <table class="table table-bordered table-user">
        <tr>
          <th width="40">No</th>
          <th>Nama</th>
          <th>Username</th>
          <th>Password</th>
          <th width="90">Status</th>
          <th width="140">Aksi</th>
        </tr>

        <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $d['user_nama']; ?></td>
          <td><?= $d['username']; ?></td>

          <td style="font-size:11px; color:#64748b;">
            <?= $d['password']; ?>
          </td>

          <td>
            <?php if($d['user_status']==1){ ?>
              <span class="badge badge-admin">Admin</span>
            <?php }else{ ?>
              <span class="badge badge-user">Kasir</span>
            <?php } ?>
          </td>

          <td>
            <a href="user_edit.php?id=<?= $d['user_id']; ?>" class="btn btn-warning btn-xs">
              Edit
            </a>
            <a href="user_aksi.php?aksi=hapus&id=<?= $d['user_id']; ?>" 
               class="btn btn-danger btn-xs"
               onclick="return confirm('Yakin hapus user ini?')">
              Hapus
            </a>
          </td>
        </tr>
        <?php } ?>

      </table>

    </div>
  </div>

</div>
<?php include '../footer.php'; ?>