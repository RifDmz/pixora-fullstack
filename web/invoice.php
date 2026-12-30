<?php
include 'koneksi.php';

// Ambil ID pesanan dari URL
$id_pesanan = $_GET['id'];

// Query untuk mengambil detail pesanan dan harga paket sekaligus
$query = mysqli_query($conn, "SELECT orders.*, paket.harga 
                              FROM orders 
                              JOIN paket ON orders.jenis_produk = paket.nama_paket 
                              WHERE orders.id = '$id_pesanan'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan, arahkan kembali
if (!$data) { echo "Pesanan tidak ditemukan"; exit; }

$total_tagihan = number_format($data['harga'], 0, ',', '.');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Pembayaran - Pixora Studio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; padding: 50px 20px; }
        .invoice-card { background: #fff; width: 100%; max-width: 450px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden; }
        .invoice-header { background: #c62828; color: #fff; padding: 30px; text-align: center; }
        .invoice-header h2 { margin: 0; font-size: 24px; letter-spacing: 1px; }
        .invoice-body { padding: 30px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; color: #555; }
        .info-row span:last-child { font-weight: 600; color: #000; }
        .total-section { background: #fff8f8; border-top: 2px dashed #eee; border-bottom: 2px dashed #eee; padding: 20px 0; margin: 20px 0; text-align: center; }
        .total-label { font-size: 14px; color: #666; text-transform: uppercase; }
        .total-amount { font-size: 28px; font-weight: 800; color: #c62828; }
        .payment-method { background: #f9f9f9; padding: 20px; border-radius: 10px; text-align: center; }
        .qr-image { width: 200px; height: 200px; margin-top: 15px; border: 1px solid #ddd; padding: 5px; border-radius: 5px; }
        .btn-wa { display: block; background: #25d366; color: white; text-align: center; padding: 15px; margin-top: 25px; border-radius: 10px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-wa:hover { background: #1ebe57; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="invoice-card">
    <div class="invoice-header">
        <i class="fa-solid fa-file-invoice-dollar" style="font-size: 40px; margin-bottom: 10px;"></i>
        <h2>INVOICE PIXORA</h2>
        <p style="font-size: 12px; opacity: 0.8;">ID Pesanan: #<?php echo $id_pesanan; ?></p>
    </div>

    <div class="invoice-body">
        <div class="info-row">
            <span>Paket Terpilih</span>
            <span><?php echo htmlspecialchars($data['jenis_produk']); ?></span>
        </div>
        <div class="info-row">
            <span>Metode Bayar</span>
            <span><?php echo htmlspecialchars($data['metode_pembayaran']); ?></span>
        </div>

        <div class="total-section">
            <div class="total-label">Total yang harus dibayar</div>
            <div class="total-amount">Rp <?php echo $total_tagihan; ?></div>
        </div>

        <div class="payment-method">
            <?php if($data['metode_pembayaran'] == 'QRIS'): ?>
                <p style="font-size: 13px; margin: 0;">Scan Kode QRIS di bawah ini:</p>
                <img src="image/qris-pixora.png" alt="QRIS" class="qr-image">
            <?php else: ?>
                <p style="font-size: 13px;">Silakan Transfer ke:</p>
                <strong style="font-size: 18px; color: #c62828;">Bank BCA 123456789</strong><br>
                <span style="font-size: 12px;">a/n Pixora Studio</span>
            <?php endif; ?>
        </div>

        <a href="https://wa.me/6285225338908?text=Halo%20Pixora,%20saya%20sudah%20bayar%20ID:%20<?php echo $id_pesanan; ?>" class="btn-wa">
            <i class="fa-brands fa-whatsapp"></i> Konfirmasi Pembayaran
        </a>
    </div>
</div>

</body>
</html>