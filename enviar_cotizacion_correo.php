<?php
declare(strict_types=1);

require_once __DIR__ . 'db.php';
session_start();
requireAuthenticatedSession(true);
requireMethod('POST');

$destino = trim((string)($_SESSION['usuario']['email'] ?? ''));
$asuntoRaw = trim((string)($_POST['asunto'] ?? 'Cotizacion / Resumen de pedido WARNMEX'));
$contenidoHtml = (string)($_POST['contenidoHtml'] ?? '');

if (!filter_var($destino, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success' => false, 'mensaje' => 'No hay un correo valido en la sesion.'], 422);
}

if ($contenidoHtml === '') {
    jsonResponse(['success' => false, 'mensaje' => 'No hay contenido para enviar.'], 422);
}

// Sanitizacion basica del contenido recibido desde el modal.
$contenidoHtml = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $contenidoHtml) ?? '';
$contenidoHtml = preg_replace('/\son\w+\s*=\s*"[^"]*"/i', '', $contenidoHtml) ?? '';
$contenidoHtml = preg_replace('/\son\w+\s*=\s*\'[^\']*\'/i', '', $contenidoHtml) ?? '';

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/precaucion/php'))), '/');
$publicBase = preg_replace('#/php$#', '', $scriptDir) ?: '/precaucion';
$baseUrl = $scheme . '://' . $host . $publicBase . '/';

$reemplazos = [
    "Membrete1.jpg" => $baseUrl . 'Membrete1.jpg',
    "Logo.png" => $baseUrl . 'Logo.png',
    "url('Membrete1.jpg')" => "url('" . $baseUrl . "Membrete1.jpg')",
];

$contenidoHtml = str_replace(array_keys($reemplazos), array_values($reemplazos), $contenidoHtml);

$asunto = '=?UTF-8?B?' . base64_encode($asuntoRaw) . '?=';
$nombreUsuario = htmlspecialchars((string)($_SESSION['usuario']['nombre'] ?? 'Cliente'), ENT_QUOTES, 'UTF-8');

$cuerpo = '<!DOCTYPE html>'
    . '<html lang="es"><head><meta charset="UTF-8"></head>'
    . '<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;">'
    . '<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0;">'
    . '<tr><td align="center">'
    . '<table width="760" cellpadding="0" cellspacing="0" style="background:#fff;border:1px solid #d9d9d9;border-radius:8px;overflow:hidden;">'
    . '<tr><td style="padding:16px 20px;background:#0f172a;color:#fff;">'
    . '<h2 style="margin:0;font-size:18px;">WARNMEX · Envio de cotizacion</h2>'
    . '<p style="margin:6px 0 0;font-size:12px;color:#cbd5e1;">Hola ' . $nombreUsuario . ', compartimos tu documento membretado.</p>'
    . '</td></tr>'
    . '<tr><td style="padding:18px;">' . $contenidoHtml . '</td></tr>'
    . '</table>'
    . '</td></tr>'
    . '</table>'
    . '</body></html>';

$headers = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: =?UTF-8?B?' . base64_encode('WARNMEX') . '?= <no-reply@warnmex.local>',
    'Reply-To: no-reply@warnmex.local',
    'X-Mailer: PHP/' . PHP_VERSION,
]);

$ok = mail($destino, $asunto, $cuerpo, $headers);

if (!$ok) {
    jsonResponse([
        'success' => false,
        'mensaje' => 'No se pudo enviar el correo. Verifica la configuracion SMTP de PHP/XAMPP.',
    ], 500);
}

jsonResponse([
    'success' => true,
    'mensaje' => 'Correo enviado correctamente.',
    'destino' => $destino,
]);
