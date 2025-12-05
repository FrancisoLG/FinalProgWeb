<?php
session_start();
include 'conexion.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['rol'])) {
    echo json_encode(['status' => 'error', 'msg' => 'No estás logueado']);
    exit;
}

// Obtener acción
$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'listar':
        // Usar prepared statement para seguridad
        $stmt = $conn->prepare("SELECT * FROM productos");
        $stmt->execute();
        $result = $stmt->get_result();
        $productos = [];
        while ($row = $result->fetch_assoc()) {
            $productos[] = $row;
        }
        echo json_encode($productos);
        break;

    case 'crear':
        if ($_SESSION['rol'] !== 'admin') {
            echo json_encode(['status' => 'error', 'msg' => 'No tienes permisos']);
            exit;
        }
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio = floatval($_POST['precio'] ?? 0);
        $img = trim($_POST['img'] ?? '');

        if (empty($nombre) || empty($descripcion) || $precio <= 0 || empty($img)) {
            echo json_encode(['status' => 'error', 'msg' => 'Datos inválidos']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, img) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $nombre, $descripcion, $precio, $img);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'ok', 'msg' => 'Producto creado']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Error creando producto']);
        }
        break;

    case 'actualizar':
        if ($_SESSION['rol'] !== 'admin') {
            echo json_encode(['status' => 'error', 'msg' => 'No tienes permisos']);
            exit;
        }
        $id = intval($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio = floatval($_POST['precio'] ?? 0);
        $img = trim($_POST['img'] ?? '');

        if ($id <= 0 || empty($nombre) || empty($descripcion) || $precio <= 0 || empty($img)) {
            echo json_encode(['status' => 'error', 'msg' => 'Datos inválidos']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, img=? WHERE id=?");
        $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $img, $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'ok', 'msg' => 'Producto actualizado']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Error actualizando producto']);
        }
        break;

    case 'eliminar':
        if ($_SESSION['rol'] !== 'admin') {
            echo json_encode(['status' => 'error', 'msg' => 'No tienes permisos']);
            exit;
        }
        $id = intval($_POST['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['status' => 'error', 'msg' => 'ID inválido']);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM productos WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'ok', 'msg' => 'Producto eliminado']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Error eliminando producto']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'msg' => 'Acción no válida']);
}
?>