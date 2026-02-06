<?php
session_start();
include '../koneksi.php';

// Pastikan user sedang login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['password_lama'], $_POST['password_baru'], $_POST['ulang_password'])){
    $user_id = $_SESSION['user_id'];
    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];
    $ulang = $_POST['ulang_password'];

    // Ambil password lama dari DB
    $cek = mysqli_query($koneksi, "SELECT password FROM user WHERE user_id='$user_id'");
    $data = mysqli_fetch_assoc($cek);

    if($data['password'] != $lama){
        header("Location: ganti_password.php?pesan=error_lama");
        exit;
    }

    if($baru != $ulang){
        header("Location: ganti_password.php?pesan=error_ulang");
        exit;
    }

    // Update password
    mysqli_query($koneksi, "UPDATE user SET password='$baru' WHERE user_id='$user_id'");
    header("Location: ganti_password.php?pesan=oke");
    exit;
}
?>
