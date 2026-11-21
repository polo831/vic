<?php

namespace app\models;

use \DataBase;
use \Model;
use \Exception;

class PedidoModel extends Model
{
    protected $table = "pedidos";
    protected $primaryKey = "id_pedido";

    /**
     * Inserta la cabecera de un nuevo pedido y retorna su ID generado
     */
    public static function crearPedido($idUsuario, $idPago, $direccion, $total)
    {
        $sql = "INSERT INTO pedidos (id_usuario, id_pago, direccion, total, estado, fecha) 
                VALUES (:id_usuario, :id_pago, :direccion, :total, 'Pendiente', NOW())";
        
        DataBase::execute($sql, [
            ':id_usuario' => $idUsuario,
            ':id_pago'    => $idPago,
            ':direccion'  => $direccion,
            ':total'      => $total
        ]);

        return (int) DataBase::lastInsertId();
    }

    /**
     * Inserta un ítem individual en la tabla detalle_producto
     */
    public static function agregarDetalle($idPedido, $idProducto, $talle, $color, $cantidad, $subtotal)
    {
        try {
            $sql = "INSERT INTO detalle_producto (pedido_id, producto_id, talle, color, cantidad, subtotal) 
                    VALUES (:pedido_id, :producto_id, :talle, :color, :cantidad, :subtotal)";
            
            return DataBase::execute($sql, [
                ':pedido_id'   => $idPedido,
                ':producto_id' => $idProducto,
                ':talle'       => $talle,
                ':color'       => $color,
                ':cantidad'    => $cantidad,
                ':subtotal'    => $subtotal
            ]);
        } catch (\Exception $e) {
            // Fallback si la tabla detalle_producto no tiene las columnas talle o color
            $sql = "INSERT INTO detalle_producto (pedido_id, producto_id, cantidad, subtotal) 
                    VALUES (:pedido_id, :producto_id, :cantidad, :subtotal)";
            
            return DataBase::execute($sql, [
                ':pedido_id'   => $idPedido,
                ':producto_id' => $idProducto,
                ':cantidad'    => $cantidad,
                ':subtotal'    => $subtotal
            ]);
        }
    }

    /**
     * Registra el pedido completo dentro de una transacción, valida precios reales y descuenta stock.
     * Retorna el ID del pedido creado, o lanza/retorna 0 si falla.
     */
    public static function registrarPedidoCompleto($idUsuario, $idPago, $direccion, array $carrito)
    {
        if (empty($carrito)) {
            return 0;
        }

        try {
            DataBase::beginTransaction();

            $totalReal = 0;
            $itemsValidados = [];

            // 1. Verificar existencia, precio real y stock disponible de cada ítem
            foreach ($carrito as $item) {
                $idProducto = (int) ($item['id'] ?? 0);
                $cantidad   = (int) ($item['cantidad'] ?? 0);

                if ($idProducto <= 0 || $cantidad <= 0) {
                    throw new Exception("Producto o cantidad inválida en el carrito.");
                }

                $sqlProd = "SELECT p.id_producto, p.nombre_prenda, p.precio, COALESCE(s.cantidad, 0) AS stock_actual
                            FROM productos p
                            LEFT JOIN stock s ON p.id_producto = s.producto_id
                            WHERE p.id_producto = :id
                            FOR UPDATE";
                $prod = DataBase::getRecord($sqlProd, [':id' => $idProducto]);

                if (!$prod) {
                    throw new Exception("El producto ID #{$idProducto} ya no existe.");
                }

                if ((int)$prod->stock_actual < $cantidad) {
                    throw new Exception("Stock insuficiente para '{$prod->nombre_prenda}'. Disponible: {$prod->stock_actual}.");
                }

                $subtotal = (float)$prod->precio * $cantidad;
                $totalReal += $subtotal;

                $itemsValidados[] = [
                    'id_producto' => $idProducto,
                    'talle'       => !empty($item['talle']) ? $item['talle'] : null,
                    'color'       => !empty($item['color']) ? $item['color'] : null,
                    'cantidad'    => $cantidad,
                    'subtotal'    => $subtotal
                ];
            }

            // 2. Insertar cabecera del pedido
            $idPedido = self::crearPedido($idUsuario, $idPago, $direccion, $totalReal);

            if ($idPedido <= 0) {
                throw new Exception("No se pudo generar el número de pedido.");
            }

            // 3. Insertar detalles y descontar stock
            foreach ($itemsValidados as $detalle) {
                self::agregarDetalle(
                    $idPedido,
                    $detalle['id_producto'],
                    $detalle['talle'],
                    $detalle['color'],
                    $detalle['cantidad'],
                    $detalle['subtotal']
                );

                $sqlDescontar = "UPDATE stock 
                                 SET cantidad = cantidad - :cantidad 
                                 WHERE producto_id = :producto_id AND cantidad >= :cantidad_check";
                $filasAfectadas = DataBase::rowCount($sqlDescontar, [
                    ':cantidad'       => $detalle['cantidad'],
                    ':producto_id'    => $detalle['id_producto'],
                    ':cantidad_check' => $detalle['cantidad']
                ]);

                if ($filasAfectadas === 0) {
                    throw new Exception("Error al descontar el stock del producto ID #{$detalle['id_producto']}.");
                }
            }

            DataBase::commit();
            return $idPedido;

        } catch (Exception $e) {
            DataBase::rollBack();
            // Podés guardar el error en sesión si querés mostrarlo en checkout.php
            $_SESSION['error_checkout'] = $e->getMessage();
            return 0;
        }
    }

    public static function obtenerTodosAdmin()
    {
        $sql = "SELECT p.*, p.id_pedido AS id, u.nombre AS cliente_nombre, m.nombre AS medio_pago_nombre 
                FROM pedidos p 
                LEFT JOIN usuarios u ON p.id_usuario = u.id 
                LEFT JOIN medios_pago m ON p.id_pago = m.id 
                ORDER BY p.id_pedido DESC";
        return DataBase::query($sql);
    }

    public static function obtenerPedidoConCliente($id)
    {
        $sql = "SELECT p.*, p.id_pedido AS id, p.direccion AS cliente_direccion, u.nombre AS cliente_nombre, u.email AS cliente_email, u.telefono AS cliente_telefono, m.nombre AS medio_pago_nombre 
                FROM pedidos p 
                LEFT JOIN usuarios u ON p.id_usuario = u.id 
                LEFT JOIN medios_pago m ON p.id_pago = m.id 
                WHERE p.id_pedido = :id";
        $res = DataBase::query($sql, [':id' => $id]);
        return is_array($res) && isset($res[0]) ? $res[0] : null;
    }

    public static function obtenerDetallesPorPedidoId($idPedido)
    {
        $sql = "SELECT dp.*, pr.nombre_prenda AS producto_nombre, pr.precio AS producto_precio 
                FROM detalle_producto dp 
                LEFT JOIN productos pr ON dp.producto_id = pr.id_producto
                WHERE dp.pedido_id = :pedido_id";
        return DataBase::query($sql, [':pedido_id' => $idPedido]);
    }

    /**
     * Obtiene todos los pedidos realizados por un usuario específico con sus detalles
     */
    public static function obtenerPorUsuario($idUsuario)
    {
        $sql = "SELECT p.*, p.id_pedido AS id, m.nombre AS medio_pago_nombre 
                FROM pedidos p 
                LEFT JOIN medios_pago m ON p.id_pago = m.id 
                WHERE p.id_usuario = :id_usuario 
                ORDER BY p.id_pedido DESC";
        $pedidos = DataBase::query($sql, [':id_usuario' => (int)$idUsuario]);

        if (!empty($pedidos) && is_array($pedidos)) {
            foreach ($pedidos as &$ped) {
                $ped->detalles = self::obtenerDetallesPorPedidoId($ped->id);
            }
        }

        return $pedidos ?: [];
    }

    public static function actualizarEstado($idPedido, $nuevoEstado)
    {
        $sql = "UPDATE pedidos SET estado = :estado WHERE id_pedido = :id";
        return DataBase::execute($sql, [':estado' => $nuevoEstado, ':id' => $idPedido]);
    }
}