<?php
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "dulcecaprico");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}

// Si no está logueado, redirigir
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit();
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Verificar si se recibe el ID del producto
if (isset($_GET['id'])) {
    $id_producto = intval($_GET['id']);

    // Buscar producto en la base de datos
    $sql = "SELECT id, nombre, precio FROM productos WHERE id = $id_producto";
    $resultado = $conexion->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();

        $encontrado = false;

        // Si el producto ya está en el carrito, aumentar cantidad
        foreach ($_SESSION['carrito'] as &$item) {
            if ($item['id'] == $producto['id']) {
                $item['cantidad']++;
                $encontrado = true;
                break;
            }
        }

        // Si no estaba, agregarlo nuevo
        if (!$encontrado) {
            $_SESSION['carrito'][] = [
                "id" => $producto['id'],
                "producto" => $producto['nombre'],
                "precio" => $producto['precio'],
                "cantidad" => 1
            ];
        }
    }
}

// Redirigir de nuevo al catálogo o carrito
header("Location: micarrito.php");
exit();
?>
