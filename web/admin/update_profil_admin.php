<?php
session_start();
include '../koneksi.php'; // Sesuaikan jalur ke file koneksi Anda

if (isset($_POST['save_profile'])) {
    // Ambil data dari form
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $admin_id = $_SESSION['user_id']; // Pastikan Anda menyimpan ID user di session saat login

    // Query Update (Sesuaikan nama tabel dan kolom di database Anda)
    // Contoh: tabel 'users' dengan kolom 'fullname' dan 'phone'
    $sql = "UPDATE users SET fullname = '$fullname', phone = '$phone' WHERE id = '$admin_id'";

    if (mysqli_query($conn, $sql)) {
        // Update session agar nama di pojok kanan atas langsung berubah tanpa login ulang
        $_SESSION['fullname'] = $fullname;

        echo "<script>
                alert('Profil Admin berhasil diperbarui!');
                window.location.href='setting.php';
              </script>";
    } else {
        echo "Gagal memperbarui database: " . mysqli_error($conn);
    }
} else {
    header("Location: setting.php");
    exit();
}
?>