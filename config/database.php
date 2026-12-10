<?php

require_once __DIR__ . '/bootstrap.php';

return [
    'host' => getenv('DB_HOST'),
    'dbname' => getenv('DB_NAME'),
    'charset' => 'utf8mb4',
    'username' => getenv('DB_USER'),
    'password' => getenv('DB_PASSWORD'),
];