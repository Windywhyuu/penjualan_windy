<?php
include 'header.php'; // pastikan session_start() ada di header
?>

<div style="min-height: 70vh; display:flex; justify-content:center; align-items:center; font-family:'Segoe UI', Tahoma, Verdana;">
    <div style="width: 400px;">

        <!-- Card Menu -->
        <div id="menuCard" style="background: linear-gradient(90deg,#2563eb,#1e40af); color:#fff; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.15); padding:30px; text-align:center; cursor:pointer; transition:0.3s;">
            <div style="font-size:3rem;">🔒</div>
            <h3 style="margin-top:10px; font-weight:700;">Ganti Password</h3>
            <p style="margin-top:5px;">Klik untuk mengubah password akun Anda</p>
        </div>

        <!-- Form Ganti Password -->
        <div id="formCard" style="display:none; background:#f3f4f6; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1); padding:30px; margin-top:20px;">
            
            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan']=="oke"){
                    echo "<div style='padding:12px 20px; margin-bottom:15px; border-radius:8px; background-color:#d1fae5; color:#065f46; font-weight:600; text-align:center;'>
                            ✅ Password berhasil diganti
                          </div>";
                } else if($_GET['pesan']=="error_lama"){
                    echo "<div style='padding:12px 20px; margin-bottom:15px; border-radius:8px; background-color:#fee2e2; color:#b91c1c; font-weight:600; text-align:center;'>
                            ❌ Password lama salah
                          </div>";
                } else if($_GET['pesan']=="error_ulang"){
                    echo "<div style='padding:12px 20px; margin-bottom:15px; border-radius:8px; background-color:#fef3c7; color:#b45309; font-weight:600; text-align:center;'>
                            ⚠ Password baru dan ulang password tidak sama
                          </div>";
                }
            }
            ?>

            <h3 style="text-align:center; font-weight:700; color:#1f2937; margin-bottom:25px;">Form Ganti Password</h3>
            
            <form method="post" action="ganti_password_aksi.php">
                <div style="margin-bottom:15px;">
                    <label style="font-weight:600; color:#374151;">Password Lama</label>
                    <input type="password" name="password_lama" placeholder="Masukkan Password Lama" 
                           required
                           style="width:100%; padding:12px; border-radius:8px; border:1px solid #cbd5e1;">
                </div>

                <div style="margin-bottom:15px;">
                    <label style="font-weight:600; color:#374151;">Password Baru</label>
                    <input type="password" name="password_baru" placeholder="Masukkan Password Baru" 
                           required
                           style="width:100%; padding:12px; border-radius:8px; border:1px solid #cbd5e1;">
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; color:#374151;">Ulangi Password</label>
                    <input type="password" name="ulang_password" placeholder="Ulangi Password Baru" 
                           required
                           style="width:100%; padding:12px; border-radius:8px; border:1px solid #cbd5e1;">
                </div>

                <button type="submit" 
                        style="width:100%; padding:12px; background: linear-gradient(90deg,#2563eb,#1e40af); color:#fff; font-weight:600; border:none; border-radius:8px; font-size:1rem;">
                    Ganti Password
                </button>
            </form>
        </div>

    </div>
</div>

<script>
    const menuCard = document.getElementById('menuCard');
    const formCard = document.getElementById('formCard');

    // Ambil parameter URL
    const urlParams = new URLSearchParams(window.location.search);
    const pesan = urlParams.get('pesan');

    // Jika ada pesan (sukses / error), langsung tampilkan form
    if(pesan){
        menuCard.style.display = 'none';
        formCard.style.display = 'block';
    }

    // Klik menu card
    menuCard.addEventListener('click', function(){
        this.style.display = 'none';
        formCard.style.display = 'block';
    });
</script>

<?php include '../footer.php'; ?>
