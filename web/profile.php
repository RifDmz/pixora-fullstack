<?php  
include 'navbar.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Pixora Studio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        /* 1. SEJAJARKAN WRAPPER UTAMA */
        .main-profile-wrapper { 
            display: flex; 
            max-width: 1200px; 
            /* Memberikan margin top 120px agar turun di bawah header */
            margin: 200px auto 50px auto; 
            padding: 0 20px; 
            gap: 30px; 
            align-items: flex-start;
        }

        /* 2. SIDEBAR - SAMAKAN UKURAN */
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

        /* Penanda menu active */
        .sidebar-menu li a.active { 
            background-color: #fff0f0; 
            color: #bc1c24; 
            font-weight: 600; 
        }

        /* 3. KONTEN KANAN */
        .profile-content { 
            flex-grow: 1; 
            margin-top: -80;
        }

        .content-header h2 { margin: 0; font-size: 24px; color: #333; }
        .content-header p { color: #888; font-size: 14px; margin-bottom: 30px; }

        .profile-card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }

        .profile-card h3 { margin: 0 0 5px 0; font-size: 18px; }
        .sub-text { color: #888; font-size: 13px; margin-bottom: 25px; display: block; }

        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; color: #555; }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .btn-save {
            background: #bc1c24;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="main-profile-wrapper">
    <aside class="profile-sidebar">
        <ul class="sidebar-menu">
            <li><a href="profile.php" class="active"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="my_orders.php"><i class="fas fa-box"></i> My Orders</a></li>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <li><a href="logout.php" style="color:#888;"><i class="fas fa-sign-out-alt"></i> Sign out</a></li>
        </ul>
    </aside>

    <main class="profile-content">
        <div class="content-header">
            <h2>My Profile</h2>
            <p>Manage your personal information and account settings</p>
        </div>

        <div class="profile-card">
            <form action="update_profile.php" method="POST">
                <h3>Personal Information</h3>
                <span class="sub-text">Update your personal details and contact information</span>
                
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" value="<?php echo htmlspecialchars($_SESSION['fullname']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?php echo isset($_SESSION['phone']) ? htmlspecialchars($_SESSION['phone']) : ''; ?>" placeholder="Enter your phone number">
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" disabled style="background:#f5f5f5; cursor:not-allowed;">
                </div>

                <button type="submit" class="btn-save">Save Changes</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>