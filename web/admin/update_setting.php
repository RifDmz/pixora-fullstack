<?php
session_start();
include '../koneksi.php'; // Pastikan jalur koneksi benar

if (isset($_POST['submit_profil'])) {
    // Ambil data dari form
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $user_id  = $_SESSION['user_id']; // Ambil ID dari session

    // Query Update ke database (Sesuaikan nama tabel dan kolom Anda)
    $query = "UPDATE users SET fullname = '$fullname', phone = '$phone' WHERE id = '$user_id'";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, update session nama agar tampilan di pojok kanan langsung berubah
        $_SESSION['fullname'] = $fullname;
        
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href='setting.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Jika diakses tanpa submit
    header("Location: setting.php");
}
?>