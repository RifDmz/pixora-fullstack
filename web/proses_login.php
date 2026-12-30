<?php
session_start();
include 'koneksi.php';


// Mengambil data dari form login
$email = $_POST['email'];
$password = $_POST['password'];

// Mencari user berdasarkan email
$data = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($data);

// Verifikasi password
if ($user && password_verify($password, $user['password'])) {
    
    // 1. MENYIMPAN DATA KE SESSION
    $_SESSION['id']       = $user['id'];       
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['email']    = $user['email'];
    $_SESSION['phone']    = $user['phone'];
    $_SESSION['role']     = $user['role']; 
    
    // 2. LOGIKA PENGALIHAN BERDASARKAN ROLE
    
if (isset($user['role']) && strtolower(trim($user['role'])) === 'admin') {
    // Jika admin, arahkan ke folder admin
    header("Location: admin/dashboard.php");
} else {
    // Jika user biasa
    header("Location: index.php");
}
exit;

} else {
    // Jika login gagal (email salah atau password tidak cocok)
    header("Location: login.html?error=1");
    exit;
}
?>