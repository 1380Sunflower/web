<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function getReporteParaExportar(PDO $pdo, int $informeId): ?array
{
    $cot = $pdo->prepare('SELECT c.IDCotizacion AS id,
                                 c.fecha_cotizacion,
                                 COALESCE(e.Nombre, "N/A") AS empresa,
                                 eco.clave AS estado,
                                 (
                                     SELECT COALESCE(SUM(d2.cantidad * d2.precio_unitario), 0)
                                     FROM cotizaciondetalle d2
                                     WHERE d2.IDCotizacion = c.IDCotizacion
                                 ) AS total
                          FROM cotizacion c
                          LEFT JOIN Empresa e ON e.IDEmpresa = c.IDEmpresa
                          INNER JOIN estado_cotizacion eco ON eco.id = c.estado_cotizacion_id
                          WHERE c.IDCotizacion = ?
                          LIMIT 1');
    $cot->execute([$informeId]);
    $cotRow = $cot->fetch();
    if ($cotRow) {
        $det = $pdo->prepare('SELECT p.NombreProducto AS producto,
                                     d.cantidad,
                                     d.precio_unitario,
                                     (d.cantidad * d.precio_unitario) AS subtotal
                              FROM cotizaciondetalle d
                              INNER JOIN Producto p ON p.IDProducto = d.IDProducto
                              WHERE d.IDCotizacion = ?');
        $det->execute([$informeId]);

        return [
            'tipo' => 'cotizacion',
            'cabecera' => $cotRow,
            'detalles' => $det->fetchAll(),
        ];
    }

    $cap = $pdo->prepare('SELECT cs.id,
                                 c.empresa,
                                 CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) AS cliente,
                                 c.email,
                                 c.telefono,
                                 tc.nombre AS titulo,
                                 cs.fecha,
                                 ec.clave AS estado,
                                 cs.fecha_solicitud,
                                 COALESCE(cs.observaciones, "") AS observaciones
                          FROM capacitaciones_solicitud cs
                          INNER JOIN contacto_solicitante c ON c.id = cs.contacto_id
                          INNER JOIN tipo_capacitacion tc ON tc.id = cs.tipo_capacitacion_id
                          INNER JOIN estado_capacitacion ec ON ec.id = cs.estado_capacitacion_id
                          WHERE cs.id = ?
                          LIMIT 1');
    $cap->execute([$informeId]);
    $capRow = $cap->fetch();
    if ($capRow) {
        return [
            'tipo' => 'capacitacion',
            'cabecera' => $capRow,
            'detalles' => [],
        ];
    }

    $serv = $pdo->prepare('SELECT s.id,
                                  CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) AS cliente,
                                  s.fecha_solicitud,
                                  ts.nombre AS tipo,
                                  es.clave AS estado,
                                  s.fecha_finalizacion,
                                  COALESCE(s.observaciones, "") AS observaciones
                           FROM servicios_solicitud s
                           INNER JOIN contacto_solicitante c ON c.id = s.contacto_id
                           INNER JOIN tipo_servicio ts ON ts.id = s.tipo_servicio_id
                           INNER JOIN estado_servicio es ON es.id = s.estado_servicio_id
                           WHERE s.id = ?
                           LIMIT 1');
    $serv->execute([$informeId]);
    $servRow = $serv->fetch();
    if ($servRow) {
        return [
            'tipo' => 'servicio',
            'cabecera' => $servRow,
            'detalles' => [],
        ];
    }

    return null;
}

function formatCurrencyValue(mixed $value): string
{
    if (!is_numeric($value)) {
        return (string)$value;
    }

    return '$' . number_format((float)$value, 2, '.', ',');
}

function formatExportValue(string $field, mixed $value): string
{
    $fieldLower = strtolower($field);
    $moneyTokens = ['total', 'subtotal', 'precio', 'monto', 'importe', 'costo', 'valor'];
    foreach ($moneyTokens as $token) {
        if (str_contains($fieldLower, $token)) {
            return formatCurrencyValue($value);
        }
    }

    if (in_array($fieldLower, ['total', 'precio_unitario', 'subtotal'], true)) {
        return formatCurrencyValue($value);
    }

    $text = (string)$value;
    if (preg_match('/^Total:\s*([-+]?[0-9]+(?:\.[0-9]+)?)$/i', $text, $matches) === 1) {
        return 'Total: ' . formatCurrencyValue($matches[1]);
    }

    return $text;
}

function exportarReporteCsv(array $reporte, int $informeId): void
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="informe_' . $informeId . '.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Tipo de reporte', $reporte['tipo']]);
    fputcsv($out, []);
    fputcsv($out, ['Campo', 'Valor']);

    foreach ($reporte['cabecera'] as $campo => $valor) {
        fputcsv($out, [(string)$campo, formatExportValue((string)$campo, $valor)]);
    }

    if (!empty($reporte['detalles'])) {
        fputcsv($out, []);
        fputcsv($out, ['Detalle']);
        $first = $reporte['detalles'][0];
        fputcsv($out, array_keys($first));
        foreach ($reporte['detalles'] as $row) {
            $formatted = [];
            foreach ($row as $campo => $valor) {
                $formatted[] = formatExportValue((string)$campo, $valor);
            }
            fputcsv($out, $formatted);
        }
    }

    fclose($out);
    exit;
}

function pdfEscape(string $text): string
{
    $escaped = str_replace('\\', '\\\\', $text);
    $escaped = str_replace('(', '\\(', $escaped);
    return str_replace(')', '\\)', $escaped);
}

function outputSimplePdf(string $filename, array $lines): void
{
    // --- Membrete (hoja membretada de fondo) ---
    $imgPath = __DIR__ . 'Membrete1.jpg';
    $imgData = (file_exists($imgPath) && is_readable($imgPath)) ? file_get_contents($imgPath) : false;

    $imgW  = 595;
    $imgH  = 842;
    $imgCS = '/DeviceRGB';

    if ($imgData !== false && strlen($imgData) > 10) {
        // Parsear dimensiones y componentes del JPEG (marcador SOF)
        $len = strlen($imgData);
        $i = 0;
        while ($i < $len - 1) {
            if (ord($imgData[$i]) !== 0xFF) { $i++; continue; }
            $marker = ord($imgData[$i + 1]);
            if ($marker === 0xFF)                                              { $i++;     continue; }
            if ($marker === 0xD8)                                              { $i += 2;  continue; }
            if ($marker === 0xD9 || ($marker >= 0xD0 && $marker <= 0xD7))     break;
            if ($i + 3 >= $len) break;
            $segLen = (ord($imgData[$i + 2]) << 8) | ord($imgData[$i + 3]);
            if ($marker >= 0xC0 && $marker <= 0xCF && !in_array($marker, [0xC4, 0xC8, 0xCC], true)) {
                if ($i + 9 < $len) {
                    $imgH  = (ord($imgData[$i + 5]) << 8) | ord($imgData[$i + 6]);
                    $imgW  = (ord($imgData[$i + 7]) << 8) | ord($imgData[$i + 8]);
                    $nComp = ord($imgData[$i + 9]);
                    $imgCS = match ($nComp) { 1 => '/DeviceGray', 4 => '/DeviceCMYK', default => '/DeviceRGB' };
                }
                break;
            }
            $i += 2 + $segLen;
        }
    }

    // --- Líneas de texto ---
    $safeLines = array_values(array_filter(array_map(static function ($line) {
        return trim((string)$line);
    }, $lines), static fn($line) => $line !== ''));

    if (!$safeLines) {
        $safeLines = ['Sin datos para exportar.'];
    }

    // --- Stream de contenido: imagen de fondo + texto encima ---
    $content = '';
    if ($imgData !== false) {
        $content .= "q\n595 0 0 842 0 0 cm\n/Im1 Do\nQ\n";
    }
    // Texto empieza en y=740 para no tapar la cabecera del membrete
    $content .= "BT\n/F1 10 Tf\n50 740 Td\n";
    $first = true;
    foreach ($safeLines as $line) {
        $line = mb_substr($line, 0, 140);
        if ($first) {
            $content .= '(' . pdfEscape($line) . ") Tj\n";
            $first = false;
        } else {
            $content .= "0 -14 Td\n(" . pdfEscape($line) . ") Tj\n";
        }
    }
    $content .= "ET\n";

    // --- Construir objetos PDF ---
    if ($imgData !== false) {
        $imgLen        = strlen($imgData);
        $pageResources = "<< /Font << /F1 4 0 R >> /XObject << /Im1 6 0 R >> >>";
        $obj6          = "6 0 obj << /Type /XObject /Subtype /Image /Width {$imgW} /Height {$imgH}"
                       . " /ColorSpace {$imgCS} /BitsPerComponent 8 /Filter /DCTDecode /Length {$imgLen}"
                       . " >> stream\n" . $imgData . "\nendstream endobj\n";
        $totalObjs     = 6;
    } else {
        $pageResources = "<< /Font << /F1 4 0 R >> >>";
        $obj6          = '';
        $totalObjs     = 5;
    }

    $obj1 = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
    $obj2 = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n";
    $obj3 = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842]"
          . " /Resources {$pageResources} /Contents 5 0 R >> endobj\n";
    $obj4 = "4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n";
    $obj5 = "5 0 obj << /Length " . strlen($content) . " >> stream\n" . $content . "endstream endobj\n";

    $pdf     = "%PDF-1.4\n";
    $offsets = [0];               // offsets[0] = free object (no usado)

    $offsets[1] = strlen($pdf);   $pdf .= $obj1;
    $offsets[2] = strlen($pdf);   $pdf .= $obj2;
    $offsets[3] = strlen($pdf);   $pdf .= $obj3;
    $offsets[4] = strlen($pdf);   $pdf .= $obj4;
    $offsets[5] = strlen($pdf);   $pdf .= $obj5;

    if ($obj6 !== '') {
        $offsets[6] = strlen($pdf); $pdf .= $obj6;
    }

    $xrefOffset = strlen($pdf);
    $pdf .= "xref\n0 " . ($totalObjs + 1) . "\n";
    $pdf .= "0000000000 65535 f \n";
    for ($i = 1; $i <= $totalObjs; $i++) {
        $pdf .= sprintf('%010d 00000 n ' . "\n", $offsets[$i]);
    }
    $pdf .= "trailer << /Size " . ($totalObjs + 1) . " /Root 1 0 R >>\n";
    $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

    if (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $pdf;
    exit;
}

function exportarReportePdf(array $reporte, int $informeId): void
{
    $lines = [
        'Reporte WARNMEX',
        'Informe ID: ' . $informeId,
        'Tipo: ' . ($reporte['tipo'] ?? 'N/A'),
        str_repeat('-', 40),
    ];

    foreach (($reporte['cabecera'] ?? []) as $campo => $valor) {
        $lines[] = strtoupper((string)$campo) . ': ' . formatExportValue((string)$campo, $valor);
    }

    if (!empty($reporte['detalles'])) {
        $lines[] = str_repeat('-', 40);
        $lines[] = 'DETALLES:';
        foreach ($reporte['detalles'] as $idx => $row) {
            $lines[] = 'Item ' . ($idx + 1);
            foreach ($row as $campo => $valor) {
                $lines[] = '  ' . strtoupper((string)$campo) . ': ' . formatExportValue((string)$campo, $valor);
            }
        }
    }

    outputSimplePdf('informe_' . $informeId . '.pdf', $lines);
}

function exportarServiciosPdf(array $rows): void
{
    $lines = [
        'Reporte de Servicios Solicitados',
        'Total registros: ' . count($rows),
        str_repeat('-', 40),
    ];

    foreach ($rows as $r) {
        $lines[] = 'ID ' . (string)$r['id'] . ' | ' . (string)$r['cliente'];
        $lines[] = 'Fecha: ' . (string)$r['fecha_solicitud'] . ' | Tipo: ' . (string)$r['tipo'] . ' | Estado: ' . (string)$r['estado'];
        $lines[] = 'Obs: ' . (string)($r['observaciones'] ?? '');
        $lines[] = str_repeat('-', 40);
    }

    outputSimplePdf('servicios.pdf', $lines);
}

function getServicios(): array
{
    try {
        $pdo = db();
        $sql = 'SELECT s.id,
                       CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) AS cliente,
                       s.fecha_solicitud,
                       ts.nombre AS tipo,
                       es.clave AS estado,
                       s.fecha_finalizacion,
                       s.observaciones
                FROM servicios_solicitud s
                INNER JOIN contacto_solicitante c ON c.id = s.contacto_id
                INNER JOIN tipo_servicio ts ON ts.id = s.tipo_servicio_id
                INNER JOIN estado_servicio es ON es.id = s.estado_servicio_id
                ORDER BY s.fecha_solicitud DESC
                LIMIT 200';
        return $pdo->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

$pdo = db();

if (isset($_GET['filter_servicios'])) {
    $filters = readJsonBody();
    $sql = 'SELECT s.id,
                   CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) AS cliente,
                   s.fecha_solicitud,
                   ts.nombre AS tipo,
                   es.clave AS estado,
                   COALESCE((SELECT CONCAT(u.nombre, " ", u.apellido_paterno) FROM usuarios u WHERE u.id = s.responsable), "N/A") AS responsable,
                   s.fecha_finalizacion,
                   COALESCE(s.observaciones, "") AS observaciones
            FROM servicios_solicitud s
            INNER JOIN contacto_solicitante c ON c.id = s.contacto_id
            INNER JOIN tipo_servicio ts ON ts.id = s.tipo_servicio_id
            INNER JOIN estado_servicio es ON es.id = s.estado_servicio_id
            WHERE 1=1';
    $params = [];

    if (!empty($filters['fecha_inicio'])) {
        $sql .= ' AND DATE(s.fecha_solicitud) >= ?';
        $params[] = $filters['fecha_inicio'];
    }
    if (!empty($filters['fecha_fin'])) {
        $sql .= ' AND DATE(s.fecha_solicitud) <= ?';
        $params[] = $filters['fecha_fin'];
    }
    if (!empty($filters['estado'])) {
        $sql .= ' AND es.clave = ?';
        $params[] = $filters['estado'];
    }
    if (!empty($filters['tipo'])) {
        $sql .= ' AND ts.nombre LIKE ?';
        $params[] = '%' . $filters['tipo'] . '%';
    }
    if (!empty($filters['cliente'])) {
        $sql .= ' AND CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) LIKE ?';
        $params[] = '%' . $filters['cliente'] . '%';
    }

    $sql .= ' ORDER BY s.fecha_solicitud DESC LIMIT 300';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    jsonResponse($stmt->fetchAll());
}

if (isset($_GET['export_servicios'])) {
    $format = strtolower((string)$_GET['export_servicios']);

    // Leer filtros del body JSON si vienen por POST, si no, consulta completa
    $filters = readJsonBody();

    $sql = 'SELECT s.id,
                   CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) AS cliente,
                   s.fecha_solicitud,
                   ts.nombre AS tipo,
                   es.clave AS estado,
                   s.fecha_finalizacion,
                   COALESCE(s.observaciones, "") AS observaciones
            FROM servicios_solicitud s
            INNER JOIN contacto_solicitante c ON c.id = s.contacto_id
            INNER JOIN tipo_servicio ts ON ts.id = s.tipo_servicio_id
            INNER JOIN estado_servicio es ON es.id = s.estado_servicio_id
            WHERE 1=1';
    $params = [];

    if (!empty($filters['fecha_inicio'])) {
        $sql .= ' AND DATE(s.fecha_solicitud) >= ?';
        $params[] = $filters['fecha_inicio'];
    }
    if (!empty($filters['fecha_fin'])) {
        $sql .= ' AND DATE(s.fecha_solicitud) <= ?';
        $params[] = $filters['fecha_fin'];
    }
    if (!empty($filters['estado'])) {
        $sql .= ' AND es.clave = ?';
        $params[] = $filters['estado'];
    }
    if (!empty($filters['tipo'])) {
        $sql .= ' AND ts.nombre LIKE ?';
        $params[] = '%' . $filters['tipo'] . '%';
    }
    if (!empty($filters['cliente'])) {
        $sql .= ' AND CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) LIKE ?';
        $params[] = '%' . $filters['cliente'] . '%';
    }

    $sql .= ' ORDER BY s.fecha_solicitud DESC LIMIT 1000';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    if ($format === 'excel') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="servicios.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Cliente', 'Fecha Solicitud', 'Tipo', 'Estado', 'Fecha Finalizacion', 'Observaciones']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'], $r['cliente'], $r['fecha_solicitud'], $r['tipo'], $r['estado'], $r['fecha_finalizacion'], $r['observaciones']]);
        }
        fclose($out);
        exit;
    }

    if ($format === 'pdf') {
        exportarServiciosPdf($rows);
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action'])) {
    $action = (string)$_POST['action'];
    $exportFormat = strtolower(trim((string)($_POST['export_format'] ?? '')));

    if ($action === 'ventas') {
        $fechaInicio = trim((string)($_POST['fecha_inicio'] ?? ''));
        $fechaFin = trim((string)($_POST['fecha_fin'] ?? ''));
        $productoId = (int)($_POST['producto_id'] ?? 0);

        if ($fechaInicio === '' || $fechaFin === '') {
            jsonResponse(['success' => false, 'mensaje' => 'Fecha inicio y fin son obligatorias'], 422);
        }
        $yesterday = (new DateTimeImmutable('yesterday'))->format('Y-m-d');
        if ($fechaInicio > $yesterday || $fechaFin > $yesterday) {
            jsonResponse(['success' => false, 'mensaje' => 'Las fechas del reporte de ventas no pueden ser posteriores a ayer (' . $yesterday . ').'], 422);
        }
        if ($productoId < 0) {
            jsonResponse(['success' => false, 'mensaje' => 'El ID de producto no puede ser negativo'], 422);
        }

        $sql = 'SELECT c.IDCotizacion AS id_cotizacion,
                       c.fecha_cotizacion,
                       COALESCE(eco.clave, "generada") AS estado,
                       COALESCE(e.Nombre, "N/A") AS empresa,
                       d.IDProducto AS id_producto,
                       p.NombreProducto AS producto,
                       d.cantidad,
                       d.precio_unitario,
                       (d.cantidad * d.precio_unitario) AS subtotal,
                       (
                           SELECT COALESCE(SUM(d2.cantidad * d2.precio_unitario), 0)
                           FROM cotizaciondetalle d2
                           WHERE d2.IDCotizacion = c.IDCotizacion
                       ) AS total
                FROM cotizacion c
                INNER JOIN cotizaciondetalle d ON d.IDCotizacion = c.IDCotizacion
                INNER JOIN Producto p ON p.IDProducto = d.IDProducto
                LEFT JOIN Empresa e ON e.IDEmpresa = c.IDEmpresa
                INNER JOIN estado_cotizacion eco ON eco.id = c.estado_cotizacion_id
                WHERE DATE(c.fecha_cotizacion) BETWEEN ? AND ?';
        $params = [$fechaInicio, $fechaFin];

        if ($productoId > 0) {
            $sql .= ' AND d.IDProducto = ?';
            $params[] = $productoId;
        }

        $sql .= ' ORDER BY c.fecha_cotizacion DESC LIMIT 500';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        if ($exportFormat === 'excel') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="ventas.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, array_keys($rows[0] ?? []));
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
            exit;
        }
        if ($exportFormat === 'pdf') {
            $lines = ['Reporte de Ventas', 'Total registros: ' . count($rows), str_repeat('-', 40)];
            foreach ($rows as $r) {
                $lines[] = 'ID: ' . $r['id_cotizacion'] . ' | ' . $r['producto'] . ' | ' . $r['cantidad'] . ' x $' . $r['precio_unitario'] . ' | Subtotal: $' . $r['subtotal'];
                $lines[] = 'Empresa: ' . $r['empresa'] . ' | Estado: ' . $r['estado'] . ' | Fecha: ' . $r['fecha_cotizacion'];
                $lines[] = str_repeat('-', 40);
            }
            outputSimplePdf('ventas.pdf', $lines);
        }

        jsonResponse([
            'success' => true,
            'reporte' => 'ventas',
            'total_registros' => count($rows),
            'rows' => $rows,
        ]);
    }

    if ($action === 'capacitaciones') {
        $fechaInicio = trim((string)($_POST['fecha_inicio'] ?? ''));
        $fechaFin = trim((string)($_POST['fecha_fin'] ?? ''));
        $capId = (int)($_POST['capacitacion_id'] ?? 0);

        if ($fechaInicio === '' || $fechaFin === '') {
            jsonResponse(['success' => false, 'mensaje' => 'Fecha inicio y fin son obligatorias'], 422);
        }
        $yesterday = (new DateTimeImmutable('yesterday'))->format('Y-m-d');
        if ($fechaFin > $yesterday) {
            jsonResponse(['success' => false, 'mensaje' => 'La fecha fin no puede ser posterior a ayer (' . $yesterday . ').'], 422);
        }
        if ($capId < 0) {
            jsonResponse(['success' => false, 'mensaje' => 'El ID de capacitacion no puede ser negativo'], 422);
        }

        $sql = 'SELECT cs.id,
                  c.empresa,
                  CONCAT(c.nombre, " ", c.apellido_paterno, " ", c.apellido_materno) AS cliente,
                  c.email,
                  c.telefono,
                  tc.nombre AS titulo,
                  cs.fecha,
                  ec.clave AS estado,
                  cs.fecha_solicitud
              FROM capacitaciones_solicitud cs
              INNER JOIN contacto_solicitante c ON c.id = cs.contacto_id
              INNER JOIN tipo_capacitacion tc ON tc.id = cs.tipo_capacitacion_id
              INNER JOIN estado_capacitacion ec ON ec.id = cs.estado_capacitacion_id
              WHERE DATE(cs.fecha_solicitud) BETWEEN ? AND ?';
        $params = [$fechaInicio, $fechaFin];

        if ($capId > 0) {
            $sql .= ' AND cs.id = ?';
            $params[] = $capId;
        }

        $sql .= ' ORDER BY cs.fecha_solicitud DESC LIMIT 500';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        if ($exportFormat === 'excel') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="capacitaciones.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, array_keys($rows[0] ?? []));
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
            exit;
        }
        if ($exportFormat === 'pdf') {
            $lines = ['Reporte de Capacitaciones', 'Total registros: ' . count($rows), str_repeat('-', 40)];
            foreach ($rows as $r) {
                $lines[] = 'ID: ' . $r['id'] . ' | ' . $r['cliente'] . ' | ' . $r['titulo'] . ' | Fecha: ' . $r['fecha'];
                $lines[] = 'Empresa: ' . $r['empresa'] . ' | Estado: ' . $r['estado'] . ' | Email: ' . $r['email'];
                $lines[] = str_repeat('-', 40);
            }
            outputSimplePdf('capacitaciones.pdf', $lines);
        }

        jsonResponse([
            'success' => true,
            'reporte' => 'capacitaciones',
            'total_registros' => count($rows),
            'rows' => $rows,
        ]);
    }

    if ($action === 'cliente') {
        $clienteId = (int)($_POST['cliente_id'] ?? 0);
        $fechaInicio = trim((string)($_POST['fecha_inicio'] ?? ''));
        $fechaFin = trim((string)($_POST['fecha_fin'] ?? ''));

        if ($clienteId <= 0 || $fechaInicio === '' || $fechaFin === '') {
            jsonResponse(['success' => false, 'mensaje' => 'Cliente (ID mayor a 0) y rango de fechas son obligatorios'], 422);
        }
        $yesterday = (new DateTimeImmutable('yesterday'))->format('Y-m-d');
        if ($fechaFin > $yesterday) {
            jsonResponse(['success' => false, 'mensaje' => 'La fecha fin no puede ser posterior a ayer (' . $yesterday . ').'], 422);
        }

        $serv = $pdo->prepare('SELECT "servicio" AS tipo_evento, s.id AS referencia_id, fecha_solicitud AS fecha_evento,
                           ts.nombre AS detalle,
                           es.clave AS estado
                       FROM servicios_solicitud s
                       INNER JOIN contacto_solicitante c ON c.id = s.contacto_id
                       INNER JOIN tipo_servicio ts ON ts.id = s.tipo_servicio_id
                       INNER JOIN estado_servicio es ON es.id = s.estado_servicio_id
                       WHERE c.id_usuario = ? AND DATE(s.fecha_solicitud) BETWEEN ? AND ?');
        $serv->execute([$clienteId, $fechaInicio, $fechaFin]);

        $cap = $pdo->prepare('SELECT "capacitacion" AS tipo_evento, cs.id AS referencia_id, fecha_solicitud AS fecha_evento,
                          tc.nombre AS detalle,
                          ec.clave AS estado
                      FROM capacitaciones_solicitud cs
                      INNER JOIN contacto_solicitante c ON c.id = cs.contacto_id
                      INNER JOIN tipo_capacitacion tc ON tc.id = cs.tipo_capacitacion_id
                      INNER JOIN estado_capacitacion ec ON ec.id = cs.estado_capacitacion_id
                      WHERE c.id_usuario = ? AND DATE(cs.fecha_solicitud) BETWEEN ? AND ?');
        $cap->execute([$clienteId, $fechaInicio, $fechaFin]);

        $cot = $pdo->prepare('SELECT "cotizacion" AS tipo_evento, IDCotizacion AS referencia_id, fecha_cotizacion AS fecha_evento,
                          CONCAT("Total: ", (
                              SELECT COALESCE(SUM(d.cantidad * d.precio_unitario), 0)
                              FROM cotizaciondetalle d
                              WHERE d.IDCotizacion = c.IDCotizacion
                          )) AS detalle,
                          eco.clave AS estado
                      FROM cotizacion c
                      INNER JOIN estado_cotizacion eco ON eco.id = c.estado_cotizacion_id
                      WHERE c.id_usuario = ? AND DATE(c.fecha_cotizacion) BETWEEN ? AND ?');
        $cot->execute([$clienteId, $fechaInicio, $fechaFin]);

        $rows = array_merge($serv->fetchAll(), $cap->fetchAll(), $cot->fetchAll());
        usort($rows, static function (array $a, array $b): int {
            return strcmp((string)$b['fecha_evento'], (string)$a['fecha_evento']);
        });

        if ($exportFormat === 'excel') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="actividad_cliente.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, array_keys($rows[0] ?? []));
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
            exit;
        }
        if ($exportFormat === 'pdf') {
            $lines = ['Actividad del Cliente', 'Total registros: ' . count($rows), str_repeat('-', 40)];
            foreach ($rows as $r) {
                $lines[] = strtoupper($r['tipo_evento']) . ' | ID: ' . $r['referencia_id'] . ' | ' . $r['detalle'] . ' | Estado: ' . $r['estado'] . ' | Fecha: ' . $r['fecha_evento'];
                $lines[] = str_repeat('-', 40);
            }
            outputSimplePdf('actividad_cliente.pdf', $lines);
        }

        jsonResponse([
            'success' => true,
            'reporte' => 'cliente',
            'cliente_id' => $clienteId,
            'total_registros' => count($rows),
            'rows' => $rows,
        ]);
    }

    if ($action === 'export') {
        $informeId = (int)($_POST['informe_id'] ?? 0);
        $formato = strtolower(trim((string)($_POST['formato'] ?? '')));

        if ($informeId <= 0) {
            jsonResponse(['success' => false, 'mensaje' => 'El ID del informe es obligatorio.'], 422);
        }

        if (!in_array($formato, ['excel', 'pdf'], true)) {
            jsonResponse(['success' => false, 'mensaje' => 'Formato no valido.'], 422);
        }

        $reporte = getReporteParaExportar($pdo, $informeId);
        if (!$reporte) {
            jsonResponse(['success' => false, 'mensaje' => 'No se encontro un informe con ese ID.'], 404);
        }

        if ($formato === 'pdf') {
            exportarReportePdf($reporte, $informeId);
        }

        exportarReporteCsv($reporte, $informeId);
    }

    jsonResponse(['success' => false, 'mensaje' => 'Accion no valida'], 400);
}

jsonResponse(['success' => false, 'mensaje' => 'Solicitud no valida'], 400);
