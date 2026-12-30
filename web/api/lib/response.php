<?php

function json_response($statusCode, $payload)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function success_response($data, $message, $statusCode)
{
    json_response($statusCode, array(
        'success' => true,
        'message' => $message,
        'data' => $data,
    ));
}

function error_response($message, $statusCode, $errors)
{
    $payload = array(
        'success' => false,
        'message' => $message,
    );

    if (!empty($errors)) {
        $payload['errors'] = $errors;
    }

    json_response($statusCode, $payload);
}
