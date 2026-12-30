<?php

function db_connect($config)
{
    $db = $config['db'];
    $conn = mysqli_connect($db['host'], $db['user'], $db['pass'], $db['name'], $db['port']);

    if (!$conn) {
        error_response('Database tidak dapat dihubungkan.', 500, array());
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

function stmt_fetch_one($stmt)
{
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        return null;
    }

    $row = mysqli_fetch_assoc($result);
    return $row ?: null;
}

function stmt_fetch_all($stmt)
{
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        return array();
    }

    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}
