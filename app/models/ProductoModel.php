<?php

namespace app\models;

use \DataBase;
use \Model;
use \Exception;

class ProductoModel extends Model
{
    protected $table = "productos";
    protected $primaryKey = "id_producto";

    public static function obtenerTodos()
    {
        return DataBase::query("SELECT * FROM productos ORDER BY id_producto DESC");
    }

    public static function obtenerPorCategoria($id_categoria)
    {
        $sql = "SELECT * FROM productos WHERE id_categoria = :id_categoria";
        return DataBase::query($sql, [':id_categoria' => (int)$id_categoria]);
    }

    public static function obtenerPorId($id)
    {
        $sql = "SELECT * FROM productos WHERE id_producto = :id LIMIT 1";
        return DataBase::getRecord($sql, [':id' => (int)$id]);
    }

    public static function buscarPorNombre($termino)
    {
        $sql = "SELECT * FROM productos WHERE nombre_prenda LIKE :termino";
        return DataBase::query($sql, [':termino' => '%' . $termino . '%']);
    }

    public static function obtenerProductosConStock()
    {
        $sql = "
            SELECT
                p.*,
                COALESCE(s.cantidad, 0) AS stock,
                c.nombre_categoria AS categoria_nombre
            FROM productos p
            LEFT JOIN stock s ON p.id_producto = s.producto_id
            LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
            ORDER BY p.id_producto DESC
        ";
        return DataBase::query($sql);
    }

    public static function obtenerConStockPorId($id)
    {
        $sql = "
            SELECT
                p.*,
                COALESCE(s.cantidad, 0) AS stock
            FROM productos p
            LEFT JOIN stock s ON p.id_producto = s.producto_id
            WHERE p.id_producto = :id
            LIMIT 1
        ";
        return DataBase::getRecord($sql, [':id' => (int)$id]);
    }

    public static function existeProducto($id)
    {
        $sql = "SELECT id_producto FROM productos WHERE id_producto = :id LIMIT 1";
        $result = DataBase::getRecord($sql, [':id' => (int)$id]);
        return !empty($result);
    }

    public static function guardarProductoConStock($datos, $id = null)
    {
        $nombre        = $datos['nombre'];
        $precio        = (float)$datos['precio'];
        $idCategoria   = (int)$datos['id_categoria'];
        $stockCantidad = (int)$datos['stock'];
        $imagen        = $datos['imagen'] ?? null;

        try {
            DataBase::beginTransaction();

            if ($id !== null) {
                $id = (int)$id;
                if ($imagen !== null) {
                    $sql = "UPDATE productos
                            SET nombre_prenda = :nombre,
                                precio = :precio,
                                id_categoria = :id_categoria,
                                imagen = :imagen
                            WHERE id_producto = :id";
                    $params = [
                        ':nombre'       => $nombre,
                        ':precio'       => $precio,
                        ':id_categoria' => $idCategoria,
                        ':imagen'       => $imagen,
                        ':id'           => $id
                    ];
                } else {
                    $sql = "UPDATE productos
                            SET nombre_prenda = :nombre,
                                precio = :precio,
                                id_categoria = :id_categoria
                            WHERE id_producto = :id";
                    $params = [
                        ':nombre'       => $nombre,
                        ':precio'       => $precio,
                        ':id_categoria' => $idCategoria,
                        ':id'           => $id
                    ];
                }
                DataBase::execute($sql, $params);

                $checkStock = DataBase::getRecord("SELECT id FROM stock WHERE producto_id = :id LIMIT 1", [':id' => $id]);
                if ($checkStock) {
                    DataBase::execute("UPDATE stock SET cantidad = :cantidad WHERE producto_id = :id", [
                        ':cantidad' => $stockCantidad,
                        ':id'       => $id
                    ]);
                } else {
                    DataBase::execute("INSERT INTO stock (producto_id, cantidad) VALUES (:id, :cantidad)", [
                        ':id'       => $id,
                        ':cantidad' => $stockCantidad
                    ]);
                }

                DataBase::commit();
                return $id;
            } else {
                DataBase::execute(
                    "INSERT INTO productos (nombre_prenda, precio, id_categoria, imagen)
                     VALUES (:nombre, :precio, :id_categoria, :imagen)",
                    [
                        ':nombre'       => $nombre,
                        ':precio'       => $precio,
                        ':id_categoria' => $idCategoria,
                        ':imagen'       => $imagen ?? 'no-image.png'
                    ]
                );

                $productoId = (int)DataBase::lastInsertId();

                if ($productoId <= 0) {
                    throw new Exception("No se pudo obtener el ID del nuevo producto.");
                }

                DataBase::execute(
                    "INSERT INTO stock (producto_id, cantidad) VALUES (:id, :cantidad)",
                    [':id' => $productoId, ':cantidad' => $stockCantidad]
                );

                DataBase::commit();
                return $productoId;
            }
        } catch (Exception $e) {
            DataBase::rollBack();
            return 0;
        }
    }

    public static function eliminarProductoConStock($id)
    {
        $id = (int)$id;
        try {
            DataBase::beginTransaction();
            DataBase::execute("DELETE FROM stock WHERE producto_id = :id", [':id' => $id]);
            DataBase::execute("DELETE FROM productos WHERE id_producto = :id", [':id' => $id]);
            DataBase::commit();
            return true;
        } catch (Exception $e) {
            DataBase::rollBack();
            return false;
        }
    }
}