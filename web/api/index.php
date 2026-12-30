<?php

$config = require __DIR__ . '/config.php';
require __DIR__ . '/lib/response.php';
require __DIR__ . '/lib/database.php';
require __DIR__ . '/lib/request.php';
require __DIR__ . '/lib/auth.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, OPTIONS');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function api_path()
{
    if (isset($_GET['route'])) {
        return trim($_GET['route'], '/');
    }

    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $marker = '/api/';
    $position = strpos($path, $marker);

    if ($position !== false) {
        return trim(substr($path, $position + strlen($marker)), '/');
    }

    if (substr($path, -4) === '/api') {
        return '';
    }

    return trim($path, '/');
}

function normalize_user($row)
{
    return array(
        'id' => (int) $row['id'],
        'fullname' => $row['fullname'],
        'phone' => $row['phone'],
        'email' => $row['email'],
        'role' => $row['role'],
    );
}

function normalize_package($row)
{
    return array(
        'id' => (int) $row['id'],
        'name' => $row['nama_paket'],
        'description' => $row['deskripsi'],
        'price' => (int) $row['harga'],
        'duration' => $row['durasi'],
        'created_at' => $row['created_at'],
    );
}

function normalize_order($row)
{
    return array(
        'id' => (int) $row['id'],
        'user_id' => (int) $row['user_id'],
        'package_id' => isset($row['package_id']) && $row['package_id'] !== null ? (int) $row['package_id'] : null,
        'package_name' => $row['jenis_produk'],
        'package_duration' => isset($row['package_duration']) ? $row['package_duration'] : null,
        'description' => $row['deskripsi_produk'],
        'contact_email' => $row['alamat_email'],
        'whatsapp' => $row['nomor_whatsapp'],
        'payment_method' => $row['metode_pembayaran'],
        'status' => $row['status'],
        'payment_status' => $row['status_pembayaran'],
        'progress_status' => $row['status_progres'],
        'price' => (int) $row['harga'],
        'result_link' => $row['link_hasil'],
        'ordered_at' => $row['tanggal_pesan'],
    );
}

function find_order_for_user($conn, $orderId, $userId)
{
    $sql = 'SELECT o.*, p.id AS package_id, p.durasi AS package_duration
            FROM orders o
            LEFT JOIN paket p ON p.nama_paket = o.jenis_produk
            WHERE o.id = ? AND o.user_id = ?
            LIMIT 1';
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ii', $orderId, $userId);
    mysqli_stmt_execute($stmt);
    $order = stmt_fetch_one($stmt);
    mysqli_stmt_close($stmt);
    return $order;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = api_path();
$segments = $path === '' ? array() : explode('/', $path);
$conn = db_connect($config);

if ($method === 'GET' && ($path === '' || $path === 'health')) {
    success_response(array(
        'service' => 'Pixora Studio API',
        'version' => '1.0.0',
        'database' => 'connected',
    ), 'API aktif.', 200);
}

if ($method === 'POST' && $path === 'auth/register') {
    $body = request_body();
    $fullname = trim(isset($body['fullname']) ? $body['fullname'] : '');
    $phone = trim(isset($body['phone']) ? $body['phone'] : '');
    $email = strtolower(trim(isset($body['email']) ? $body['email'] : ''));
    $password = isset($body['password']) ? (string) $body['password'] : '';
    $passwordConfirmation = isset($body['password_confirmation']) ? (string) $body['password_confirmation'] : '';
    $errors = array();

    if ($fullname === '') {
        $errors['fullname'] = 'Nama lengkap wajib diisi.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password minimal 8 karakter.';
    }
    if ($password !== $passwordConfirmation) {
        $errors['password_confirmation'] = 'Konfirmasi password tidak sama.';
    }

    if (!empty($errors)) {
        error_response('Data registrasi belum valid.', 422, $errors);
    }

    $check = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($check, 's', $email);
    mysqli_stmt_execute($check);
    $existing = stmt_fetch_one($check);
    mysqli_stmt_close($check);

    if ($existing) {
        error_response('Email sudah terdaftar.', 409, array('email' => 'Gunakan email lain.'));
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user';
    $stmt = mysqli_prepare($conn, 'INSERT INTO users (fullname, phone, email, password, role) VALUES (?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sssss', $fullname, $phone, $email, $hash, $role);

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        error_response('Registrasi gagal disimpan.', 500, array());
    }

    $userId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    $user = array(
        'id' => $userId,
        'fullname' => $fullname,
        'phone' => $phone,
        'email' => $email,
        'role' => $role,
    );
    $token = create_access_token($user, $config);

    success_response(array(
        'token' => $token,
        'token_type' => 'Bearer',
        'expires_in' => (int) $config['token_ttl_seconds'],
        'user' => normalize_user($user),
    ), 'Registrasi berhasil.', 201);
}

if ($method === 'POST' && $path === 'auth/login') {
    $body = request_body();
    $email = strtolower(trim(isset($body['email']) ? $body['email'] : ''));
    $password = isset($body['password']) ? (string) $body['password'] : '';

    if ($email === '' || $password === '') {
        error_response('Email dan password wajib diisi.', 422, array());
    }

    $stmt = mysqli_prepare($conn, 'SELECT id, fullname, phone, email, password, role FROM users WHERE email = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $user = stmt_fetch_one($stmt);
    mysqli_stmt_close($stmt);

    if (!$user || !password_verify($password, $user['password'])) {
        error_response('Email atau password salah.', 401, array());
    }

    $token = create_access_token($user, $config);
    unset($user['password']);

    success_response(array(
        'token' => $token,
        'token_type' => 'Bearer',
        'expires_in' => (int) $config['token_ttl_seconds'],
        'user' => normalize_user($user),
    ), 'Login berhasil.', 200);
}

if ($method === 'POST' && $path === 'auth/logout') {
    require_user($conn, $config);
    success_response(null, 'Logout berhasil. Hapus token dari perangkat.', 200);
}

if ($method === 'GET' && ($path === 'auth/me' || $path === 'profile')) {
    $user = require_user($conn, $config);
    success_response(normalize_user($user), 'Profil berhasil dimuat.', 200);
}

if (($method === 'PUT' || $method === 'PATCH') && $path === 'profile') {
    $currentUser = require_user($conn, $config);
    $body = request_body();
    $fullname = trim(isset($body['fullname']) ? $body['fullname'] : $currentUser['fullname']);
    $phone = trim(isset($body['phone']) ? $body['phone'] : $currentUser['phone']);
    $errors = array();

    if ($fullname === '') {
        $errors['fullname'] = 'Nama lengkap wajib diisi.';
    }
    if ($phone !== '' && !preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) {
        $errors['phone'] = 'Nomor WhatsApp tidak valid.';
    }
    if (!empty($errors)) {
        error_response('Profil belum valid.', 422, $errors);
    }

    $userId = (int) $currentUser['id'];
    $stmt = mysqli_prepare($conn, 'UPDATE users SET fullname = ?, phone = ? WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'ssi', $fullname, $phone, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $currentUser['fullname'] = $fullname;
    $currentUser['phone'] = $phone;
    success_response(normalize_user($currentUser), 'Profil berhasil diperbarui.', 200);
}

if ($method === 'GET' && $path === 'packages') {
    $result = mysqli_query($conn, 'SELECT id, nama_paket, deskripsi, harga, durasi, created_at FROM paket ORDER BY id ASC');
    $packages = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $packages[] = normalize_package($row);
    }
    success_response($packages, 'Daftar paket berhasil dimuat.', 200);
}

if ($method === 'GET' && count($segments) === 2 && $segments[0] === 'packages' && ctype_digit($segments[1])) {
    $packageId = (int) $segments[1];
    $stmt = mysqli_prepare($conn, 'SELECT id, nama_paket, deskripsi, harga, durasi, created_at FROM paket WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $packageId);
    mysqli_stmt_execute($stmt);
    $package = stmt_fetch_one($stmt);
    mysqli_stmt_close($stmt);

    if (!$package) {
        error_response('Paket tidak ditemukan.', 404, array());
    }
    success_response(normalize_package($package), 'Detail paket berhasil dimuat.', 200);
}

if ($method === 'GET' && $path === 'orders') {
    $user = require_user($conn, $config);
    $userId = (int) $user['id'];
    $sql = 'SELECT o.*, p.id AS package_id, p.durasi AS package_duration
            FROM orders o
            LEFT JOIN paket p ON p.nama_paket = o.jenis_produk
            WHERE o.user_id = ?
            ORDER BY o.id DESC';
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $rows = stmt_fetch_all($stmt);
    mysqli_stmt_close($stmt);

    $orders = array();
    foreach ($rows as $row) {
        $orders[] = normalize_order($row);
    }
    success_response($orders, 'Riwayat pesanan berhasil dimuat.', 200);
}

if ($method === 'POST' && $path === 'orders') {
    $user = require_user($conn, $config);
    $body = request_body();
    $packageId = isset($body['package_id']) ? (int) $body['package_id'] : 0;
    $description = trim(isset($body['description']) ? $body['description'] : '');
    $paymentMethod = trim(isset($body['payment_method']) ? $body['payment_method'] : '');
    $allowedPayments = array('Transfer Bank', 'E-Wallet');
    $errors = array();

    if ($packageId <= 0) {
        $errors['package_id'] = 'Paket wajib dipilih.';
    }
    if ($description === '') {
        $errors['description'] = 'Deskripsi produk wajib diisi.';
    }
    if (!in_array($paymentMethod, $allowedPayments, true)) {
        $errors['payment_method'] = 'Metode pembayaran tidak tersedia.';
    }
    if (!empty($errors)) {
        error_response('Data pesanan belum valid.', 422, $errors);
    }

    $packageStmt = mysqli_prepare($conn, 'SELECT id, nama_paket, deskripsi, harga, durasi, created_at FROM paket WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($packageStmt, 'i', $packageId);
    mysqli_stmt_execute($packageStmt);
    $package = stmt_fetch_one($packageStmt);
    mysqli_stmt_close($packageStmt);

    if (!$package) {
        error_response('Paket tidak ditemukan.', 404, array());
    }

    $userId = (int) $user['id'];
    $packageName = $package['nama_paket'];
    $email = $user['email'];
    $phone = $user['phone'];
    $price = (int) $package['harga'];
    $paymentStatus = 'Pending';
    $progressStatus = 'Menunggu Produk';

    $stmt = mysqli_prepare(
        $conn,
        'INSERT INTO orders
        (user_id, jenis_produk, deskripsi_produk, alamat_email, nomor_whatsapp, metode_pembayaran, harga, status_pembayaran, status_progres, tanggal_pesan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
    );
    mysqli_stmt_bind_param(
        $stmt,
        'isssssiss',
        $userId,
        $packageName,
        $description,
        $email,
        $phone,
        $paymentMethod,
        $price,
        $paymentStatus,
        $progressStatus
    );

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        error_response('Pesanan gagal disimpan.', 500, array());
    }

    $orderId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    $order = find_order_for_user($conn, $orderId, $userId);

    success_response(normalize_order($order), 'Pesanan berhasil dibuat.', 201);
}

if ($method === 'GET' && count($segments) >= 2 && $segments[0] === 'orders' && ctype_digit($segments[1])) {
    $user = require_user($conn, $config);
    $orderId = (int) $segments[1];
    $order = find_order_for_user($conn, $orderId, (int) $user['id']);

    if (!$order) {
        error_response('Pesanan tidak ditemukan.', 404, array());
    }

    if (count($segments) === 3 && $segments[2] === 'invoice') {
        $normalized = normalize_order($order);
        $message = rawurlencode('Halo Pixora, saya sudah bayar ID: ' . $orderId);
        success_response(array(
            'order' => $normalized,
            'bank' => $config['bank'],
            'confirmation_whatsapp_url' => 'https://wa.me/' . $config['whatsapp_number'] . '?text=' . $message,
        ), 'Invoice berhasil dimuat.', 200);
    }

    if (count($segments) === 2) {
        success_response(normalize_order($order), 'Detail pesanan berhasil dimuat.', 200);
    }
}

error_response('Endpoint tidak ditemukan.', 404, array());
