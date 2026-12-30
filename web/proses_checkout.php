<?php
session_start();
include '../koneksi.php'; // Sesuaikan path koneksi Anda

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html"); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $id_paket = mysqli_real_escape_string($conn, $_POST['id_paket']);
    
    // 1. Ambil data Paket (Nama & Harga) dari tabel paket
    $query_paket = mysqli_query($conn, "SELECT * FROM paket WHERE id = '$id_paket'");
    $data_paket = mysqli_fetch_assoc($query_paket);
    
    if ($data_paket) {
        $nama_produk = $data_paket['judul_paket']; // misal: Paket Brutal
        $harga_paket = $data_paket['harga'];       // misal: 25000
        
        // Data tambahan dari form (jika ada)
        $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi'] ?? '');
        $email_user = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp'] ?? '');

        // 2. Simpan ke tabel orders
        // Harga tidak lagi 0, tapi otomatis mengikuti harga paket
        $sql = "INSERT INTO orders (user_id, jenis_produk, deskripsi_produk, alamat_email, nomor_whatsapp, harga, status_pembayaran, status_progres, tanggal_pesan) 
                VALUES ('$user_id', '$nama_produk', '$deskripsi', '$email_user', '$whatsapp', '$harga_paket', 'Pending', 'Pending', NOW())";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Pesanan berhasil dibuat! Silakan lakukan pembayaran.'); window.location='my_orders.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>