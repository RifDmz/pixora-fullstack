<?php 
include 'navbar.php'; 
include 'koneksi.php'; // Pindahkan ke atas agar lebih rapi
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixora Studio - Jasa Foto Produk Purwokerto</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <section class="contact-hero container">
    <h1>Hubungi Pixora Studio</h1>
    <p>Kami siap bantu produkmu tampil profesional. Isi form di bawah untuk mulai kerja sama 📸</p>
  </section>

  <section class="contact-form-section container">
    <form class="contact-form" id="orderForm" method="POST" action="proses_pesan.php">

      <div class="form-group">
  <label for="jenis_produk">Jenis Paket</label>
  <select id="jenis_produk" name="jenis_produk" required>
    <option value="" disabled selected>Pilih jenis paket</option>
    <?php
    include 'koneksi.php'; 

    if (!$conn) {
        echo '<option value="">Error: Database tidak terhubung</option>';
    } else {
        // PERBAIKAN: Menggunakan nama kolom 'nama_paket' sesuai database
        $query_paket = mysqli_query($conn, "SELECT nama_paket, harga FROM paket ORDER BY id DESC");
        
        if ($query_paket && mysqli_num_rows($query_paket) > 0) {
            while($data = mysqli_fetch_assoc($query_paket)) {
                // Mengambil data 'nama_paket'
                $nama = htmlspecialchars($data['nama_paket']); 
                $harga = number_format($data['harga'], 0, ',', '.');
                echo '<option value="'.$nama.'">'.$nama.' - Rp '.$harga.'</option>';
            }
        } else {
            echo '<option value="">Belum ada paket tersedia</option>';
        }
    }
    ?>
  </select>
</div>

      <div class="form-group">
        <label for="deskripsi">Deskripsi Produk</label>
        <textarea id="deskripsi" name="deskripsi" placeholder="Ceritakan sedikit tentang produkmu..." required></textarea>
      </div>

      <div class="form-group">
        <label for="pembayaran">Metode Pembayaran</label>
        <select id="pembayaran" name="metode_pembayaran" required>
          <option value="" disabled selected>Pilih metode pembayaran</option>
          <option value="Transfer Bank">Transfer Bank</option>
          <option value="E-Wallet">E-Wallet (Dana, OVO, Gopay)</option>
        </select>
      </div>

      <button type="submit" name="submit_order" class="cta-btn contact-btn">📩 Kirim Pesanan</button>
    </form>
  </section>

  <footer>
    <div class="footer-container container">
        <div class="footer-about">
            <img src="image/Container (4).png" alt="Pixora Studio Logo" class="logo1-img" />
            <p>Platform UMKM terdepan untuk foto produk. Produk kamu lebih keren hanya dengan sekali kirim: mudah dan terarah.</p>

            <div class="social-links">
                <a href="https://www.instagram.com/alltftegyars" target="_blank" rel="noopener noreferrer">
                    <img src="https://freelogopng.com/images/all_img/1658588720instagram-logo-black-and-white.png" alt="Instagram" class="ig-icon" style="width: 24px;"/>
                </a>
                <a href="https://www.tiktok.com/@alltf23" target="_blank" rel="noopener noreferrer">
                    <img src="https://res.cloudinary.com/freedomoses/image/upload/f_auto,q_auto/icons/tiktok_icon_blk_bnhapk.png" alt="TikTok" class="tiktok-icon" style="width: 24px;"/>
                </a>
            </div>
        </div>
        
        <div class="footer-links">
            <h4>QUICK LINKS</h4>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="about.php">Tentang Kami</a></li>
                <li><a href="project.php">Portofolio</a></li>
                <li><a href="hubungi.php">Hubungi Kami</a></li>
            </ul>
        </div>
        
        <div class="footer-support">
            <h4>SUPPORT</h4>
            <ul>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </div>
    <div class="copyright">
        <p>&copy; 2026 Pixora Studio. Oleh Telyuzen untuk UMKM Purwokerto.</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>