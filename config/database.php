<?php
$local = file_exists(__DIR__ . '/database.local.php')
    ? require __DIR__ . '/database.local.php'
    : ['user' => 'root', 'pass' => ''];

$pdo = new PDO(
    'mysql:host=localhost;dbname=my_database;charset=utf8mb4',
    $local['user'],
    $local['pass'],
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);