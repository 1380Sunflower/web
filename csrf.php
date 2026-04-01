<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
session_start();

// Genera (o reutiliza) un token CSRF para la sesión actual
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
echo json_encode(['token' => $_SESSION['csrf_token']], JSON_UNESCAPED_UNICODE);
