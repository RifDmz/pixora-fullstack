<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $sql = "DELETE FROM paket WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: paket.php?status=deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: paket.php");
}
?>