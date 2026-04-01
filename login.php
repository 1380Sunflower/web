<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('html_errors', '0');
ini_set('log_errors', '1');

register_shutdown_function(static function (): void {
    $error = error_get_last();
    if (!$error) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR];
    if (!in_array((int)$error['type'], $fatalTypes, true)) {
        return;
    }

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
    }

    if (ob_get_length() > 0) {
        ob_clean();
    }

    echo json_encode([
        'success' => false,
        'mensaje' => 'Error interno del servidor durante el inicio de sesion',
    ], JSON_UNESCAPED_UNICODE);
});

sendNoCacheHeaders();

require_once __DIR__ . '/db.php';

const SESSION_TIMEOUT_SECONDS = 900;
const MAX_LOGIN_ATTEMPTS = 3;
const LOGIN_LOCK_MINUTES = 15;

// ¡IMPORTANTE! Llama primero a configureSessionCookie y luego a session_start
configureSessionCookie();
session_start();
sendNoCacheHeaders();

$accion = (string)($_POST['accion'] ?? '');

if ($accion === 'verificar_sesion') {
    $activa = isSessionActive(false);
    jsonResponse([
        'success' => true,
        'sesion_activa' => $activa,
        'usuario' => $activa ? $_SESSION['usuario'] : null,
        'expirada_inactividad' => !$activa,
    ]);
}

if ($accion === 'renovar_actividad') {
    $activa = isSessionActive(true);
    jsonResponse([
        'success' => true,
        'sesion_activa' => $activa,
    ]);
}

if ($accion === 'logout') {
    $_SESSION = [];
    session_destroy();
    jsonResponse(['success' => true, 'mensaje' => 'Sesion cerrada']);
}

if ($accion !== 'login') {
    jsonResponse(['success' => false, 'mensaje' => 'Accion no valida'], 400);
}

$email = trim((string)($_POST['email'] ?? ''));
$contrasena = (string)($_POST['contrasena'] ?? '');
$emailNormalizado = normalizeEmail($email);
$ipCliente = getClientIp();

if ($email === '' || $contrasena === '') {
    jsonResponse(['success' => false, 'mensaje' => 'Correo y contrasena son obligatorios'], 422);
}

try {
    $pdo = db();

    $bloqueo = getLockStatus($pdo, $emailNormalizado, $ipCliente);
    if ($bloqueo['locked']) {
        jsonResponse([
            'success' => false,
            'mensaje' => 'Acceso bloqueado temporalmente por 3 intentos fallidos. Intenta nuevamente mas tarde.',
            'intentar_despues' => $bloqueo['blocked_until'],
        ], 423);
    }

    $stmt = $pdo->prepare('SELECT u.id,
                                  COALESCE(e.Nombre, "") AS empresa,
                                  u.nombre,
                                  u.apellido_paterno,
                                  u.apellido_materno,
                                  u.email,
                                  ctu.clave AS tipo_usuario,
                                  cec.clave AS estado,
                                  u.contrasena_hash
                           FROM usuarios u
                           LEFT JOIN Empresa e ON e.IDEmpresa = u.IDEmpresa
                           INNER JOIN tipo_usuario ctu ON ctu.id = u.tipo_usuario_id
                           INNER JOIN estado_cuenta cec ON cec.id = u.estado_cuenta_id
                           WHERE LOWER(u.email) = ?
                           LIMIT 1');
    $stmt->execute([$emailNormalizado]);
    $usuario = $stmt->fetch();

    $credencialesValidas = false;
    if ($usuario) {
        $credencialesValidas = verifyPasswordCompat($contrasena, (string)$usuario['contrasena_hash']);
        if ($credencialesValidas && isLegacyPlainPassword((string)$usuario['contrasena_hash'])) {
            migrateLegacyPasswordHash($pdo, (int)$usuario['id'], $contrasena);
        }
    }

    if (!$usuario || !$credencialesValidas) {
        $intentos = registerFailedAttempt($pdo, $emailNormalizado, $ipCliente);

        if ($intentos >= MAX_LOGIN_ATTEMPTS) {
            jsonResponse([
                'success' => false,
                'mensaje' => 'Cuenta bloqueada temporalmente por 3 intentos fallidos. Intenta de nuevo en 15 minutos.',
            ], 423);
        }

        jsonResponse(['success' => false, 'mensaje' => 'Credenciales incorrectas'], 401);
    }

    clearFailedAttempts($pdo, $emailNormalizado, $ipCliente);

    if ($usuario['estado'] !== 'activa') {
        jsonResponse(['success' => false, 'mensaje' => 'La cuenta no esta activa'], 403);
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id' => (int)$usuario['id'],
        'empresa' => $usuario['empresa'],
        'nombre' => trim($usuario['nombre'] . ' ' . $usuario['apellido_paterno'] . ' ' . $usuario['apellido_materno']),
        'email' => $usuario['email'],
        'tipo_usuario' => $usuario['tipo_usuario'],
    ];
    $_SESSION['ultima_actividad'] = time();

    jsonResponse([
        'success' => true,
        'mensaje' => 'Inicio de sesion exitoso',
        'usuario' => $_SESSION['usuario'],
        'redirect' => $usuario['tipo_usuario'] === 'A' ? 'indexA.html' : 'indexES.html',
    ]);
} catch (Throwable $e) {
    jsonResponse(['success' => false, 'mensaje' => 'Error al iniciar sesion', 'error' => $e->getMessage()], 500);
}

function configureSessionCookie(): void
{
    // Para máxima compatibilidad en hosting compartido, no forzar 'secure' ni 'samesite=strict'.
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function normalizeEmail(string $email): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($email, 'UTF-8');
    }
    return strtolower($email);
}

function verifyPasswordCompat(string $plainPassword, string $storedHash): bool
{
    if ($storedHash === '') {
        return false;
    }

    if (password_get_info($storedHash)['algo'] !== null) {
        return password_verify($plainPassword, $storedHash);
    }

    return hash_equals($storedHash, $plainPassword);
}

function isLegacyPlainPassword(string $storedHash): bool
{
    return password_get_info($storedHash)['algo'] === null;
}

function migrateLegacyPasswordHash(PDO $pdo, int $userId, string $plainPassword): void
{
    try {
        $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE usuarios SET contrasena_hash = ? WHERE id = ? LIMIT 1');
        $stmt->execute([$newHash, $userId]);
    } catch (Throwable $e) {
        // Si falla la migracion, no bloqueamos el login exitoso.
    }
}

function sendNoCacheHeaders(): void
{
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

function isSessionActive(bool $renew): bool
{
    if (!isset($_SESSION['usuario'])) {
        return false;
    }

    $lastActivity = (int)($_SESSION['ultima_actividad'] ?? 0);
    $now = time();
    if ($lastActivity > 0 && ($now - $lastActivity) > SESSION_TIMEOUT_SECONDS) {
        $_SESSION = [];
        session_destroy();
        return false;
    }

    if ($renew) {
        $_SESSION['ultima_actividad'] = $now;
    }

    return true;
}

function getClientIp(): string
{
    return (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function getLockStatus(PDO $pdo, string $email, string $ip): array
{
    try {
        ensureAttemptsTable($pdo);
        $stmt = $pdo->prepare('SELECT intentos, bloqueado_hasta
                               FROM login_intentos
                               WHERE email = ? AND ip_address = ?
                               LIMIT 1');
        $stmt->execute([$email, $ip]);
        $row = $stmt->fetch();

        if (!$row) {
            return ['locked' => false, 'blocked_until' => null];
        }

        $blockedUntil = $row['bloqueado_hasta'];
        if ($blockedUntil !== null && strtotime((string)$blockedUntil) > time()) {
            return ['locked' => true, 'blocked_until' => $blockedUntil];
        }

        if ($blockedUntil !== null && strtotime((string)$blockedUntil) <= time()) {
            clearFailedAttempts($pdo, $email, $ip);
        }
    } catch (Throwable $e) {
        return ['locked' => false, 'blocked_until' => null];
    }

    return ['locked' => false, 'blocked_until' => null];
}

function registerFailedAttempt(PDO $pdo, string $email, string $ip): int
{
    try {
        ensureAttemptsTable($pdo);

        $stmt = $pdo->prepare('SELECT id, intentos, bloqueado_hasta
                               FROM login_intentos
                               WHERE email = ? AND ip_address = ?
                               LIMIT 1');
        $stmt->execute([$email, $ip]);
        $current = $stmt->fetch();

        $attempts = (int)($current['intentos'] ?? 0) + 1;
        $blockedUntil = null;
        if ($attempts >= MAX_LOGIN_ATTEMPTS) {
            $blockedUntil = date('Y-m-d H:i:s', time() + (LOGIN_LOCK_MINUTES * 60));
        }

        if ($current) {
            $up = $pdo->prepare('UPDATE login_intentos
                                 SET intentos = ?,
                                     bloqueado_hasta = ?,
                                     ultimo_intento = NOW()
                                 WHERE id = ?');
            $up->execute([$attempts, $blockedUntil, $current['id']]);
        } else {
            $ins = $pdo->prepare('INSERT INTO login_intentos (email, ip_address, intentos, bloqueado_hasta)
                                  VALUES (?, ?, ?, ?)');
            $ins->execute([$email, $ip, $attempts, $blockedUntil]);
        }

        return $attempts;
    } catch (Throwable $e) {
        return 1;
    }
}

function clearFailedAttempts(PDO $pdo, string $email, string $ip): void
{
    try {
        ensureAttemptsTable($pdo);
        $stmt = $pdo->prepare('DELETE FROM login_intentos WHERE email = ? AND ip_address = ?');
        $stmt->execute([$email, $ip]);
    } catch (Throwable $e) {
    }
}

function ensureAttemptsTable(PDO $pdo): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $pdo->exec('CREATE TABLE IF NOT EXISTS login_intentos (
        id INT(10) NOT NULL AUTO_INCREMENT,
        email VARCHAR(120) NOT NULL,
        ip_address VARCHAR(45) NOT NULL,
        intentos INT NOT NULL DEFAULT 0,
        bloqueado_hasta DATETIME NULL,
        ultimo_intento TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uniq_email_ip (email, ip_address)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $initialized = true;
}
