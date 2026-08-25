<?php
require_once __DIR__ . '/classes/Producto.php';

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) {
    $pagina = 1;
}

$listaProductos = datosProductos::listarProductos($pagina);
$totalPaginas  = datosProductos::totalPaginas();

$datosEditar = null;
if (isset($_GET['editar'])) {
    $datosEditar = datosProductos::consultarProductoCod((int) $_GET['editar']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ediciones Fares - Inventario</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <h1>Ediciones Fares</h1>
        <ul class="menu">
            <li><a href="index.php" style="color:white; text-decoration:none;">Principal</a></li>
            <li>Libros &#9662;</li>
            <li><a href="index2.php" style="color:white; text-decoration:none;">Inventario &#9662;</a></li>
            <li>Contacto</li>
        </ul>
    </div>

    <div class="contenedor">

        <div class="panel-formulario">
            <div class="titulo">Ingresar datos del producto</div>
            <form action="guardar2.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="codigo"
                    value="<?= $datosEditar['codigo'] ?? '' ?>">
                <input type="hidden" name="pagina"
                    value="<?= $pagina ?>">
                <input type="hidden" name="imagen_actual"
                    value="<?= $datosEditar['Imagen'] ?? '' ?>">

                <div class="campo">
                    <label>Nombre del producto</label>
                    <input type="text" name="nom_producto" placeholder="Nombre del producto"
                    value="<?= htmlspecialchars($datosEditar['nom_producto'] ?? '') ?>" required>
                </div>

                <div class="fila-doble">
                    <div class="campo">
                        <label>Costo</label>
                        <input type="number" step="0.01" name="costo" placeholder="Costo"
                        value="<?= htmlspecialchars($datosEditar['costo'] ?? '0.00') ?>" required>
                    </div>
                    <div class="campo">
                        <label>Porcentaje venta (%)</label>
                        <input type="number" step="0.01" name="porc_venta" placeholder="Porcentaje"
                        value="<?= htmlspecialchars($datosEditar['porc_venta'] ?? '0.00') ?>" required>
                    </div>
                </div>

                <div class="fila-doble">
                    <div class="campo">
                        <label>Precio venta</label>
                        <input type="number" step="0.01" name="precio_venta" placeholder="Precio venta"
                        value="<?= htmlspecialchars($datosEditar['precio_venta'] ?? '0.00') ?>" required>
                    </div>
                    <div class="campo">
                        <label>Stock</label>
                        <input type="number" name="stock" placeholder="Stock"
                        value="<?= htmlspecialchars($datosEditar['stock'] ?? '0') ?>" required>
                    </div>
                </div>

                <div class="campo">
                    <label>Imagen</label>
                    <input type="file" name="imagen" accept="image/*">
                    <?php if (!empty($datosEditar['Imagen'])): ?>
                        <p style="margin-top: 5px;">Imagen actual: <b><?= htmlspecialchars($datosEditar['Imagen']) ?></b></p>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label>Fecha</label>
                    <input type="date" name="fecha"
                    value="<?= htmlspecialchars($datosEditar['Fecha'] ?? date('Y-m-d')) ?>" required>
                </div>

                <button type="submit" class="btn-guardar">Guardar</button>
            </form>
        </div>

        <div class="panel-tabla">
            <div class="titulo">Lista de productos</div>

            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Stock</th>
                        <th>Precio Venta</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($listaProductos) > 0): ?>
                    <?php foreach ($listaProductos as $fila): ?>
                        <tr>
                            <td><?= $fila['codigo'] ?></td>
                            <td>
                                <?php if (!empty($fila['Imagen']) && file_exists(__DIR__ . '/uploads/' . $fila['Imagen'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($fila['Imagen']) ?>" alt="Producto" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <span>Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($fila['nom_producto']) ?></td>
                            <td><?= $fila['stock'] ?></td>
                            <td>L. <?= number_format($fila['precio_venta'], 2) ?></td>
                            <td>
                                <div class="acciones">
                                    <a class="btn-accion btn-editar"
                                    href="index2.php?editar=<?= $fila['codigo'] ?>&pagina=<?= $pagina ?>"
                                    title="Editar">&#9998;</a>
                                    <a class="btn-accion btn-eliminar"
                                    href="eliminar2.php?id=<?= $fila['codigo'] ?>&pagina=<?= $pagina ?>"
                                    title="Eliminar"
                                    onclick="return confirm('¿Desea eliminar este producto?');">&#128465;</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="sin-registros">No hay productos registrados.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <?php if ($totalPaginas > 1): ?>
                <div class="paginacion">
                    <?php if ($pagina > 1): ?>
                        <a href="index2.php?pagina=<?= $pagina - 1 ?>">&laquo;</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <?php if ($i == $pagina): ?>
                            <span class="activa"><?= $i ?></span>
                        <?php else: ?>
                            <a href="index2.php?pagina=<?= $i ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($pagina < $totalPaginas): ?>
                        <a href="index2.php?pagina=<?= $pagina + 1 ?>">&raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>