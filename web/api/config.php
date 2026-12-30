<?php

return array(
    'db' => array(
        'host' => getenv('PIXORA_DB_HOST') ?: 'localhost',
        'user' => getenv('PIXORA_DB_USER') ?: 'root',
        'pass' => getenv('PIXORA_DB_PASS') ?: '',
        'name' => getenv('PIXORA_DB_NAME') ?: 'pixora_db',
        'port' => (int) (getenv('PIXORA_DB_PORT') ?: 3306),
    ),
    'app_key' => getenv('PIXORA_APP_KEY') ?: 'CHANGE-THIS-PIXORA-APP-KEY-BEFORE-PRODUCTION',
    'token_ttl_seconds' => 604800,
    'bank' => array(
        'name' => getenv('PIXORA_BANK_NAME') ?: 'BCA',
        'account_number' => getenv('PIXORA_BANK_ACCOUNT') ?: '123456789',
        'account_holder' => getenv('PIXORA_BANK_HOLDER') ?: 'Pixora Studio',
    ),
    'whatsapp_number' => getenv('PIXORA_WHATSAPP') ?: '6285225338908',
);
