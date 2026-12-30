<?php

function base64url_encode($value)
{
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
}

function base64url_decode($value)
{
    $padding = strlen($value) % 4;
    if ($padding > 0) {
        $value .= str_repeat('=', 4 - $padding);
    }
    return base64_decode(strtr($value, '-_', '+/'));
}

function create_access_token($user, $config)
{
    $now = time();
    $payload = array(
        'sub' => (int) $user['id'],
        'role' => $user['role'],
        'iat' => $now,
        'exp' => $now + (int) $config['token_ttl_seconds'],
    );

    $encodedPayload = base64url_encode(json_encode($payload));
    $signature = hash_hmac('sha256', $encodedPayload, $config['app_key'], true);
    return $encodedPayload . '.' . base64url_encode($signature);
}

function verify_access_token($token, $config)
{
    if (!$token || strpos($token, '.') === false) {
        return null;
    }

    list($encodedPayload, $encodedSignature) = explode('.', $token, 2);
    $expectedSignature = base64url_encode(
        hash_hmac('sha256', $encodedPayload, $config['app_key'], true)
    );

    if (!hash_equals($expectedSignature, $encodedSignature)) {
        return null;
    }

    $payloadJson = base64url_decode($encodedPayload);
    $payload = json_decode($payloadJson, true);

    if (!is_array($payload) || !isset($payload['sub'], $payload['exp'])) {
        return null;
    }

    if ((int) $payload['exp'] < time()) {
        return null;
    }

    return $payload;
}

function require_user($conn, $config)
{
    $payload = verify_access_token(bearer_token(), $config);
    if (!$payload) {
        error_response('Sesi tidak valid atau sudah berakhir.', 401, array());
    }

    $id = (int) $payload['sub'];
    $stmt = mysqli_prepare($conn, 'SELECT id, fullname, phone, email, role FROM users WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $user = stmt_fetch_one($stmt);
    mysqli_stmt_close($stmt);

    if (!$user) {
        error_response('Pengguna tidak ditemukan.', 401, array());
    }

    return $user;
}
