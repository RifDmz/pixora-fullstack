<?php
include '../koneksi.php';
$id = $_GET['id'];

// Update status_bayar menjadi Lunas
$query = mysqli_query($conn, "UPDATE orders SET status_bayar = 'Lunas' WHERE id = '$id'");

if($query) {
    echo "<script>alert('Pembayaran Berhasil Dikonfirmasi!'); window.location='pesanan.php';</script>";
}
?>