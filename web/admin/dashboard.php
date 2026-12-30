<?php
session_start();
include '../koneksi.php';

// Hilangkan laporan error agar UI bersih
error_reporting(0);
$current_page = 'dashboard';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.html"); exit; 
}

/** * LOGIKA STATISTIK BERDASARKAN DATABASE BARU
 */

// 1. Menghitung Total Revenue
// Hanya menjumlahkan kolom 'harga' jika 'status_pembayaran' sudah 'Success'
$res_rev = mysqli_query($conn, "SELECT SUM(harga) as total FROM orders WHERE status_pembayaran='Success'");
$rev_data = mysqli_fetch_assoc($res_rev);
$total_revenue = $rev_data['total'] ?? 0;

// 2. Menghitung Total Semua Pesanan yang Masuk
$res_order = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$order_data = mysqli_fetch_assoc($res_order);
$total_orders = $order_data['total'] ?? 0;

// 3. Menghitung Pesanan yang Menunggu Pembayaran (Unpaid)
// Mengambil data di mana 'status_pembayaran' masih 'Pending'
$res_pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status_pembayaran='Pending'");
$pending_data = mysqli_fetch_assoc($res_pending);
$total_pending = $pending_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Pixora Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style_admin.css">
    <style>
        .content-body { padding: 40px; }
        .section-title { font-size: 22px; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .stat-card {
            background: white; padding: 25px; border-radius: 12px;
            border: 1px solid #f0f0f0; box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .stat-label { color: #888; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .stat-value { font-size: 28px; font-weight: 700; margin: 10px 0; color: #222; }
        .stat-sub { font-size: 12px; }
        .text-up { color: #2e7d32; font-weight: 600; }
        .nav-link.active { background-color: #fff5f5 !important; color: #c62828 !important; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h1 class="logo-text" style="color: #c62828; font-size: 24px; padding: 20px; font-weight: bold;">Pixora Admin</h1>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="pesanan.php" class="nav-link"><i class="fa-solid fa-shopping-bag"></i> Pesanan</a>
            <a href="paket.php" class="nav-link"><i class="fa-solid fa-box-open"></i> Paket</a>
            <a href="setting.php" class="nav-link"><i class="fa-solid fa-gear"></i> Setting</a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="top-header" style="display: flex; justify-content: flex-end; padding: 20px; align-items: center; background: white; border-bottom: 1px solid #eee;">
            <div class="user-profile" style="display: flex; align-items: center; gap: 10px;">
                <span class="user-name" style="font-weight: 600;"><?php echo htmlspecialchars($_SESSION['fullname'] ?? 'Admin Pixora'); ?></span>
                <div class="avatar-circle" style="background: #c62828; color: white; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold;">A</div>
                <a href="../logout.php" style="color: #888; margin-left: 10px;"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </header>

        <main class="content-body">
            <h2 class="section-title">Dashboard Overview</h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Total Revenue</span>
                    <div class="stat-value">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
                    <div class="stat-sub"><span class="text-up">+ Terverifikasi</span></div>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Total Orders</span>
                    <div class="stat-value"><?php echo $total_orders; ?></div>
                    <div class="stat-sub">Semua Riwayat Pesanan</div>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Pending Orders</span>
                    <div class="stat-value"><?php echo $total_pending; ?></div>
                    <div class="stat-sub" style="color: #c62828;">Menunggu Konfirmasi</div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>