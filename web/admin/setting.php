<?php
session_start();
include '../koneksi.php';

// Menghilangkan warning agar layout tetap bersih
error_reporting(0);

$current_page = 'setting';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: ../login.html"); exit; 
}

// Logika Update Profile
if (isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $user_id  = $_SESSION['user_id'] ? $_SESSION['user_id'] : 12; // Mengacu pada ID database Anda

    $sql = "UPDATE users SET fullname = '$fullname', phone = '$phone' WHERE id = '$user_id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['fullname'] = $fullname;
        $success_msg = "Profil berhasil diperbarui!";
    }
}

// Ambil data admin terbaru
$uid = $_SESSION['user_id'] ? $_SESSION['user_id'] : 12;
$get_admin = mysqli_query($conn, "SELECT * FROM users WHERE id = '$uid'");
$admin = mysqli_fetch_assoc($get_admin);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setting - Pixora Admin</title>
    <link rel="stylesheet" href="style_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* KHUSUS CSS FORM SETTING (Ditaruh di sini sesuai permintaan) */
        .content-body {
            padding: 40px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #1a1a1a;
        }

        .setting-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #eee;
            max-width: 600px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-control:focus {
            border-color: #c62828;
            box-shadow: 0 0 0 3px rgba(198, 40, 40, 0.1);
        }

        .disabled-input {
            background-color: #f8f9fa;
            color: #888;
            cursor: not-allowed;
        }

        .btn-save {
            background: #c62828;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-save:hover {
            background: #b71c1c;
            transform: translateY(-1px);
        }

        .alert-success {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            max-width: 600px;
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="logo-text">Pixora Admin</a>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="pesanan.php" class="nav-link"><i class="fa-solid fa-shopping-bag"></i> Pesanan</a>
            <a href="paket.php" class="nav-link"><i class="fa-solid fa-box-open"></i> Paket</a>
            <a href="setting.php" class="nav-link active"><i class="fa-solid fa-gear"></i> Setting</a>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="top-header">
            <div class="user-profile">
                <span class="user-name"><?php echo htmlspecialchars($admin['fullname']); ?></span>
                <div class="avatar-circle">
                    <?php echo strtoupper(substr($admin['fullname'], 0, 1)); ?>
                </div>
                <a href="../logout.php" style="color: #888; margin-left: 15px;"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </header>

        <main class="content-body">
            <h2 class="page-title">Kelola Pengaturan</h2>

            <?php if(isset($success_msg)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-check-circle"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <div class="setting-card">
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($admin['fullname']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($admin['phone']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Admin (Read-only)</label>
                        <input type="text" class="form-control disabled-input" value="<?php echo htmlspecialchars($admin['email']); ?>" disabled>
                    </div>
                    <button type="submit" name="update_profile" class="btn-save">Simpan Perubahan</button>
                </form>
            </div>
        </main>
    </div>
</div>

</body>
</html>