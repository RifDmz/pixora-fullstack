<?php
include '../koneksi.php';

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_paket']);
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $durasi = mysqli_real_escape_string($conn, $_POST['durasi']);

    $sql = "UPDATE paket SET 
            nama_paket = '$nama', 
            deskripsi = '$desc', 
            harga = '$harga', 
            durasi = '$durasi' 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Paket berhasil diperbarui!'); window.location='paket.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>