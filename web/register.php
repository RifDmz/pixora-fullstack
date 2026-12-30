<?php
include "koneksi.php";

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// validasi password
if($password != $confirm){
    echo "<script>
        alert('Password tidak sama!');
        window.location='register.html';
    </script>";
    exit;
}

// 🔥 HASH PASSWORD (INI YANG PENTING)
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (fullname,email,password)
        VALUES ('$fullname','$email','$hash')";

// cek email sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>
        alert('Email sudah terdaftar!');
        window.location='register.html';
    </script>";
    exit;
}

// simpan ke database
mysqli_query($conn, "INSERT INTO users (fullname,email,password)
VALUES ('$fullname','$email','$hash')");

echo "<script>
    alert('Registrasi berhasil!');
    window.location='login.html';
</script>";
?>