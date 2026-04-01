<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function getArticulos(): array
{
    try {
        $pdo = db();
        $sql = 'SELECT p.IDProducto AS id, p.NombreProducto AS nombre, p.Descripcion AS descripcion,
                       p.Cantidad AS cantidad, p.Precio AS precio, c.NombreCategoria AS categoria,
                       p.Imagen AS imagen
                FROM Producto p
                INNER JOIN CategoriaProducto c ON c.IDCategoria = p.IDCategoria
                ORDER BY p.IDProducto DESC';
        return $pdo->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

$pdo = db();

if (isset($_GET['listar'])) {
    jsonResponse(getArticulos());
}

if (isset($_GET['get_articulo'])) {
    $id = (int)$_GET['get_articulo'];
    $stmt = $pdo->prepare('SELECT p.IDProducto AS id, p.NombreProducto AS nombre, p.Descripcion AS descripcion,
                                  p.Cantidad AS cantidad, p.Precio AS precio, c.NombreCategoria AS categoria,
                                  p.Imagen AS imagen
                           FROM Producto p
                           INNER JOIN CategoriaProducto c ON c.IDCategoria = p.IDCategoria
                           WHERE p.IDProducto = ? LIMIT 1');
    $stmt->execute([$id]);
    $art = $stmt->fetch();
    if (!$art) {
        jsonResponse(['success' => false, 'mensaje' => 'Articulo no encontrado'], 404);
    }
    jsonResponse($art);
}

if (isset($_GET['search'])) {
    $filters = readJsonBody();

    $sql = 'SELECT p.IDProducto AS id, p.NombreProducto AS nombre, p.Descripcion AS descripcion,
                   p.Cantidad AS cantidad, p.Precio AS precio, c.NombreCategoria AS categoria,
                   p.Imagen AS imagen
            FROM Producto p
            INNER JOIN CategoriaProducto c ON c.IDCategoria = p.IDCategoria
            WHERE 1=1';
    $params = [];

    if (!empty($filters['nombre'])) {
        $sql .= ' AND p.NombreProducto LIKE ?';
        $params[] = '%' . $filters['nombre'] . '%';
    }
    if (!empty($filters['categoria'])) {
        $categoria = trim((string)$filters['categoria']);
        if ($categoria === 'equipos') {
            $categoria = 'senalizacion';
        }
        $sql .= ' AND c.NombreCategoria = ?';
        $params[] = $categoria;
    }
    if (isset($filters['cantidad']) && $filters['cantidad'] !== '') {
        $sql .= ' AND p.Cantidad >= ?';
        $params[] = (int)$filters['cantidad'];
    }

    $sql .= ' ORDER BY p.IDProducto DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    jsonResponse($stmt->fetchAll());
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = (string)($_POST['action'] ?? '');

    try {
        if ($action === 'add') {
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $cantidad = (int)($_POST['cantidad'] ?? 0);
        $precio = (float)($_POST['precio'] ?? 0);
        $categoria = trim((string)($_POST['categoria'] ?? ''));

        if ($nombre === '' || $descripcion === '' || $categoria === '') {
            jsonResponse(['success' => false, 'mensaje' => 'Campos requeridos faltantes'], 422);
        }

        $cat = $pdo->prepare('SELECT IDCategoria FROM CategoriaProducto WHERE NombreCategoria = ? LIMIT 1');
        $cat->execute([$categoria]);
        $idCat = $cat->fetchColumn();

        if (!$idCat) {
            $insCat = $pdo->prepare('INSERT INTO CategoriaProducto (NombreCategoria) VALUES (?)');
            $insCat->execute([$categoria]);
            $idCat = (int)$pdo->lastInsertId();
        }

        $imagen = null;
        if (isset($_FILES['imagen']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $uploadsDir = __DIR__ . '/img';
            if (!is_dir($uploadsDir)) {
                mkdir($uploadsDir, 0777, true);
            }
            $basename = basename((string)$_FILES['imagen']['name']);
            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $basename);
            $targetPath = $uploadsDir . '/' . $safeName;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
                $imagen = $safeName;
            }
        }

        $stmt = $pdo->prepare('INSERT INTO Producto (IDCategoria, NombreProducto, Descripcion, Cantidad, Precio, Imagen)
                               VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([(int)$idCat, $nombre, $descripcion, $cantidad, $precio, $imagen]);
        jsonResponse(['success' => true, 'mensaje' => 'Articulo agregado']);
        }

        if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $cantidad = (int)($_POST['cantidad'] ?? 0);
        $precio = (float)($_POST['precio'] ?? 0);
        $categoria = trim((string)($_POST['categoria'] ?? ''));

        if ($id <= 0 || $nombre === '' || $descripcion === '' || $categoria === '') {
            jsonResponse(['success' => false, 'mensaje' => 'Datos invalidos'], 422);
        }

        $cat = $pdo->prepare('SELECT IDCategoria FROM CategoriaProducto WHERE NombreCategoria = ? LIMIT 1');
        $cat->execute([$categoria]);
        $idCat = $cat->fetchColumn();
        if (!$idCat) {
            $insCat = $pdo->prepare('INSERT INTO CategoriaProducto (NombreCategoria) VALUES (?)');
            $insCat->execute([$categoria]);
            $idCat = (int)$pdo->lastInsertId();
        }

        $stmt = $pdo->prepare('UPDATE Producto
                               SET IDCategoria = ?, NombreProducto = ?, Descripcion = ?, Cantidad = ?, Precio = ?
                               WHERE IDProducto = ?');
        $stmt->execute([(int)$idCat, $nombre, $descripcion, $cantidad, $precio, $id]);
        jsonResponse(['success' => true, 'mensaje' => 'Articulo actualizado']);
        }

        if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(['success' => false, 'mensaje' => 'ID invalido'], 422);
        }
        $stmt = $pdo->prepare('DELETE FROM Producto WHERE IDProducto = ?');
        $stmt->execute([$id]);
        jsonResponse(['success' => true, 'mensaje' => 'Articulo eliminado']);
        }
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) === 1062) {
            jsonResponse(['success' => false, 'mensaje' => 'Ya existe un articulo con ese nombre en la categoria seleccionada'], 409);
        }
        jsonResponse(['success' => false, 'mensaje' => 'Error en base de datos', 'error' => $e->getMessage()], 500);
    } catch (Throwable $e) {
        jsonResponse(['success' => false, 'mensaje' => 'Error interno al procesar inventario', 'error' => $e->getMessage()], 500);
    }
}

jsonResponse(['success' => false, 'mensaje' => 'Solicitud no valida'], 400);
