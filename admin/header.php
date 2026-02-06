<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Penjualan</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/js/bootstrap.js"></script>

    <style>
    /* ===== BACKGROUND HALAMAN CERAH ===== */
    body {
        background: #f8fafc;
        min-height: 100vh;
        position: relative;
    }

    /* ikon jualan samar */
    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background-image:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='1'%3E%3Cpath d='M3 3h18v4H3z'/%3E%3Cpath d='M3 7h18v13H3z'/%3E%3Cpath d='M8 11h8'/%3E%3C/svg%3E");
        background-size: 120px;
        opacity: 0.03;
        pointer-events: none;
    }

    /* ===== NAVBAR ===== */
    .navbar-custom {
        background: linear-gradient(135deg, #020617, #1f2937);
        border: none;
        border-radius: 0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.35);
    }

    .navbar-custom::after {
        content: "";
        display: block;
        height: 3px;
        background: linear-gradient(to right, #2563eb, #38bdf8);
    }

    .navbar-custom .navbar-brand {
        color: #fff !important;
        font-weight: 700;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .navbar-custom .nav > li > a {
        color: #e5e7eb !important;
        transition: 0.3s;
    }

    .navbar-custom .nav > li > a:hover {
        background: rgba(255,255,255,0.08);
    }

    .navbar-custom .nav > li.active > a {
        background: rgba(37,99,235,0.25) !important;
        border-radius: 6px;
    }

    .navbar-custom .navbar-text {
        color: #c7d2fe !important;
    }
    .logout-link {
    color: #fecaca !important;
    font-weight: 600;
}

.logout-link:hover {
    background: rgba(239,68,68,0.15) !important;
}

    </style>
</head>

<body>

<?php
session_start();

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

if ($_SESSION['user_status'] != 1) {
    header("Location: ../index.php?pesan=akses_ditolak");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

$user_pages = [
    'user.php',
    'user_tambah.php',
    'user_edit.php',
    'user_aksi.php'
];
?>

 

<nav class="navbar navbar-custom">
  <div class="container-fluid">

    <!-- BRAND -->
    <div class="navbar-header">
      <a class="navbar-brand" href="index.php">
        <i class="glyphicon glyphicon-shopping-cart"></i>
        SISTEM PENJUALAN
      </a>
    </div>

    <!-- MENU KIRI -->
    <ul class="nav navbar-nav">

      <li class="<?= ($current_page=='index.php')?'active':'' ?>">
        <a href="index.php">
          <i class="glyphicon glyphicon-home"></i> Dashboard
        </a>
      </li>

      <li class="<?= ($current_page=='barang.php')?'active':'' ?>">
        <a href="barang.php">
          <i class="glyphicon glyphicon-folder-open"></i> Barang
        </a>
      </li>

      <li class="<?= ($current_page=='penjualan.php')?'active':'' ?>">
        <a href="penjualan.php">
          <i class="glyphicon glyphicon-credit-card"></i> Penjualan
        </a>
      </li>
      <li class="<?= in_array($current_page, $user_pages) ? 'active' : '' ?>">
  <a href="user.php">
    <i class="glyphicon glyphicon-user"></i> User
  </a>
</li>


      <li class="<?= ($current_page=='laporan.php')?'active':'' ?>">
        <a href="laporan.php">
          <i class="glyphicon glyphicon-list-alt"></i> Laporan
        </a>
      </li>

      <!-- DROPDOWN -->
     <li class="dropdown <?= in_array($current_page, $user_pages) ? 'active' : '' ?>">
  <a href="#" class="dropdown-toggle" data-toggle="dropdown">
    <i class="glyphicon glyphicon-cog"></i> Pengaturan <span class="caret"></span>
  </a>
  <ul class="dropdown-menu">

    <li class="<?= in_array($current_page, $user_pages) ? 'active' : '' ?>">
      <a href="user.php">
        <i class="glyphicon glyphicon-user"></i> Manajemen User
      </a>
    </li>

    <li class="<?= ($current_page=='ganti_password.php') ? 'active' : '' ?>">
      <a href="ganti_password.php">
        <i class="glyphicon glyphicon-lock"></i> Ganti Password
      </a>
    </li>

  </ul>
</li>


    </ul>

    <!-- MENU KANAN -->
    <ul class="nav navbar-nav navbar-right">
      <li class="navbar-text">
        <i class="glyphicon glyphicon-user"></i>
        <?= $_SESSION['user_nama']; ?>
      </li>
      <li>
        <a href="../logout.php" class="logout-link">
          <i class="glyphicon glyphicon-log-out"></i> Logout
        </a>
      </li>
    </ul>

  </div>
</nav>
