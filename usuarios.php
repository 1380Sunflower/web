<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
session_start();

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: usuarios.html');
    exit;
}

// ── Rate limiting: máx. 10 registros por IP en 15 minutos ──────────────────
$ipKey  = 'reg_' . preg_replace('/[^a-f0-9:.]/', '', $_SERVER['REMOTE_ADDR'] ?? '0');
$now    = time();
$window = 900; // 15 min
$limit  = 10;

if (!isset($_SESSION[$ipKey])) {
    $_SESSION[$ipKey] = ['count' => 0, 'since' => $now];
}
if (($now - $_SESSION[$ipKey]['since']) > $window) {
    $_SESSION[$ipKey] = ['count' => 0, 'since' => $now];
}
if ($_SESSION[$ipKey]['count'] >= $limit) {
    jsonResponse(['success' => false, 'mensaje' => 'Demasiados intentos. Intente más tarde.'], 429);
}
$_SESSION[$ipKey]['count']++;
// ───────────────────────────────────────────────────────────────────────────

if (($_POST['accion'] ?? '') !== 'registrar') {
    jsonResponse(['success' => false, 'mensaje' => 'Accion no valida'], 400);
}

// ── Validación CSRF ────────────────────────────────────────────────────────
$csrfToken = (string)($_POST['csrf_token'] ?? '');
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    jsonResponse(['success' => false, 'mensaje' => 'Token de seguridad inválido. Recarga la página.'], 403);
}
// ───────────────────────────────────────────────────────────────────────────

$empresa   = trim((string)($_POST['empresa']           ?? ''));
$nombre    = trim((string)($_POST['nombre']            ?? ''));
$apellidoP = trim((string)($_POST['apellido_paterno']  ?? ''));
$apellidoM = trim((string)($_POST['apellido_materno']  ?? ''));
$email     = trim((string)($_POST['email']             ?? ''));
$telefono  = trim((string)($_POST['telefono']          ?? ''));
$contrasena = (string)($_POST['contrasena'] ?? '');

if ($empresa === '' || $nombre === '' || $apellidoP === '' || $apellidoM === '' || $email === '' || $telefono === '' || $contrasena === '') {
    jsonResponse(['success' => false, 'mensaje' => 'Todos los campos son obligatorios'], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success' => false, 'mensaje' => 'Correo invalido'], 422);
}

if (!preg_match('/^\d{10}$/', $telefono)) {
    jsonResponse(['success' => false, 'mensaje' => 'El telefono debe tener 10 digitos'], 422);
}

// Validación de requisitos de contraseña (igual que en el frontend)
if (
    strlen($contrasena) < 8 ||
    !preg_match('/[A-Z]/', $contrasena) ||
    !preg_match('/[a-z]/', $contrasena) ||
    !preg_match('/[0-9]/', $contrasena) ||
    !preg_match('/[!@#$%^&*()\-_=+\[\]{};\':"\\|,.<>\/?]/', $contrasena)
) {
    jsonResponse(['success' => false, 'mensaje' => 'La contraseña no cumple con los requisitos de seguridad'], 422);
}

try {
    $pdo = db();

    $empresaStmt = $pdo->prepare('SELECT IDEmpresa FROM Empresa WHERE Nombre = ? LIMIT 1');
    $empresaStmt->execute([$empresa]);
    $idEmpresa = (int)($empresaStmt->fetchColumn() ?: 0);

    if ($idEmpresa <= 0) {
        $insEmpresa = $pdo->prepare('INSERT INTO Empresa (Nombre, Telefono, Email, Activa) VALUES (?, ?, ?, 1)');
        $insEmpresa->execute([$empresa, $telefono, $email]);
        $idEmpresa = (int)$pdo->lastInsertId();
    }

    $exists = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $exists->execute([$email]);
    if ($exists->fetch()) {
        jsonResponse(['success' => false, 'mensaje' => 'El correo ya esta registrado'], 409);
    }

    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (IDEmpresa, nombre, apellido_paterno, apellido_materno, email, telefono, contrasena_hash, tipo_usuario_id, estado_cuenta_id, verificado)
         VALUES (?, ?, ?, ?, ?, ?, ?,
                 (SELECT id FROM tipo_usuario WHERE clave = "ES" LIMIT 1),
                 (SELECT id FROM estado_cuenta WHERE clave = "activa" LIMIT 1),
                 1)'
    );
    $stmt->execute([$idEmpresa, $nombre, $apellidoP, $apellidoM, $email, $telefono, $hash]);

    jsonResponse(['success' => true, 'mensaje' => 'Usuario registrado correctamente']);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'mensaje' => 'Error al registrar usuario', 'error' => $e->getMessage()], 500);
}
