<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $id = $_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status_progres']);

    $query = "UPDATE orders SET status_progres = '$status' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: pesanan.php?status=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: ../login.html");
}
exit;