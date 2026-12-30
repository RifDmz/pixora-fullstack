<?php
include '../koneksi.php';

if (isset($_POST['submit_update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status_final']);
    $link = mysqli_real_escape_string($conn, $_POST['link_hasil']);

    // Logika Otomatis: Sesuai keterangan di mockup
    if (!empty($link)) {
        $status = 'done';
    }

    // Eksekusi Update ke kolom database
    $query = "UPDATE orders SET 
                status = '$status', 
                link_hasil = '$link' 
              WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Berhasil memperbarui pesanan!');
                window.location='pesanan.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>