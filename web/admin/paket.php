<?php
session_start();
include '../koneksi.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.html"); exit; 
}

// Logika Edit
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit_id']);
    $edit_query = mysqli_query($conn, "SELECT * FROM paket WHERE id = '$id_edit'");
    $edit_data = mysqli_fetch_assoc($edit_query);
}

$query = mysqli_query($conn, "SELECT * FROM paket ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Paket - Pixora Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style_admin.css"> <style>
        /* Tambahan CSS Khusus Halaman Paket agar sesuai Mockup */
        .grid-layout { 
            display: grid; 
            grid-template-columns: 1.8fr 1.2fr; 
            gap: 25px; 
            margin-top: 20px;
        }
        .card-paket {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 2px solid transparent;
        }
        .card-paket.active { border-color: #c62828; }
        .price-text { color: #c62828; font-weight: bold; font-size: 1.1rem; }
        .badge-durasi { 
            background: #f0f0f0; 
            padding: 2px 8px; 
            border-radius: 5px; 
            font-size: 0.8rem; 
            color: #666;
            margin-left: 10px;
        }
        .form-sticky { position: sticky; top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h1 class="logo-text">Pixora Admin</h1>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="pesanan.php" class="nav-link"><i class="fa-solid fa-shopping-bag"></i> Pesanan</a>
            <a href="paket.php" class="nav-link active"><i class="fa-solid fa-box-open"></i> Paket</a>
            <a href="setting.php" class="nav-link"><i class="fa-solid fa-gear"></i> Setting</a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="top-header" style="display: flex; justify-content: flex-end; padding: 20px; align-items: center;">
    <div class="user-profile" style="display: flex; align-items: center; gap: 12px;">
        <span class="user-name" style="font-weight: 600; color: #333;">
            <?php echo htmlspecialchars($_SESSION['fullname'] ?? 'Admin Pixora'); ?>
        </span>
        <div class="avatar-circle" style="background: #c62828; color: white; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold;">
            <?php echo strtoupper(substr($_SESSION['fullname'] ?? 'A', 0, 1)); ?>
        </div>
        <a href="../logout.php" class="logout-icon" title="Logout" style="color: #888; margin-left: 15px;">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>
</header>

        <main class="content-body">
            <h2 class="section-title">Kelola Paket</h2>

            <div class="grid-layout">
                <div class="list-container">
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <div class="card-paket <?php echo ($edit_data && $edit_data['id'] == $row['id']) ? 'active' : ''; ?>">
                        <div class="info">
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($row['nama_paket']); ?></h4>
                            <p style="color: #888; font-size: 0.9rem; margin: 5px 0;"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                            <div style="display: flex; align-items: center;">
                                <span class="price-text">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></span>
                                <span class="badge-durasi"><?php echo htmlspecialchars($row['durasi']); ?></span>
                            </div>
                        </div>
                        <div class="actions">
                            <a href="paket.php?edit_id=<?php echo $row['id']; ?>" style="color: #ff9800; margin-right: 15px;"><i class="fa-solid fa-pen"></i></a>
                            <a href="proses_hapus_paket.php?id=<?php echo $row['id']; ?>" style="color: #f44336;" onclick="return confirm('Hapus paket ini?')"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="form-sticky">
                    <div class="detail-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                        <?php if ($edit_data): ?>
                            <h4 style="margin-top: 0;">Edit Paket</h4>
                            <form action="proses_edit_paket.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                                <div class="form-group"><label>Judul Paket</label><input type="text" name="nama_paket" class="form-control" value="<?php echo $edit_data['nama_paket']; ?>" required></div>
                                <div class="form-group"><label>Deskripsi</label><input type="text" name="deskripsi" class="form-control" value="<?php echo $edit_data['deskripsi']; ?>" required></div>
                                <div class="form-group"><label>Harga (IDR)</label><input type="number" name="harga" class="form-control" value="<?php echo $edit_data['harga']; ?>" required></div>
                                <div class="form-group"><label>Durasi</label><input type="text" name="durasi" class="form-control" value="<?php echo $edit_data['durasi']; ?>" required></div>
                                <button type="submit" name="update" class="btn-save" style="width: 100%; background: #c62828; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold;">Simpan Perubahan</button>
                                <a href="paket.php" style="display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888; font-size: 0.9rem;">Batal</a>
                            </form>
                        <?php else: ?>
                            <h4 style="margin-top: 0;">Tambah Paket Baru</h4>
                            <form action="proses_tambah_paket.php" method="POST">
                                <div class="form-group"><label>Judul Paket</label><input type="text" name="nama_paket" class="form-control" placeholder="Contoh: Paket Basic" required></div>
                                <div class="form-group"><label>Deskripsi</label><input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi singkat" required></div>
                                <div class="form-group"><label>Harga (IDR)</label><input type="number" name="harga" class="form-control" placeholder="500000" required></div>
                                <div class="form-group"><label>Durasi</label><input type="text" name="durasi" class="form-control" placeholder="Contoh: 1-2 hari" required></div>
                                <button type="submit" name="tambah" class="btn-save" style="width: 100%; background: #c62828; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold;">Tambah Paket</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>