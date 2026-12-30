<?php
include '../koneksi.php';

if (isset($_POST['tambah'])) {
    // Tangkap data dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama_paket']);
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $durasi = mysqli_real_escape_string($conn, $_POST['durasi']);

    // Pastikan nama kolom di bawah ini SAMA PERSIS dengan di database
    $sql = "INSERT INTO paket (nama_paket, deskripsi, harga, durasi) 
            VALUES ('$nama', '$desc', '$harga', '$durasi')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Paket Berhasil Ditambahkan!');
                window.location='paket.php';
              </script>";
    } else {
        // Jika masih error, ini akan menampilkan pesan error yang lebih detail
        echo "Error: " . mysqli_error($conn);
    }
}
?>