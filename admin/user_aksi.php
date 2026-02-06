<?php
include '../koneksi.php';

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

/* ================= TAMBAH USER ================= */
if ($aksi == "tambah") {

    mysqli_query($koneksi, "
        INSERT INTO user 
        (user_nama, username, password, user_status)
        VALUES (
            '$_POST[nama]',
            '$_POST[username]',
            '".md5($_POST['password'])."',
            '$_POST[status]'
        )
    ");

    header("Location: user.php");
    exit;
}

/* ================= UPDATE USER ================= */
if ($aksi == "update") {

    if ($_POST['password'] == "") {
        mysqli_query($koneksi, "
            UPDATE user SET
                user_nama='$_POST[nama]',
                username='$_POST[username]',
                user_status='$_POST[status]'
            WHERE user_id='$_POST[id]'
        ");
    } else {
        mysqli_query($koneksi, "
            UPDATE user SET
                user_nama='$_POST[nama]',
                username='$_POST[username]',
                password='".md5($_POST['password'])."',
                user_status='$_POST[status]'
            WHERE user_id='$_POST[id]'
        ");
    }

    header("Location: user.php");
    exit;
}

/* ================= HAPUS USER ================= */
if ($aksi == "hapus") {

    mysqli_query($koneksi, "
        DELETE FROM user 
        WHERE user_id='$_GET[id]'
    ");

    header("Location: user.php");
    exit;
}
 