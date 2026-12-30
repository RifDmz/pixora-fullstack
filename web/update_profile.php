<?php
session_start();
// Koneksi ke database (sesuaikan db_connect.php jika ada)
$conn = mysqli_connect("localhost", "root", "", "pixora_db");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['fullname'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $email    = $_SESSION['email']; // Email digunakan sebagai identitas unik

    // Query UPDATE
    $query = "UPDATE users SET fullname='$fullname', phone='$phone' WHERE email='$email'";
    
    if (mysqli_query($conn, $query)) {
        // UPDATE SESSION: Ini sangat penting agar data langsung berubah tanpa logout
        $_SESSION['fullname'] = $fullname;
        $_SESSION['phone']    = $phone;

        echo "<script>alert('Data berhasil disimpan!'); window.location='profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>