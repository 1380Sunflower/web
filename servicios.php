<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
session_start();
requireAuthenticatedSession(true);

requireMethod('POST');

$empresa = trim((string)($_POST['empresa'] ?? ''));
$nombre = trim((string)($_POST['nombre'] ?? ''));
$apellidoP = trim((string)($_POST['apellidoP'] ?? ''));
$apellidoM = trim((string)($_POST['apellidoM'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$telefono = trim((string)($_POST['telefono'] ?? ''));
$servicio = trim((string)($_POST['servicio'] ?? ''));
$fechaReq = trim((string)($_POST['fecha_requerida'] ?? ''));

if ($empresa === '' || $nombre === '' || $apellidoP === '' || $apellidoM === '' || $email === '' || $telefono === '' || $servicio === '' || $fechaReq === '') {
    jsonResponse(['success' => false, 'mensaje' => 'Todos los campos son obligatorios'], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success' => false, 'mensaje' => 'Correo invalido'], 422);
}

if (!preg_match('/^\d{10}$/', preg_replace('/\D+/', '', $telefono))) {
    jsonResponse(['success' => false, 'mensaje' => 'Telefono invalido'], 422);
}

try {
    $pdo = db();
    $idUsuario = $_SESSION['usuario']['id'] ?? null;

    $insContacto = $pdo->prepare('INSERT INTO contacto_solicitante (id_usuario, empresa, nombre, apellido_paterno, apellido_materno, email, telefono)
                                  VALUES (?, ?, ?, ?, ?, ?, ?)');
    $insContacto->execute([$idUsuario, $empresa, $nombre, $apellidoP, $apellidoM, $email, $telefono]);
    $contactoId = (int)$pdo->lastInsertId();

    $servicioMap = [
        'dictamenes' => 1,
        'planes de contingencia' => 2,
        'simulacros' => 3,
        'programas internos de proteccion civil' => 4,
        'mantenimiento de extintores' => 5,
    ];

    $servicioClave = trim($servicio);
    $servicioClave = strtr($servicioClave, [
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ñ' => 'N',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n',
    ]);
    $servicioClave = strtolower($servicioClave);
    $tipoServicioId = $servicioMap[$servicioClave] ?? 0;

    if ($tipoServicioId <= 0) {
        $tipoStmt = $pdo->prepare('SELECT id FROM tipo_servicio WHERE LOWER(nombre) = LOWER(?) LIMIT 1');
        $tipoStmt->execute([$servicio]);
        $tipoServicioId = (int)($tipoStmt->fetchColumn() ?: 0);
    }

    if ($tipoServicioId <= 0) {
        jsonResponse(['success' => false, 'mensaje' => 'Tipo de servicio no valido'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO servicios_solicitud (contacto_id, tipo_servicio_id, estado_servicio_id, fecha_requerida)
         VALUES (?, ?, (SELECT id FROM estado_servicio WHERE clave = "pendiente" LIMIT 1), ?)'
    );
    $stmt->execute([$contactoId, $tipoServicioId, $fechaReq]);

    jsonResponse(['success' => true, 'mensaje' => 'Solicitud de servicio registrada']);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'mensaje' => 'Error al guardar solicitud', 'error' => $e->getMessage()], 500);
}
