<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'warnmex';
const DB_USER = 'root';
const DB_PASS = '';
const APP_SESSION_TIMEOUT_SECONDS = 900;

function envOrDefault(string $name, string $default): string
{
    $value = getenv($name);
    if ($value === false || trim($value) === '') {
        return $default;
    }
    return trim($value);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbName = envOrDefault('DB_NAME', DB_NAME);
    $dbPort = envOrDefault('DB_PORT', DB_PORT);
    $dbUser = envOrDefault('DB_USER', DB_USER);
    $dbPass = envOrDefault('DB_PASS', DB_PASS);

    $configuredHost = envOrDefault('DB_HOST', DB_HOST);
    $hosts = array_values(array_unique(array_filter([
        $configuredHost,
        '127.0.0.1',
        'localhost',
    ], static fn($h): bool => trim((string)$h) !== '')));

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
    ];

    $errors = [];
    $dbNameExists = false;

    // 1) Intenta conexion directa a la BD objetivo.
    foreach ($hosts as $host) {
        $dsn = 'mysql:host=' . $host . ';port=' . $dbPort . ';dbname=' . $dbName . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
            return $pdo;
        } catch (PDOException $e) {
            $errors[] = $host . ': ' . $e->getMessage();
        }
    }

    // 2) Si falla, intenta sin dbname para distinguir entre "MySQL caído" y "BD faltante".
    foreach ($hosts as $host) {
        $dsnNoDb = 'mysql:host=' . $host . ';port=' . $dbPort . ';charset=utf8mb4';
        try {
            $probePdo = new PDO($dsnNoDb, $dbUser, $dbPass, $options);
            $check = $probePdo->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ? LIMIT 1');
            $check->execute([$dbName]);
            $dbNameExists = (bool)$check->fetchColumn();
            break;
        } catch (PDOException $e) {
            $errors[] = $host . ' (sin DB): ' . $e->getMessage();
        }
    }

    if (!$dbNameExists) {
        throw new RuntimeException(
            'Conexion a MySQL posible, pero la base de datos "' . $dbName . '" no existe. '
            . 'Importa sql/schema.sql o cambia DB_NAME. '
            . 'Intentos: ' . implode(' | ', $errors)
        );
    }

    throw new RuntimeException(
        'No se pudo conectar a MySQL. Verifica que MySQL este activo en XAMPP, que la base "'
        . $dbName
        . '" exista y que DB_HOST/DB_PORT/DB_USER/DB_PASS sean correctos. '
        . 'Intentos: ' . implode(' | ', $errors)
    );
}

function jsonResponse(array $payload, int $statusCode = 200): never
{
    if (ob_get_level() > 0) { ob_end_clean(); }
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'none'");
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function requireMethod(string $method): void
{
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== strtoupper($method)) {
        jsonResponse(['success' => false, 'mensaje' => 'Metodo no permitido'], 405);
    }
}

function sessionIsActive(bool $renew = true): bool
{
    if (!isset($_SESSION['usuario'])) {
        return false;
    }

    $lastActivity = (int)($_SESSION['ultima_actividad'] ?? 0);
    $now = time();
    if ($lastActivity > 0 && ($now - $lastActivity) > APP_SESSION_TIMEOUT_SECONDS) {
        $_SESSION = [];
        session_destroy();
        return false;
    }

    if ($renew) {
        $_SESSION['ultima_actividad'] = $now;
    }

    return true;
}

function requireAuthenticatedSession(bool $renew = true): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!sessionIsActive($renew)) {
        jsonResponse([
            'success' => false,
            'sesion_activa' => false,
            'expirada_inactividad' => true,
            'mensaje' => 'Sesion expirada por inactividad. Inicia sesion nuevamente.'
        ], 401);
    }
}
