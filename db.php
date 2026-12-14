<?php

require_once __DIR__ . '/config.php';

try {
    foreach (['DB_HOST', 'DB_USER', 'DB_PASS', 'DB_NAME'] as $constant) {
        if (!defined($constant)) {
            throw new RuntimeException("Missing database configuration: {$constant}");
        }
    }

    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=3306;dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (Throwable $e) {
    error_log('[iStrum database] ' . $e->getMessage(), 0);

    http_response_code(500);

    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }

    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed. Check the server error log.',
    ]);
    exit;
}