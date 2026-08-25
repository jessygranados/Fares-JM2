<?php
require_once __DIR__ . '/classes/Producto.php';

if (isset($_GET['id'])) {
    datosProductos::eliminarProductoPorId((int)$_GET['id']);
}

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
header("Location: index2.php?pagina={$pagina}");
exit;
?>