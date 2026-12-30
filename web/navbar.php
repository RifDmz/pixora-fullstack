<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">
  <nav class="container nav-wrapper">

    <a href="index.php" class="logo">
      <img src="image/Container (4).png" class="logo-img">
    </a>

    <ul class="nav-links">
      <li><a href="index.php">Beranda</a></li>
      <li><a href="about.php">Tentang</a></li>
      <li><a href="project.php">Proyek</a></li>
      <li><a href="blog.php">Blog</a></li>
      <li><a href="hubungi.php">Hubungi</a></li>
    </ul>

   <div class="nav-right">
    <?php if(isset($_SESSION['fullname'])): ?>
        
        <div class="user-dropdown-container" style="position: relative;">
            <div class="profile-trigger" onclick="toggleDropdown()" style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 5px 10px; border-radius: 20px; transition: 0.3s; background: rgba(99, 13, 22, 0.05);">
                <i class="fas fa-user-circle" style="color: #630d16; font-size: 24px;"></i>
                <span style="color: #630d16; font-weight: 600; font-size: 14px;"><?php echo $_SESSION['fullname']; ?></span>
                <i class="fas fa-chevron-down" style="font-size: 10px; color: #630d16; opacity: 0.7;"></i>
            </div>

            <div class="dropdown-popup" id="dropdownMenu" style="display: none; position: absolute; right: 0; top: 45px; background: white; width: 220px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid rgba(0,0,0,0.05); z-index: 1000; overflow: hidden; transform-origin: top right; transition: 0.2s ease-in-out;">
                
                <div style="padding: 15px; background: #fdf2f2; border-bottom: 1px solid #eee;">
                    <p style="margin: 0; font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px;">Akun Saya</p>
                    <p style="margin: 5px 0 0; font-weight: 600; color: #333; font-size: 14px;"><?php echo $_SESSION['fullname']; ?></p>
                </div>

                <div style="padding: 8px;">
                    <a href="profile.php" class="dropdown-item">
                        <i class="fas fa-user-cog"></i> <span>Edit Profil</span>
                    </a>
                    <a href="my_orders.php" class="dropdown-item">
                        <i class="fas fa-shopping-bag"></i> <span>Pesanan Saya</span>
                    </a>
                    
                    <div style="height: 1px; background: #eee; margin: 8px 0;"></div>
                    
                    <a href="logout.php" class="dropdown-item" style="color: #bc1c24;">
                        <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                    </a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="auth-links">
            <a href="login.html" class="login-btn">Login</a>
            <a href="register.html" class="register-btn">Register</a>
        </div>
    <?php endif; ?>
</div>

<style>
    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 15px;
        text-decoration: none;
        color: #555;
        font-size: 14px;
        border-radius: 8px;
        transition: 0.2s;
    }
    .dropdown-item:hover {
        background: #fdf2f2;
        color: #630d16;
    }
    .dropdown-item i {
        width: 18px;
        text-align: center;
        font-size: 16px;
    }
    .profile-trigger:hover {
        background: rgba(99, 13, 22, 0.1) !important;
    }
</style>

<script>
function toggleDropdown() {
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = (menu.style.display === "none" || menu.style.display === "") ? "block" : "none";
}

// Menutup pop-up jika klik di luar area
window.onclick = function(event) {
    if (!event.target.closest('.user-dropdown-container')) {
        document.getElementById("dropdownMenu").style.display = "none";
    }
}
</script>
</nav>
</header>