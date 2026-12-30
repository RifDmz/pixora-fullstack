<?php
session_start();
include '../koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.html"); exit; 
}

// Ambil ID pesanan dari URL
if (!isset($_GET['id'])) {
    header("Location: pesanan.php"); exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// LOGIKA UPDATE: Diproses saat tombol Simpan ditekan
if (isset($_POST['submit_update'])) {
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_final']);
    $link_hasil  = mysqli_real_escape_string($conn, $_POST['link_hasil']);
    $harga_input = mysqli_real_escape_string($conn, $_POST['harga_input']); 

    // Jika ada link hasil, otomatis status jadi Completed
    if (!empty($link_hasil)) {
        $status_baru = 'Completed';
    }

    $update_query = "UPDATE orders SET 
                     status_progres = '$status_baru', 
                     link_hasil = '$link_hasil',
                     harga = '$harga_input' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Pesanan berhasil diperbarui!'); window.location='update_status.php?id=$id';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}

// AMBIL DATA: Gabungkan tabel orders dan users
$query = mysqli_query($conn, "SELECT orders.*, users.fullname, users.email, users.phone 
                              FROM orders 
                              JOIN users ON orders.user_id = users.id 
                              WHERE orders.id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='pesanan.php';</script>"; exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan - Pixora Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <div class="sidebar-header"><h1 class="logo-text" style="color: #c62828; padding: 20px;">Pixora Admin</h1></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="pesanan.php" class="nav-link active"><i class="fa-solid fa-shopping-bag"></i> Pesanan</a>
            <a href="paket.php" class="nav-link"><i class="fa-solid fa-box-open"></i> Paket</a>
            <a href="setting.php" class="nav-link"><i class="fa-solid fa-gear"></i> Setting</a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="top-header" style="height: 60px; background: #fff; border-bottom: 1px solid #eee;"></header>
        
        <main class="content-body" style="padding: 40px;">
            <div class="header-action">
                <h2 class="section-title">Kelola Status & Harga</h2>
                <div class="action-buttons">
                    <a href="pesanan.php" class="btn-outline" style="text-decoration: none; color: #666; font-size: 14px;">← Kembali</a>
                </div>
            </div>

            <div class="detail-card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-top: 20px;">
                <form action="" method="POST"> 
                    <div class="info-section">
                        <h4 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">Informasi Customer</h4>
                        <div class="info-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 15px;">
                            <div class="info-group">
                                <label style="color: #888; font-size: 12px;">NAMA CUSTOMER</label>
                                <p><strong><?php echo htmlspecialchars($data['fullname']); ?></strong></p>
                            </div>
                            <div class="info-group">
                                <label style="color: #888; font-size: 12px;">LAYANAN</label>
                                <p><strong><?php echo htmlspecialchars($data['jenis_produk']); ?></strong></p>
                            </div>
                        </div>
                    </div>

                    <div class="manage-section" style="margin-top: 30px;">
                        <h4 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">Update Status & Keuangan</h4>
                        
                        <div class="manage-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 15px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px;">Status Pesanan</label>
                                <select name="status_final" class="form-control" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
                                    <option value="Pending" <?php if($data['status_progres'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Progres" <?php if($data['status_progres'] == 'Progres') echo 'selected'; ?>>Progres</option>
                                    <option value="Completed" <?php if($data['status_progres'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px;">Total Harga Paket (Rp)</label>
                                <input type="number" name="harga_input" class="form-control" 
                                       value="<?php echo $data['harga']; ?>" 
                                       readonly
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-weight: bold; color: #333; background-color: #f9f9f9;">
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 20px;">
                            <label style="display: block; margin-bottom: 8px;">Link Hasil Produk</label>
                            <input type="url" name="link_hasil" class="form-control" value="<?php echo htmlspecialchars($data['link_hasil'] ?? ''); ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
                        </div>

                        <div class="submit-actions" style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 10px; align-items: center;">
                            <?php 
                            // Gunakan kolom phone dari tabel users sebagai fallback
                            $nomor_wa = !empty($data['nomor_whatsapp']) ? $data['nomor_whatsapp'] : $data['phone'];
                            if (!empty($nomor_wa)) {
                                if (substr($nomor_wa, 0, 1) === '0') { $nomor_wa = '62' . substr($nomor_wa, 1); }
                                $pesan_wa = urlencode("Halo " . $data['fullname'] . ", pesanan " . $data['jenis_produk'] . " Anda telah selesai!\n\nLink Hasil: " . $data['link_hasil']);
                            ?>
                                <a href="https://api.whatsapp.com/send?phone=<?php echo $nomor_wa; ?>&text=<?php echo $pesan_wa; ?>" 
                                   target="_blank" 
                                   style="background: #25d366; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp
                                </a>
                            <?php } ?>

                            <button type="submit" name="submit_update" class="btn-save" style="background: #c62828; color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: bold;">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>