<footer class="footer-admin">

  <!-- FONT -->
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .footer-admin {
      max-width: 1200px;
      margin: 60px auto 30px;
      background: linear-gradient(135deg, #1f2937, #111827);
      color: #e5e7eb;
      padding: 30px 25px 15px;
      border-radius: 16px;
      box-shadow: 0 20px 45px rgba(0,0,0,0.35);
      font-family: 'Segoe UI', sans-serif;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      justify-content: space-between;
    }

    .footer-about,
    .footer-links,
    .footer-contact,
    .footer-social {
      flex: 1 1 220px;
    }

    .footer-admin h3 {
      font-family: 'Fredoka', sans-serif;
      font-size: 24px;
      margin-bottom: 10px;
      color: #ffffff;
    }

    .footer-admin h3 span { color: #60a5fa; }

    .footer-admin h4 {
      font-size: 15px;
      margin-bottom: 10px;
      color: #93c5fd;
      font-weight: 600;
    }

    .footer-admin p,
    .footer-admin li {
      font-size: 14px;
      color: #d1d5db;
      line-height: 1.6;
    }

    .footer-links ul { list-style: none; padding: 0; }

    .footer-links li {
      display: flex;
      align-items: center;
      margin-bottom: 8px;
    }

    .footer-links i,
    .footer-contact i {
      color: #60a5fa;
      margin-right: 8px;
      width: 18px;
      text-align: center;
    }

    .footer-social .social-icons {
      display: flex;
      gap: 14px;
      margin-top: 10px;
    }

    .footer-social a {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255,255,255,0.1);
      color: #93c5fd;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .footer-social a:hover {
      background: #60a5fa;
      color: #111827;
      transform: translateY(-4px);
    }

    .footer-bottom {
      margin-top: 20px;
      padding-top: 12px;
      border-top: 1px solid rgba(255,255,255,0.15);
      text-align: center;
      font-size: 13px;
      color: #9ca3af;
    }

    @media (max-width: 768px) {
      .footer-admin {
        margin: 40px 15px 25px;
      }
      .footer-container {
        flex-direction: column;
      }
    }
  </style>

  <div class="footer-container">

    <!-- ABOUT -->
    <div class="footer-about">
      <h3>ATK<span>Store</span></h3>
      <p>
        ATK Store adalah toko alat tulis kantor & sekolah yang menyediakan
        berbagai kebutuhan seperti buku, pulpen, spidol, kertas, map,
        dan perlengkapan administrasi lainnya.
      </p>
    </div>

    <!-- PRODUK -->
    <div class="footer-links">
      <h4>Produk ATK</h4>
      <ul>
        <li><i class="fas fa-pen"></i> Pulpen & Pensil</li>
        <li><i class="fas fa-book"></i> Buku & Notes</li>
        <li><i class="fas fa-highlighter"></i> Spidol & Stabilo</li>
        <li><i class="fas fa-folder-open"></i> Map & Arsip</li>
      </ul>
    </div>

    <!-- INFO TOKO -->
    <div class="footer-contact">
      <h4>Informasi Toko</h4>
      <p><i class="fas fa-store"></i> ATK Store</p>
      <p><i class="fas fa-map-marker-alt"></i> Jl. Raya Sekolah No. 12</p>
      <p><i class="fas fa-phone"></i> 0812-3456-7890</p>
      <p><i class="fas fa-clock"></i> Senin – Sabtu (08.00 – 21.00)</p>
    </div>

    <!-- SOSIAL -->
    <div class="footer-social">
      <h4>Sosial Media</h4>
      <div class="social-icons">
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    &copy; <?php echo date("Y"); ?> ATK Store | All Rights Reserved
  </div>

</footer>
