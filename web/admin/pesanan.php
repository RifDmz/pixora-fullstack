<?php
session_start();
include '../koneksi.php';

$current_page = 'pesanan';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.html"); exit; 
}

// Logika Konfirmasi Pembayaran
if (isset($_GET['action']) && $_GET['action'] == 'confirm_pay') {
    $order_id = $_GET['id'];
    mysqli_query($conn, "UPDATE orders SET status_pembayaran = 'Success' WHERE id = '$order_id'");
    header("Location: pesanan.php"); exit;
}

$query = mysqli_query($conn, "SELECT orders.*, users.fullname, users.email 
                              FROM orders 
                              JOIN users ON orders.user_id = users.id 
                              ORDER BY orders.id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - Pixora Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style_admin.css">
    <style>
        .nav-link.active { background-color: #fff5f5 !important; color: #c62828 !important; font-weight: bold; border-radius: 8px; }
        .nav-link.active i { color: #c62828 !important; }
        
        /* Badge styling sesuai permintaan agar tetap sama dengan screenshot */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .badge.pending { background: #fff3e0; color: #ef6c00; } /* Orange */
        .badge.progres { background: #e3f2fd; color: #1565c0; } /* Blue */
        .badge.success { background: #e8f5e9; color: #2e7d32; } /* Green */
        
        .btn-pay { background: #c62828; color: white; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 700; }
        .order-table th { text-transform: uppercase; letter-spacing: 0.5px; padding: 15px; border-bottom: 2px solid #f5f5f5; }
    </style>
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h1 class="logo-text" style="color: #c62828; font-size: 24px; padding: 20px;">Pixora Admin</h1>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="pesanan.php" class="nav-link active"><i class="fa-solid fa-shopping-bag"></i> Pesanan</a>
            <a href="paket.php" class="nav-link"><i class="fa-solid fa-box-open"></i> Paket</a>
            <a href="setting.php" class="nav-link"><i class="fa-solid fa-gear"></i> Setting</a>
        </nav>
    </aside>
    
    <div class="main-wrapper">
        <header class="top-header" style="display: flex; justify-content: flex-end; padding: 20px; align-items: center; background: #fff; border-bottom: 1px solid #eee;">
            <div class="user-profile" style="display: flex; align-items: center; gap: 12px;">
                <span class="user-name" style="font-weight: 600;"><?php echo htmlspecialchars($_SESSION['fullname'] ?? 'Admin Pixora'); ?></span>
                <div class="avatar-circle" style="background: #c62828; color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">A</div>
                <a href="../logout.php" style="color: #888; margin-left: 15px;"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </header>

        <main class="content-body" style="padding:40px;">
            <div class="header-action">
                <h2 class="section-title">Manage Orders</h2>
                <p style="color: #888; font-size: 14px;">Monitor payments and user order status.</p>
            </div>

            <div class="detail-card" style="background: white; border-radius: 12px; padding: 20px; margin-top: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <table class="order-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; color: #888; font-size: 0.75rem;">
                            <th>DATE</th>
                            <th>CUSTOMER</th>
                            <th>PAYMENT STATUS</th>
                            <th>STATUS PESANAN</th> <th>TOTAL</th>
                            <th style="text-align: center;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr style="border-bottom: 1px solid #f9f9f9; font-size: 0.85rem;">
                            <td style="padding: 15px;"><?php echo date('d M Y', strtotime($row['tanggal_pesan'])); ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['fullname']); ?></strong><br>
                                <small style="color: #999;"><?php echo htmlspecialchars($row['email']); ?></small>
                            </td>
                            
                            <td>
                                <?php if(strtolower($row['status_pembayaran']) == 'success'): ?>
                                    <span class="badge success">Paid</span>
                                <?php else: ?>
                                    <span class="badge pending">Unpaid</span>
                                <?php endif; ?>
                            </td>

                            <td>
    <?php 
        // Mengambil status dari database, jika kosong set ke Pending
        $status_label = $row['status_progres'] ?? 'Pending';
        
        // Menentukan warna badge
        $badge_color = 'pending'; // Default: Orange
        if ($status_label == 'Progres') {
            $badge_color = 'progres'; // Blue
        } elseif ($status_label == 'Completed') {
            $badge_color = 'success'; // Green
        }
    ?>
    <span class="badge <?php echo $badge_color; ?>">
        <?php echo htmlspecialchars($status_label); ?>
    </span>
</td>

                            <td style="font-weight: 700;">
                                Rp <?php echo (strtolower($row['status_pembayaran']) == 'success') ? number_format($row['harga'], 0, ',', '.') : '0'; ?>
                            </td>
                            
                            <td style="text-align: center;">
                                <?php if(strtolower($row['status_pembayaran']) != 'success'): ?>
                                    <a href="?action=confirm_pay&id=<?php echo $row['id']; ?>" class="btn-pay" onclick="return confirm('Confirm payment?')">Confirm Pay</a>
                                <?php endif; ?>
                                
                                <a href="update_status.php?id=<?php echo $row['id']; ?>" style="color: #c62828; text-decoration: none; font-weight: 700; margin-left: 10px; font-size: 11px;">Update Progres</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>