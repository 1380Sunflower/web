<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
session_start();
requireAuthenticatedSession(true);

requireMethod('POST');

$idEmpresa = (int)($_POST['IDEmpresa'] ?? 0);
$carritoRaw = (string)($_POST['carrito'] ?? '[]');
$carrito = json_decode($carritoRaw, true);

if (!is_array($carrito) || count($carrito) === 0) {
    jsonResponse(['success' => false, 'mensaje' => 'Datos de cotizacion invalidos'], 422);
}

$pdo = db();
$pdo->beginTransaction();

try {
    $idUsuario = $_SESSION['usuario']['id'] ?? null;

    // Resolver empresa asociada al usuario si no viene o no existe la enviada por frontend.
    if ($idUsuario !== null) {
        $stmtEmpresaUsuario = $pdo->prepare('SELECT IDEmpresa FROM usuarios WHERE id = ? LIMIT 1');
        $stmtEmpresaUsuario->execute([(int)$idUsuario]);
        $empresaUsuario = (int)($stmtEmpresaUsuario->fetchColumn() ?: 0);
    } else {
        $empresaUsuario = 0;
    }

    if ($idEmpresa > 0) {
        $stmtEmpresaExiste = $pdo->prepare('SELECT IDEmpresa FROM Empresa WHERE IDEmpresa = ? LIMIT 1');
        $stmtEmpresaExiste->execute([$idEmpresa]);
        $empresaValida = (int)($stmtEmpresaExiste->fetchColumn() ?: 0);
        if ($empresaValida <= 0) {
            $idEmpresa = $empresaUsuario;
        }
    } else {
        $idEmpresa = $empresaUsuario;
    }

    if ($idEmpresa <= 0) {
        throw new RuntimeException('No se encontro una empresa valida para registrar la cotizacion.');
    }

    $insertCot = $pdo->prepare('INSERT INTO cotizacion (IDEmpresa, id_usuario, estado_cotizacion_id)
                                VALUES (?, ?, (SELECT id FROM estado_cotizacion WHERE clave = "generada" LIMIT 1))');
    $insertCot->execute([$idEmpresa, $idUsuario]);
    $idCotizacion = (int)$pdo->lastInsertId();

    $insertDet = $pdo->prepare('INSERT INTO cotizaciondetalle (IDCotizacion, IDProducto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)');

    // Consolida productos repetidos para respetar la llave unica por cotizacion/producto.
    $resumen = [];

    foreach ($carrito as $item) {
        $idProdFrontend = (int)($item['id'] ?? 0);
        $nombreProducto = trim((string)($item['nombre'] ?? 'Producto sin nombre'));
        $tipoProducto = trim((string)($item['tipo'] ?? 'General'));
        $imagenProducto = trim((string)($item['imagen'] ?? ''));
        $cantidad = (int)($item['cantidad'] ?? 0);
        $precio = (float)($item['precio'] ?? 0);

        if ($cantidad <= 0 || $precio < 0) {
            continue;
        }

        // 1) Buscar/crear categoria
        $stmtCat = $pdo->prepare('SELECT IDCategoria FROM CategoriaProducto WHERE NombreCategoria = ? LIMIT 1');
        $stmtCat->execute([$tipoProducto]);
        $idCategoria = (int)($stmtCat->fetchColumn() ?: 0);

        if ($idCategoria <= 0) {
            $stmtInsCat = $pdo->prepare('INSERT INTO CategoriaProducto (NombreCategoria, Descripcion) VALUES (?, ?)');
            $stmtInsCat->execute([$tipoProducto, 'Categoria generada automaticamente desde cotizacion']);
            $idCategoria = (int)$pdo->lastInsertId();
        }

        // 2) Resolver IDProducto real de BD
        $idProd = 0;
        if ($idProdFrontend > 0) {
            $stmtProdId = $pdo->prepare('SELECT IDProducto FROM Producto WHERE IDProducto = ? LIMIT 1');
            $stmtProdId->execute([$idProdFrontend]);
            $idProd = (int)($stmtProdId->fetchColumn() ?: 0);
        }

        if ($idProd <= 0) {
            $stmtProdNombre = $pdo->prepare('SELECT IDProducto FROM Producto WHERE IDCategoria = ? AND NombreProducto = ? LIMIT 1');
            $stmtProdNombre->execute([$idCategoria, $nombreProducto]);
            $idProd = (int)($stmtProdNombre->fetchColumn() ?: 0);
        }

        if ($idProd <= 0) {
            $stmtInsProd = $pdo->prepare('INSERT INTO Producto (IDCategoria, NombreProducto, Descripcion, Cantidad, Precio, Imagen) VALUES (?, ?, ?, 0, ?, ?)');
            $stmtInsProd->execute([$idCategoria, $nombreProducto, 'Producto generado automaticamente desde cotizacion', $precio, $imagenProducto]);
            $idProd = (int)$pdo->lastInsertId();
        }

        if (!isset($resumen[$idProd])) {
            $resumen[$idProd] = ['cantidad' => 0, 'precio' => $precio];
        }
        $resumen[$idProd]['cantidad'] += $cantidad;
        $resumen[$idProd]['precio'] = $precio;
    }

    if (count($resumen) === 0) {
        throw new RuntimeException('No hay productos validos para guardar la cotizacion.');
    }

    foreach ($resumen as $idProd => $data) {
        $insertDet->execute([$idCotizacion, (int)$idProd, (int)$data['cantidad'], (float)$data['precio']]);
    }

    $pdo->commit();
    jsonResponse(['success' => true, 'mensaje' => 'Cotizacion guardada', 'idCotizacion' => $idCotizacion]);
} catch (Throwable $e) {
    $pdo->rollBack();
    jsonResponse(['success' => false, 'mensaje' => 'No se pudo guardar la cotizacion', 'error' => $e->getMessage()], 500);
}
