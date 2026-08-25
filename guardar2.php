<?php
require_once __DIR__ . '/classes/Producto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo       = !empty($_POST['codigo']) ? (int)$_POST['codigo'] : null;
    $nom_producto = trim($_POST['nom_producto'] ?? '');
    $costo        = (float)($_POST['costo'] ?? 0);
    $porc_venta   = (float)($_POST['porc_venta'] ?? 0);
    $precio_venta = (float)($_POST['precio_venta'] ?? 0);
    $stock        = (int)($_POST['stock'] ?? 0);
    $fecha        = $_POST['fecha'] ?? date('Y-m-d');
    
    $nombreImagen = $_POST['imagen_actual'] ?? '';

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $directorioDestino = __DIR__ . '/uploads/';

        if (!file_exists($directorioDestino)) {
            mkdir($directorioDestino, 0777, true);
        }

        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreImagen = time() . '_' . uniqid() . '.' . $extension;

        move_uploaded_file($_FILES['imagen']['tmp_name'], $directorioDestino . $nombreImagen);
    }

    $producto = new datosProductos(
        $codigo,
        $nom_producto,
        $costo,
        $porc_venta,
        $precio_venta,
        $nombreImagen,
        $stock,
        $fecha
    );

    if ($codigo) {
        $producto->actualizarProducto();
    } else {
        $producto->guardarProducto();
    }
}

$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
header("Location: index2.php?pagina={$pagina}");
exit;
?>