<?php
require_once __DIR__ . '/../config/Conexionf2.php';

class datosProductos
{
    const TABLA = 'inventario';

    private $codproducto;
    private $nom_producto;
    private $costoproducto;
    private $porc_ventapro;
    private $precio_ventapro;
    private $imagenpro;
    private $stockpro;
    private $fechapro;

    private static $registrosPorPagina = 6;

    public function __construct(
        $codproducto = null,
        $nom_producto = "",
        $costoproducto = 0.00,
        $porc_ventapro = 0,
        $precio_ventapro = 0.00,
        $imagenpro = "",
        $stockpro = 0,
        $fechapro = null
    ) {
        $this->codproducto = $codproducto;
        $this->nom_producto = $nom_producto;
        $this->costoproducto = $costoproducto;
        $this->porc_ventapro = $porc_ventapro;
        $this->precio_ventapro = $precio_ventapro;
        $this->imagenpro = $imagenpro;
        $this->stockpro = $stockpro;
        $this->fechapro = $fechapro;
    }

    public function get_codproducto() { return $this->codproducto; }
    public function get_nom_producto() { return $this->nom_producto; }
    public function get_costoproducto() { return $this->costoproducto; }
    public function get_porc_ventapro() { return $this->porc_ventapro; }
    public function get_precio_ventapro() { return $this->precio_ventapro; }
    public function get_imagenpro() { return $this->imagenpro; }
    public function get_stockpro() { return $this->stockpro; }
    public function get_fechapro() { return $this->fechapro; }

    public function set_codproducto($codproducto) { $this->codproducto = $codproducto; }
    public function set_nom_producto($nom_producto) { $this->nom_producto = $nom_producto; }
    public function set_costoproducto($costoproducto) { $this->costoproducto = $costoproducto; }
    public function set_porc_ventapro($porc_ventapro) { $this->porc_ventapro = $porc_ventapro; }
    public function set_precio_ventapro($precio_ventapro) { $this->precio_ventapro = $precio_ventapro; }
    public function set_imagenpro($imagenpro) { $this->imagenpro = $imagenpro; }
    public function set_stockpro($stockpro) { $this->stockpro = $stockpro; }
    public function set_fechapro($fechapro) { $this->fechapro = $fechapro; }

    public function guardarProducto()
    {
        $conexion = new Conexion();
        
        $consulta = $conexion->prepare(
            'INSERT INTO ' . self::TABLA . ' (nom_producto, costo, porc_venta, precio_venta, Imagen, stock, Fecha) ' .
            'VALUES (:producto, :pcosto, :pporc_venta, :pprecio_venta, :pImagen, :pstock, :pFecha)'
        );

        $consulta->bindParam(':producto', $this->nom_producto);
        $consulta->bindParam(':pcosto', $this->costoproducto);
        $consulta->bindParam(':pporc_venta', $this->porc_ventapro);
        $consulta->bindParam(':pprecio_venta', $this->precio_ventapro);
        $consulta->bindParam(':pImagen', $this->imagenpro);
        $consulta->bindParam(':pstock', $this->stockpro);
        $consulta->bindParam(':pFecha', $this->fechapro);

        return $consulta->execute();
    }

    public function actualizarProducto()
    {
        $conexion = new Conexion();

        $consulta = $conexion->prepare(
            'UPDATE ' . self::TABLA . ' SET nom_producto = :producto, costo = :pcosto, ' .
            'porc_venta = :pporc_venta, precio_venta = :pprecio_venta, Imagen = :pImagen, stock = :pstock, ' .
            'Fecha = :pFecha WHERE codigo = :codpro'
        );

        $consulta->bindParam(':producto', $this->nom_producto);
        $consulta->bindParam(':pcosto', $this->costoproducto);
        $consulta->bindParam(':pporc_venta', $this->porc_ventapro);
        $consulta->bindParam(':pprecio_venta', $this->precio_ventapro);
        $consulta->bindParam(':pImagen', $this->imagenpro);
        $consulta->bindParam(':pstock', $this->stockpro);
        $consulta->bindParam(':pFecha', $this->fechapro);
        $consulta->bindParam(':codpro', $this->codproducto);

        return $consulta->execute();
    }

    public static function listarProductos(int $pagina = 1): array
    {
        if ($pagina < 1) {
            $pagina = 1;
        }

        $inicio = ($pagina - 1) * self::$registrosPorPagina;
        $conexion = new Conexion();

        $consulta = $conexion->prepare('SELECT * FROM ' . self::TABLA . ' ORDER BY codigo ASC LIMIT :inicio, :registros');
        $consulta->bindValue(':inicio', $inicio, PDO::PARAM_INT);
        $consulta->bindValue(':registros', self::$registrosPorPagina, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function totalRegistros(): int
    {
        $conexion = new Conexion();
        $consulta = $conexion->query('SELECT COUNT(*) AS total FROM ' . self::TABLA);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        return (int) $fila['total'];
    }

    public static function totalPaginas(): int
    {
        return (int) ceil(self::totalRegistros() / self::$registrosPorPagina);
    }

    public static function consultarProductoCod($codproducto)
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('SELECT * FROM ' . self::TABLA . ' WHERE codigo = :codpro');
        $consulta->bindParam(':codpro', $codproducto);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public static function eliminarProductoPorId(int $codproducto): bool
    {
        $conexion = new Conexion();
        $consulta = $conexion->prepare('DELETE FROM ' . self::TABLA . ' WHERE codigo = :codpro');
        $consulta->bindParam(':codpro', $codproducto, PDO::PARAM_INT);
        return $consulta->execute();
    }
}
?>