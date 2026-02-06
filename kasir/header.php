<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir | Sistem Penjualan</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/js/bootstrap.js"></script>
    <style>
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

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(90deg, #374151, #1f2937);
            border: none;
            border-radius: 0;
            margin-bottom: 0;
        }

        .navbar-custom .navbar-brand {
            color: #fff;
            font-weight: 700;
        }

        .navbar-custom .navbar-nav > li > a {
            color: #d1d5db;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar-custom .navbar-nav > li.active > a,
        .navbar-custom .navbar-nav > li > a:hover {
            color: #f9fafb;
            background-color: #4b5563;
            border-radius: 5px;
        }

        .navbar-custom .navbar-right p.navbar-text {
            color: #e5e7eb;
            margin: 0;
        }

        .navbar-custom .navbar-right a {
            color: #fca5a5;
            transition: 0.3s;
        }

        .navbar-custom .navbar-right a:hover {
            color: #f87171;
        }
    </style>
</head>

<body>

<?php
session_start();

// proteksi login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

// proteksi role kasir
if ($_SESSION['user_status'] != 2) {
    header("Location: ../index.php?pesan=akses_ditolak");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-custom">
  <div class="container-fluid">

    <div class="navbar-header">
      <a class="navbar-brand" href="index.php">
        SISTEM PENJUALAN | KASIR
      </a>
    </div>

    <ul class="nav navbar-nav">
      <li class="<?= ($current_page=='index.php')?'active':'' ?>">
        <a href="index.php">
          <i class="glyphicon glyphicon-home"></i> Dashboard
        </a>
      </li>

      <li class="<?= ($current_page=='penjualan.php')?'active':'' ?>">
        <a href="penjualan.php">
          <i class="glyphicon glyphicon-shopping-cart"></i> Penjualan
        </a>
      </li>

      <li class="<?= ($current_page=='laporan.php')?'active':'' ?>">
        <a href="laporan.php">
          <i class="glyphicon glyphicon-list-alt"></i> Laporan
        </a>
      </li>

      <!-- Dropdown Pengaturan -->
      <li class="dropdown <?= ($current_page=='ganti_password.php')?'active':'' ?>">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
          <i class="glyphicon glyphicon-cog"></i> Pengaturan <span class="caret"></span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="ganti_password.php">Ubah Password</a></li>
          <!-- Kalau mau bisa ditambah opsi lain di sini -->
        </ul>
      </li>
    </ul>

    <ul class="nav navbar-nav navbar-right">
      <li>
        <p class="navbar-text">
          Kasir: <b><?= $_SESSION['user_nama']; ?></b>
        </p>
      </li>
      <li>
        <a href="../logout.php">
          <i class="glyphicon glyphicon-log-out"></i> Logout
        </a>
      </li>
    </ul>

  </div>
</nav>


  </div>
</nav>
