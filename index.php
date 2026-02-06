<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Sistem Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #e5e7eb, #9ca3af);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family: 'Segoe UI', sans-serif;
}

.login-card{
    width:380px;
    background:#ffffff;
    border-radius:18px;
    box-shadow:0 18px 40px rgba(0,0,0,.15);
    padding:32px;
}

.login-card h3{
    font-weight:700;
    color:#1f2937;
}

.login-card p{
    color:#6b7280;
}

.form-label{
    color:#374151;
    font-weight:500;
}

.form-control{
    border-radius:10px;
    border:1px solid #d1d5db;
    padding:10px;
}

.form-control:focus{
    border-color:#6b7280;
    box-shadow:0 0 0 0.2rem rgba(107,114,128,.25);
}

.btn-primary{
    background:#374151;
    border:none;
    border-radius:12px;
    padding:10px;
    font-weight:600;
}

.btn-primary:hover{
    background:#1f2937;
}

.alert{
    border-radius:12px;
    font-size:14px;
}

</style>
</head>

<body>
 

<div class="login-card">
    <h3 class="text-center mb-3">Sistem Penjualan</h3>
    <p class="text-center text-muted">Silakan Login</p>

    <?php
    if(isset($_GET['pesan'])){
        if($_GET['pesan']=="gagal"){
            echo "<div class='alert alert-danger text-center'>Username atau Password salah</div>";
        } elseif($_GET['pesan']=="belum_login"){
            echo "<div class='alert alert-warning text-center'>Silakan login dulu</div>";
        } elseif($_GET['pesan']=="logout"){
            echo "<div class='alert alert-success text-center'>Berhasil logout</div>";
        }
    }
    if(isset($_GET['pesan']) && $_GET['pesan']=="logout"){
        echo "<div class='alert alert-success text-center'>Anda berhasil logout.</div>";
    }
    
    ?>

    <form method="post" action="login.php">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Login</button>
    </form>

    <hr>
    <small class="text-muted">
        Admin → user_status = 1<br>
        Kasir → user_status = 2
    </small>
</div>
 

</body>
</html>
