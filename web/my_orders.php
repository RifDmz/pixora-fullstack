<?php
include 'koneksi.php';
include 'navbar.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['id'];
$query = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Pixora Studio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        /* 1. SEJAJARKAN WRAPPER DENGAN PROFILE (Margin 120px) */
        .main-profile-wrapper { 
            display: flex; 
            max-width: 1200px; 
            margin: 200px auto 50px auto; 
            padding: 0 20px; 
            gap: 30px; 
            align-items: flex-start;
        }

        /* 2. SIDEBAR - SAMA PERSIS */
        .profile-sidebar { 
            width: 280px; 
            background: #fff; 
            padding: 25px; 
            border-radius: 15px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
            flex-shrink: 0; 
        }

        

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li a { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding: 12px 15px; 
            text-decoration: none; 
            color: #444; 
            border-radius: 10px; 
            margin-bottom: 5px; 
            font-size: 14px;
        }

        .sidebar-menu li a.active { 
            background-color: #fff0f0; 
            color: #bc1c24; 
            font-weight: 600; 
        }

        /* 3. KONTEN AREA */
        .profile-content { 
            flex-grow: 1; 
            margin-top: -80;
        }
        
        .content-header h2 { margin: 0; font-size: 24px; color: #333; }
        .content-header p { color: #888; font-size: 14px; margin-bottom: 30px; }

        /* Grid Pesanan */
        .order-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 20px; 
        }

        .order-card { 
            background: #fff; 
            padding: 30px; 
            border-radius: 15px; 
            border: 1px solid #eee; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.04); 
            transition: 0.3s;
        }
        
        .order-card:hover { transform: translateY(-5px); }

        .badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .Pending { background: #fff4e5; color: #ff9800; }
        .In-Progress { background: #e3f2fd; color: #2196f3; }
        .Completed { background: #e8f5e9; color: #4caf50; }
    </style>
</head>
<body>

<div class="main-profile-wrapper">
    <aside class="profile-sidebar">
        <ul class="sidebar-menu">
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="my_orders.php" class="active"><i class="fas fa-box"></i> My Orders</a></li>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <li><a href="logout.php" style="color:#888;"><i class="fas fa-sign-out-alt"></i> Sign out</a></li>
        </ul>
    </aside>

    <main class="profile-content">
        <div class="content-header">
            <h2>Order History</h2>
            <p>Track and manage all your product photo orders</p>
        </div>

        <div class="order-grid">
            <?php while($row = mysqli_fetch_assoc($query)): ?>
            <div class="order-card">
                <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:10px;">
                    <h3 style="margin:0; font-size:16px;"><?php echo htmlspecialchars($row['jenis_produk']); ?></h3>
                    <span class="badge <?php echo str_replace(' ', '-', $row['status']); ?>">
                        <?php echo $row['status_progres']; ?>
                    </span>
                </div>
                <p style="font-size:13px; color:#999; margin-bottom:15px;">
                    📅 <?php echo date('d M Y', strtotime($row['tanggal_pesan'])); ?>
                </p>
                <a href="detail_pesanan.php?id=<?php echo $row['id']; ?>" style="color:#bc1c24; text-decoration:none; font-weight:bold; font-size:14px;">
                    View Details →
                </a>
            </div>
            <?php endwhile; ?>

            <?php if(mysqli_num_rows($query) == 0): ?>
                <div style="background:#fff; padding:30px; border-radius:15px; text-align:center; grid-column: 1 / -1;">
                    <p style="color:#888;">Belum ada pesanan yang dibuat.</p>
                </div>
            <?php endif; ?>

            <tr>
                <td><?php echo $row['jenis_produk']; ?></td>
            <td>
                <span class="badge <?php echo $row['status']; ?>">
                    <?php echo ucfirst($row['status']); ?>
                </span>
            </td>
            <td>
                <?php if ($row['status'] == 'done' && !empty($row['link_hasil'])): ?>
                    <a href="<?php echo $row['link_hasil']; ?>" target="_blank" class="btn-download">
                    <i class="fa-solid fa-download"></i> Ambil Hasil Foto
            </a>
            <?php else: ?>
                    <span class="text-muted">Menunggu proses...</span>
            <?php endif; ?>
        </td>
    </tr>
        </div>
    </main>
</div>

</body>
</html>