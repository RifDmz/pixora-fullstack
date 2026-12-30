<?php
session_start();
include 'koneksi.php';

if (isset($_POST['submit_order'])) {
    // 1. Pastikan user sudah login
    if (!isset($_SESSION['id'])) {
        echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.html';</script>";
        exit();
    }

    // 2. Ambil data dari form
    $user_id    = $_SESSION['id']; 
    $jenis      = mysqli_real_escape_string($conn, $_POST['jenis_produk']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi_produk']);
    $email_hub  = mysqli_real_escape_string($conn, $_POST['alamat_email']);
    $wa         = mysqli_real_escape_string($conn, $_POST['nomor_whatsapp']);
    $pembayaran = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);

    // 3. LOGIKA HARGA: Ambil harga dari tabel paket berdasarkan jenis yang dipilih
    // Ini penting agar kolom 'harga' di tabel 'orders' terisi dan muncul di Revenue Dashboard
    $query_paket = mysqli_query($conn, "SELECT harga FROM paket WHERE nama_paket = '$jenis'");
    $data_paket  = mysqli_fetch_assoc($query_paket);
    $harga_fix   = $data_paket['harga'] ?? 0;

    // 4. Query INSERT dengan struktur kolom baru
    // status_pembayaran: Pending (Default)
    // status_progres: Menunggu Produk (Default)
    $query = "INSERT INTO orders (
                user_id, 
                jenis_produk, 
                deskripsi_produk, 
                alamat_email, 
                nomor_whatsapp, 
                metode_pembayaran, 
                harga, 
                status_pembayaran, 
                status_progres, 
                tanggal_pesan
              ) VALUES (
                '$user_id', 
                '$jenis', 
                '$deskripsi', 
                '$email_hub', 
                '$wa', 
                '$pembayaran', 
                '$harga_fix', 
                'Pending', 
                'Menunggu Produk', 
                NOW()
              )";

    if (mysqli_query($conn, $query)) {
        $order_id = mysqli_insert_id($conn);
        // Langsung arahkan ke invoice agar user bisa melihat detail pembayaran
        header("Location: invoice.php?id=" . $order_id);
        exit;
    } else {
        echo "Gagal menyimpan pesanan: " . mysqli_error($conn);
    }
}
?>