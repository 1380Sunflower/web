<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

try {
    $pdo = db();
    $stmt = $pdo->query('SELECT nombre, precio FROM tipo_capacitacion ORDER BY id');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows]);
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    http_response_code(500);
}
