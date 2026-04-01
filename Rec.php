<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function getFallbackAlertas(): array
{
    return [
        [
            'id' => 9001,
            'tipo' => 'mantenimiento',
            'descripcion' => 'Mantenimiento programado de extintor PQS 6kg en planta principal',
            'fecha_vencimiento' => date('Y-m-d', strtotime('+10 days')),
        ],
        [
            'id' => 9003,
            'tipo' => 'visto_bueno',
            'descripcion' => 'Visto bueno vencido para cliente principal',
            'fecha_vencimiento' => date('Y-m-d', strtotime('-1 day')),
        ],
        [
            'id' => 9004,
            'tipo' => 'visto_bueno',
            'descripcion' => 'Visto bueno por vencer en 15 dias',
            'fecha_vencimiento' => date('Y-m-d', strtotime('+15 days')),
        ],
    ];
}

function getFallbackMantenimientos(): array
{
    return [
        [
            'id' => 9001,
            'extintor_id' => 9001,
            'producto' => 'Extintor PQS 6kg',
            'fecha_programada' => date('Y-m-d', strtotime('+10 days')),
            'estado' => 'pendiente',
        ],
        [
            'id' => 9002,
            'extintor_id' => 9002,
            'producto' => 'Extintor CO2 5lb',
            'fecha_programada' => date('Y-m-d', strtotime('+5 days')),
            'estado' => 'pospuesto',
        ],
        [
            'id' => 9003,
            'extintor_id' => 9003,
            'producto' => 'Extintor Agua Presurizada 10L',
            'fecha_programada' => date('Y-m-d', strtotime('-3 days')),
            'estado' => 'vencido',
        ],
    ];
}

function getFallbackElementos(): array
{
    return [
        [
            'id' => 9001,
            'tipo' => 'mantenimiento',
            'descripcion' => 'Mantenimiento programado de extintor PQS 6kg en planta principal',
            'fecha_vencimiento' => date('Y-m-d', strtotime('+10 days')),
            'estado' => 'Activo',
        ],
        [
            'id' => 9003,
            'tipo' => 'visto_bueno',
            'descripcion' => 'Visto bueno vencido para cliente principal',
            'fecha_vencimiento' => date('Y-m-d', strtotime('-1 day')),
            'estado' => 'Vencido',
        ],
        [
            'id' => 9004,
            'tipo' => 'visto_bueno',
            'descripcion' => 'Visto bueno por vencer en 15 dias',
            'fecha_vencimiento' => date('Y-m-d', strtotime('+15 days')),
            'estado' => 'Activo',
        ],
    ];
}

function getAlertas(): array
{
    try {
        $rows = db()->query('SELECT a.id, cta.clave AS tipo, a.descripcion, a.fecha_vencimiento
                             FROM alertas a
                             INNER JOIN tipo_alerta cta ON cta.id = a.tipo_alerta_id
                             INNER JOIN estado_alerta cea ON cea.id = a.estado_alerta_id
                             WHERE cea.clave IN ("activa", "vencida", "pospuesta")
                             ORDER BY a.fecha_vencimiento ASC')->fetchAll();
        return $rows ?: getFallbackAlertas();
    } catch (Throwable $e) {
        return getFallbackAlertas();
    }
}

function getMantenimientos(): array
{
    try {
        $rows = db()->query('SELECT m.id, m.extintor_id, p.NombreProducto AS producto, m.fecha_programada, cem.clave AS estado
                             FROM mantenimientos m
                             INNER JOIN Producto p ON p.IDProducto = m.extintor_id
                             INNER JOIN estado_mantenimiento cem ON cem.id = m.estado_mantenimiento_id
                             WHERE cem.clave IN ("pendiente", "pospuesto", "vencido")
                             ORDER BY m.fecha_programada ASC')->fetchAll();
        return $rows ?: getFallbackMantenimientos();
    } catch (Throwable $e) {
        return getFallbackMantenimientos();
    }
}

function getElementosProximos(): array
{
    try {
        $rows = db()->query('SELECT a.id, cta.clave AS tipo, a.descripcion, a.fecha_vencimiento,
                             CASE
                                 WHEN cea.clave = "atendida" THEN "Revisado"
                                 WHEN a.fecha_vencimiento < CURDATE() AND cea.clave <> "atendida" THEN "Vencido"
                                 ELSE "Activo"
                             END AS estado
                             FROM alertas a
                             INNER JOIN tipo_alerta cta ON cta.id = a.tipo_alerta_id
                             INNER JOIN estado_alerta cea ON cea.id = a.estado_alerta_id
                             ORDER BY a.fecha_vencimiento ASC')->fetchAll();
        return $rows ?: getFallbackElementos();
    } catch (Throwable $e) {
        return getFallbackElementos();
    }
}

$pdo = db();

if (isset($_GET['listar_alertas'])) {
    jsonResponse(['success' => true, 'alertas' => getAlertas()]);
}

if (isset($_GET['listar_mantenimientos'])) {
    jsonResponse(['success' => true, 'mantenimientos' => getMantenimientos()]);
}

if (isset($_GET['listar_elementos'])) {
    jsonResponse(['success' => true, 'elementos' => getElementosProximos()]);
}

if (isset($_GET['get_alerta'])) {
    $id = (int)$_GET['get_alerta'];
    $stmt = $pdo->prepare('SELECT a.id, cta.clave AS tipo, a.descripcion, a.fecha_vencimiento, cea.clave AS estado
                           FROM alertas a
                           INNER JOIN tipo_alerta cta ON cta.id = a.tipo_alerta_id
                           INNER JOIN estado_alerta cea ON cea.id = a.estado_alerta_id
                           WHERE a.id = ?
                           LIMIT 1');
    $stmt->execute([$id]);
    $a = $stmt->fetch();
    if (!$a) {
        foreach (getFallbackAlertas() as $fallback) {
            if ((int)$fallback['id'] === $id) {
                jsonResponse($fallback);
            }
        }
        jsonResponse(['success' => false, 'mensaje' => 'Alerta no encontrada'], 404);
    }
    jsonResponse($a);
}

if (isset($_GET['marcar_leido'])) {
    $id = (int)$_GET['marcar_leido'];
    $stmt = $pdo->prepare('UPDATE alertas
                           SET leida = 1,
                               estado_alerta_id = (SELECT id FROM estado_alerta WHERE clave = "atendida" LIMIT 1)
                           WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

if (isset($_GET['posponer'])) {
    $id = (int)$_GET['posponer'];
    $stmt = $pdo->prepare('UPDATE alertas
                           SET estado_alerta_id = (SELECT id FROM estado_alerta WHERE clave = "pospuesta" LIMIT 1),
                               pospuesta_hasta = DATE_ADD(CURDATE(), INTERVAL 7 DAY),
                               fecha_vencimiento = DATE_ADD(fecha_vencimiento, INTERVAL 7 DAY)
                           WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

if (isset($_GET['confirmar_mant'])) {
    $id = (int)$_GET['confirmar_mant'];
    $stmt = $pdo->prepare('UPDATE mantenimientos
                           SET estado_mantenimiento_id = (SELECT id FROM estado_mantenimiento WHERE clave = "confirmado" LIMIT 1),
                               fecha_realizada = CURDATE()
                           WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

if (isset($_GET['posponer_mant'])) {
    $id = (int)$_GET['posponer_mant'];
    $stmt = $pdo->prepare('UPDATE mantenimientos
                           SET estado_mantenimiento_id = (SELECT id FROM estado_mantenimiento WHERE clave = "pospuesto" LIMIT 1),
                               fecha_programada = DATE_ADD(fecha_programada, INTERVAL 7 DAY)
                           WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

if (isset($_GET['marcar_revisado'])) {
    $id = (int)$_GET['marcar_revisado'];
    $stmt = $pdo->prepare('UPDATE alertas
                           SET estado_alerta_id = (SELECT id FROM estado_alerta WHERE clave = "atendida" LIMIT 1),
                               leida = 1
                           WHERE id = ?');
    $stmt->execute([$id]);
    jsonResponse(['success' => true]);
}

if (isset($_GET['check_alertas'])) {
    $stmt = $pdo->query('SELECT a.id, cta.clave AS tipo
                         FROM alertas a
                         INNER JOIN tipo_alerta cta ON cta.id = a.tipo_alerta_id
                         INNER JOIN estado_alerta cea ON cea.id = a.estado_alerta_id
                         WHERE a.leida = 0 AND cea.clave IN ("activa", "vencida")
                         ORDER BY a.fecha_vencimiento ASC
                         LIMIT 1');
    $row = $stmt->fetch();
    if ($row) {
        jsonResponse(['nuevas' => 1, 'id' => (int)$row['id'], 'tipo' => $row['tipo']]);
    }
    jsonResponse(['nuevas' => 0]);
}

jsonResponse(['success' => false, 'mensaje' => 'Solicitud no valida'], 400);
