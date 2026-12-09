<?php

namespace app\models;

use \DataBase;
use \Model;
use \Exception;

class PedidoModel extends Model
{
    protected $table = "pedidos";
    protected $primaryKey = "id_pedido";
    private static $tieneTalleColorCache = null;

    /**
     * Verifica si la tabla detalle_producto posee las columnas talle y color
     */
    public static function tieneColumnasTalleColor(): bool
    {
        if (self::$tieneTalleColorCache !== null) {
            return self::$tieneTalleColorCache;
        }
        try {
            $cols = DataBase::getColumnsNames('detalle_producto');
            $nombres = [];
            foreach ($cols as $c) {
                $nombres[] = strtolower($c->column_name ?? $c->COLUMN_NAME ?? '');
            }
            self::$tieneTalleColorCache = in_array('talle', $nombres, true) && in_array('color', $nombres, true);
        } catch (\Exception $e) {
            self::$tieneTalleColorCache = false;
        }
        return self::$tieneTalleColorCache;
    }

    /**
     * Obtiene los medios de pago disponibles
     */
    public static function obtenerMediosPago(): array
    {
        try {
            $medios = DataBase::query("SELECT id, nombre FROM medios_pago ORDER BY id ASC");
            if (!empty($medios) && is_array($medios)) {
                return $medios;
            }
        } catch (\Exception $e) {}

        return [
            (object)['id' => 1, 'nombre' => 'Efectivo (Contra entrega)'],
            (object)['id' => 2, 'nombre' => 'Transferencia Bancaria'],
        ];
    }

    /**
     * Ajusta el stock de un producto (positivo suma, negativo descuenta validando disponibilidad)
     */
    private static function ajustarStock(int $idProducto, int $delta, string $nombreProducto = ''): void
    {
        if ($delta === 0) {
            return;
        }

        if ($delta > 0) {
            $existe = DataBase::getRecord("SELECT id FROM stock WHERE producto_id = :id LIMIT 1", [':id' => $idProducto]);
            if ($existe) {
                DataBase::execute(
                    "UPDATE stock SET cantidad = cantidad + :cant WHERE producto_id = :id",
                    [':cant' => $delta, ':id' => $idProducto]
                );
            } else {
                DataBase::execute(
                    "INSERT INTO stock (producto_id, cantidad) VALUES (:id, :cant)",
                    [':id' => $idProducto, ':cant' => $delta]
                );
            }
        } else {
            $requerido = abs($delta);
            $filas = DataBase::rowCount(
                "UPDATE stock SET cantidad = cantidad - :cant WHERE producto_id = :id AND cantidad >= :cant_check",
                [':cant' => $requerido, ':id' => $idProducto, ':cant_check' => $requerido]
            );
            if (!$filas) {
                $etiqueta = $nombreProducto !== '' ? "'{$nombreProducto}'" : "ID #{$idProducto}";
                throw new Exception("Stock insuficiente para {$etiqueta}.");
            }
        }
    }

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
            $cantidadesAcumuladas = [];

            // 1. Verificar existencia, precio real y stock disponible de cada ítem (acumulando variantes del mismo producto)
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

                $cantidadesAcumuladas[$idProducto] = ($cantidadesAcumuladas[$idProducto] ?? 0) + $cantidad;
                if ((int)$prod->stock_actual < $cantidadesAcumuladas[$idProducto]) {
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
        $res = self::actualizarEstadoConStock((int)$idPedido, (string)$nuevoEstado);
        return !empty($res['status']);
    }

    /**
     * Actualiza el estado de un pedido manejando restauración o descuento de stock si se cancela o reactiva
     */
    public static function actualizarEstadoConStock(int $idPedido, string $nuevoEstado): array
    {
        $estadosValidos = ['Pendiente', 'En preparación', 'Enviado', 'Entregado', 'Cancelado'];
        if ($idPedido <= 0 || !in_array($nuevoEstado, $estadosValidos, true)) {
            return ['status' => false, 'error' => 'Datos de pedido o estado inválidos.'];
        }

        try {
            DataBase::beginTransaction();

            $pedido = DataBase::getRecord(
                "SELECT * FROM pedidos WHERE id_pedido = :id FOR UPDATE",
                [':id' => $idPedido]
            );
            if (!$pedido) {
                throw new Exception("El pedido #{$idPedido} no fue encontrado.");
            }

            $estadoAnterior = $pedido->estado ?? 'Pendiente';
            if (in_array(strtolower($estadoAnterior), ['entregado', 'cancelado'], true)) {
                throw new Exception("El pedido #{$idPedido} ya está '{$estadoAnterior}' y no se puede modificar su estado.");
            }

            $estabaCancelado = (strcasecmp($estadoAnterior, 'Cancelado') === 0);
            $seraCancelado   = (strcasecmp($nuevoEstado, 'Cancelado') === 0);

            if ($estabaCancelado !== $seraCancelado) {
                $detalles = DataBase::query(
                    "SELECT dp.producto_id, dp.cantidad, pr.nombre_prenda 
                     FROM detalle_producto dp 
                     LEFT JOIN productos pr ON dp.producto_id = pr.id_producto 
                     WHERE dp.pedido_id = :id",
                    [':id' => $idPedido]
                );
                if (!empty($detalles)) {
                    foreach ($detalles as $det) {
                        $cant = (int)($det->cantidad ?? 0);
                        if ($cant > 0) {
                            $delta = $seraCancelado ? $cant : -$cant;
                            self::ajustarStock((int)$det->producto_id, $delta, (string)($det->nombre_prenda ?? ''));
                        }
                    }
                }
            }

            DataBase::execute(
                "UPDATE pedidos SET estado = :estado WHERE id_pedido = :id",
                [':estado' => $nuevoEstado, ':id' => $idPedido]
            );

            DataBase::commit();
            return ['status' => true, 'estado_anterior' => $estadoAnterior, 'estado_nuevo' => $nuevoEstado];
        } catch (\Throwable $e) {
            DataBase::rollBack();
            return ['status' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Edita un pedido completo (datos generales, estado y detalles de prendas) con control transaccional de stock.
     * Sirve tanto para el administrador como para el cliente (si el pedido está Pendiente).
     */
    public static function actualizarPedidoCompleto(
        int $idPedido,
        array $datosPedido,
        array $itemsNuevos,
        bool $esCliente = false,
        ?int $idUsuarioCliente = null
    ): array {
        if ($idPedido <= 0) {
            return ['status' => false, 'error' => 'ID de pedido inválido.'];
        }

        try {
            DataBase::beginTransaction();

            $pedido = DataBase::getRecord(
                "SELECT * FROM pedidos WHERE id_pedido = :id FOR UPDATE",
                [':id' => $idPedido]
            );
            if (!$pedido) {
                throw new Exception("El pedido #{$idPedido} no existe.");
            }

            $estadoAnterior = $pedido->estado ?? 'Pendiente';
            if (in_array(strtolower($estadoAnterior), ['entregado', 'cancelado'], true)) {
                throw new Exception("El pedido #{$idPedido} ya está '{$estadoAnterior}' y no puede ser editado.");
            }

            if ($esCliente) {
                if ((int)$pedido->id_usuario !== (int)$idUsuarioCliente) {
                    throw new Exception("No tienes permiso para modificar este pedido.");
                }
                if (strcasecmp($estadoAnterior, 'Pendiente') !== 0) {
                    throw new Exception("Solo podés editar o cancelar pedidos que se encuentren en estado 'Pendiente'.");
                }
            }

            $direccion   = trim($datosPedido['direccion'] ?? ($pedido->direccion ?? ''));
            $idPago      = isset($datosPedido['id_pago']) && (int)$datosPedido['id_pago'] > 0
                ? (int)$datosPedido['id_pago']
                : (int)($pedido->id_pago ?? 1);
            $nuevoEstado = trim($datosPedido['estado'] ?? $estadoAnterior);

            $estadosValidos = $esCliente
                ? ['Pendiente', 'Cancelado']
                : ['Pendiente', 'En preparación', 'Enviado', 'Entregado', 'Cancelado'];

            if (!in_array($nuevoEstado, $estadosValidos, true)) {
                throw new Exception("El estado seleccionado no es válido.");
            }

            if ($direccion === '') {
                throw new Exception("La dirección de entrega es obligatoria.");
            }

            $estabaCancelado = (strcasecmp($estadoAnterior, 'Cancelado') === 0);
            $seraCancelado   = (strcasecmp($nuevoEstado, 'Cancelado') === 0);

            // 1. Si el pedido estaba activo (no cancelado), devolvemos temporalmente su stock original
            if (!$estabaCancelado) {
                $detallesAnteriores = DataBase::query(
                    "SELECT producto_id, cantidad FROM detalle_producto WHERE pedido_id = :id",
                    [':id' => $idPedido]
                );
                if (!empty($detallesAnteriores)) {
                    foreach ($detallesAnteriores as $detAnt) {
                        $cantAnt = (int)($detAnt->cantidad ?? 0);
                        if ($cantAnt > 0) {
                            self::ajustarStock((int)$detAnt->producto_id, $cantAnt);
                        }
                    }
                }
            }

            // 2. Validar nuevos ítems y recalcular subtotales y total real
            $soportaTalleColor = self::tieneColumnasTalleColor();
            $itemsValidados = [];
            $cantidadesPorProducto = [];
            $nombresPorProducto = [];
            $totalReal = 0.0;

            if (empty($itemsNuevos)) {
                throw new Exception("El pedido debe tener al menos una prenda.");
            }

            foreach ($itemsNuevos as $item) {
                $idProducto = (int)($item['producto_id'] ?? 0);
                $cantidad   = (int)($item['cantidad'] ?? 0);
                $talle      = trim((string)($item['talle'] ?? ''));
                $color      = trim((string)($item['color'] ?? ''));

                if ($idProducto <= 0 || $cantidad <= 0) {
                    throw new Exception("Cada prenda del pedido debe tener un producto válido y cantidad mayor a 0.");
                }

                if (!$seraCancelado && $soportaTalleColor && ($talle === '' || $color === '')) {
                    throw new Exception("Todas las prendas deben tener talle y color seleccionados.");
                }

                $prod = DataBase::getRecord(
                    "SELECT p.id_producto, p.nombre_prenda, p.precio, COALESCE(s.cantidad, 0) AS stock_actual
                     FROM productos p
                     LEFT JOIN stock s ON p.id_producto = s.producto_id
                     WHERE p.id_producto = :id
                     FOR UPDATE",
                    [':id' => $idProducto]
                );

                if (!$prod) {
                    throw new Exception("El producto ID #{$idProducto} ya no existe.");
                }

                $subtotal = (float)$prod->precio * $cantidad;
                $totalReal += $subtotal;

                $cantidadesPorProducto[$idProducto] = ($cantidadesPorProducto[$idProducto] ?? 0) + $cantidad;
                $nombresPorProducto[$idProducto]    = $prod->nombre_prenda ?? '';

                $itemsValidados[] = [
                    'producto_id' => $idProducto,
                    'talle'       => $talle !== '' ? $talle : null,
                    'color'       => $color !== '' ? $color : null,
                    'cantidad'    => $cantidad,
                    'subtotal'    => $subtotal
                ];
            }

            // 3. Si el pedido queda activo (no cancelado), descontar el stock de los ítems nuevos
            if (!$seraCancelado) {
                foreach ($cantidadesPorProducto as $prodId => $cantTotal) {
                    self::ajustarStock((int)$prodId, -(int)$cantTotal, $nombresPorProducto[$prodId] ?? '');
                }
            }

            // 4. Actualizar cabecera del pedido
            DataBase::execute(
                "UPDATE pedidos SET id_pago = :id_pago, direccion = :direccion, total = :total, estado = :estado WHERE id_pedido = :id",
                [
                    ':id_pago'   => $idPago,
                    ':direccion' => $direccion,
                    ':total'     => $totalReal,
                    ':estado'    => $nuevoEstado,
                    ':id'        => $idPedido
                ]
            );

            // 5. Reemplazar detalle_producto
            DataBase::execute("DELETE FROM detalle_producto WHERE pedido_id = :pedido_id", [':pedido_id' => $idPedido]);
            foreach ($itemsValidados as $det) {
                self::agregarDetalle(
                    $idPedido,
                    $det['producto_id'],
                    $det['talle'],
                    $det['color'],
                    $det['cantidad'],
                    $det['subtotal']
                );
            }

            DataBase::commit();
            return [
                'status'          => true,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo'    => $nuevoEstado
            ];
        } catch (\Throwable $e) {
            DataBase::rollBack();
            return ['status' => false, 'error' => $e->getMessage()];
        }
    }
}