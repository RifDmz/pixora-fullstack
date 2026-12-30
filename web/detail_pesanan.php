<?php
include 'koneksi.php';
include 'navbar.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$order = mysqli_fetch_assoc($query);

// Pastikan hanya pemilik pesanan yang bisa melihat (atau admin)
if ($order['user_id'] != $_SESSION['id']) {
    echo "Akses dilarang!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #<?php echo $id; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 800px; margin: 100px auto; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 5px 30px rgba(0,0,0,0.05); }
        .status-banner { background: #fef9c3; padding: 15px; border-radius: 10px; margin-bottom: 30px; border-left: 5px solid #facc15; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        h3 { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 15px; font-size: 18px; }
        .info-item { margin-bottom: 10px; font-size: 15px; }
        .label { color: #888; display: block; font-size: 12px; }
    </style>
</head>
<body>

<div class="detail-container">
    <a href="my_orders.php" style="text-decoration: none; color: #888;">← Back to Orders</a>
    <h2 style="margin: 20px 0;">Order Details #<?php echo $id; ?></h2>
    
    <div class="status-banner">
        <strong>Status: <?php echo $order['status_progres']; ?></strong><br>
        <small>Pesanan Anda sedang dalam peninjauan oleh tim kami.</small>
    </div>

    <div class="detail-grid">
        <div class="section">
            <h3>Service Details</h3>
            <div class="info-item">
                <span class="label">Jenis Produk</span>
                <strong><?php echo $order['jenis_produk']; ?></strong>
            </div>
            <div class="info-item">
                <span class="label">Deskripsi</span>
                <p><?php echo $order['deskripsi_produk']; ?></p>
            </div>
        </div>

        <div class="section">
            <h3>Contact Information</h3>
            <div class="info-item">
                <span class="label">Email</span>
                <?php echo $order['alamat_email']; ?>
            </div>
            <div class="info-item">
                <span class="label">WhatsApp</span>
                <?php echo $order['nomor_whatsapp']; ?>
            </div>
            <div class="info-item">
                <span class="label">Metode Pembayaran</span>
                <?php echo $order['metode_pembayaran']; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>