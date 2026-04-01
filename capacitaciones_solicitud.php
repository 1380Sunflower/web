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
$titulo = trim((string)($_POST['titulo'] ?? ''));
$fecha = trim((string)($_POST['fecha'] ?? ''));

if ($empresa === '' || $nombre === '' || $apellidoP === '' || $apellidoM === '' || $email === '' || $telefono === '' || $titulo === '' || $fecha === '') {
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

    $tituloMap = [
        'primeros auxilios' => 1,
        'uso y manejo de extintores' => 2,
        'evacuacion' => 3,
        'busqueda y rescate' => 4,
        'conflicto armado' => 5,
    ];

    $tituloClave = trim($titulo);
    $tituloClave = strtr($tituloClave, [
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ñ' => 'N',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n',
    ]);
    $tituloClave = strtolower($tituloClave);
    $tipoCapId = $tituloMap[$tituloClave] ?? 0;

    if ($tipoCapId <= 0) {
        $tipoStmt = $pdo->prepare('SELECT id FROM tipo_capacitacion WHERE LOWER(nombre) = LOWER(?) LIMIT 1');
        $tipoStmt->execute([$titulo]);
        $tipoCapId = (int)($tipoStmt->fetchColumn() ?: 0);
    }

    if ($tipoCapId <= 0) {
        jsonResponse(['success' => false, 'mensaje' => 'Tipo de capacitacion no valido'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO capacitaciones_solicitud (contacto_id, tipo_capacitacion_id, estado_capacitacion_id, fecha)
         VALUES (?, ?, (SELECT id FROM estado_capacitacion WHERE clave = "pendiente" LIMIT 1), ?)'
    );
    $stmt->execute([$contactoId, $tipoCapId, $fecha]);

    jsonResponse(['success' => true, 'mensaje' => 'Solicitud de capacitacion registrada']);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'mensaje' => 'Error al guardar solicitud', 'error' => $e->getMessage()], 500);
}
