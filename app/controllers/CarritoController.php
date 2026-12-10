<?php

namespace app\controllers;

use \Controller;
use \Response;
use app\models\ProductoModel;
use app\models\PedidoModel;
use app\models\UserModel;

class CarritoController extends Controller
{
    public function __construct()
    {
        self::$sessionStatus = SessionController::sessionVerificacion();
    }

    public function actionIndex($var = null)
    {
        SessionController::onlyUsers();
        static::path();
        $ruta = self::$path;

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        
        $total = 0;
        foreach ($_SESSION['carrito'] as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        $nombre_de_archivoDeVista = 'carrito';
        $parametros_de_vista = [
            "head"     => SiteController::head(),
            "header"   => SiteController::header(),
            "topbar"   => SiteController::topbar(),
            "menu"     => SiteController::menu(),
            "menu_res" => SiteController::menu_res(),
            "ruta"     => $ruta,
            "total"    => $total,
            "js"       => self::loadJS(["path" => $ruta], 'carrito'),
        ];
        
        Response::render($this->viewDir(__NAMESPACE__), $nombre_de_archivoDeVista, $parametros_de_vista);
    }

    private function contarCantidadProductoEnCarrito(int $idProducto, ?string $excluirClave = null): int
    {
        $total = 0;
        if (!empty($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $clave => $item) {
                if ($excluirClave !== null && (string)$clave === $excluirClave) {
                    continue;
                }
                if ((int)($item['id'] ?? 0) === $idProducto) {
                    $total += (int)($item['cantidad'] ?? 0);
                }
            }
        }
        return $total;
    }

    private function requireClienteJson(?int $idProducto = null): void
    {
        if (SessionController::sessionVerificacion() !== 'Online') {
            static::path();
            if ($idProducto !== null && $idProducto > 0) {
                SessionController::guardarRutaPendiente('productos/detalle/' . $idProducto);
            }
            echo json_encode([
                'status'         => false,
                'requires_login' => true,
                'redirect'       => self::$path . 'auth/login?compra=1',
                'mensaje'        => 'Debés iniciar sesión o registrarte para continuar con la compra.'
            ]);
            exit();
        }
    }

    /* Agregar producto al carrito mediante jQuery/Fetch */
    public function actionagregar_producto_lista($var = null)
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'mensaje' => 'Método no permitido']);
            exit();
        }

        $idProducto = isset($_POST['id_producto']) ? (int)$_POST['id_producto'] : 0;
        $this->requireClienteJson($idProducto);
        $cantidadEnviada = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
        $talle = trim($_POST['talle'] ?? '');
        $color = trim($_POST['color'] ?? '');

        if ($idProducto <= 0 || $cantidadEnviada <= 0) {
            echo json_encode(['status' => false, 'mensaje' => 'Cantidad o producto inválido']);
            exit();
        }

        if (empty($talle) || empty($color)) {
            echo json_encode(['status' => false, 'mensaje' => 'Por favor, selecciona un talle y un color antes de comprar.']);
            exit();
        }

        $producto = ProductoModel::obtenerConStockPorId($idProducto);

        if (!$producto) {
            echo json_encode(['status' => false, 'mensaje' => 'Producto no encontrado']);
            exit();
        }

        $stockDisponible = (int)($producto->stock ?? 0);

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $claveItem = $idProducto . '_' . $talle . '_' . $color;
        $cantidadTotalProducto = $this->contarCantidadProductoEnCarrito($idProducto);

        if (($cantidadTotalProducto + $cantidadEnviada) > $stockDisponible) {
            echo json_encode([
                'status'  => false,
                'mensaje' => "Stock insuficiente. Disponible: {$stockDisponible} unidades."
            ]);
            exit();
        }

        if (isset($_SESSION['carrito'][$claveItem])) {
            $_SESSION['carrito'][$claveItem]['cantidad'] += $cantidadEnviada;
        } else {
            $_SESSION['carrito'][$claveItem] = [
                'id'       => $idProducto,
                'nombre'   => $producto->nombre_prenda ?? 'Producto',
                'talle'    => $talle,
                'color'    => $color,
                'precio'   => (float)$producto->precio,
                'cantidad' => $cantidadEnviada
            ];
        }

        echo json_encode(['status' => true, 'mensaje' => 'Producto agregado al carrito']);
        exit();
    }

    /* Editar talle, color y cantidad de un ítem del carrito */
    public function actioneditar_item($var = null)
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->requireClienteJson();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'mensaje' => 'Método no permitido']);
            exit();
        }

        $claveOriginal = $_POST['clave_original'] ?? '';
        $nuevoTalle    = trim($_POST['talle'] ?? '');
        $nuevoColor    = trim($_POST['color'] ?? '');
        $nuevaCantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;

        if ($claveOriginal === '' || !isset($_SESSION['carrito'][$claveOriginal])) {
            echo json_encode(['status' => false, 'mensaje' => 'El producto ya no se encuentra en el carrito.']);
            exit();
        }

        if ($nuevoTalle === '' || $nuevoColor === '') {
            echo json_encode(['status' => false, 'mensaje' => 'Por favor, selecciona un talle y un color válidos.']);
            exit();
        }

        if ($nuevaCantidad <= 0) {
            echo json_encode(['status' => false, 'mensaje' => 'La cantidad debe ser mayor a 0.']);
            exit();
        }

        $itemOriginal = $_SESSION['carrito'][$claveOriginal];
        $idProducto   = (int)($itemOriginal['id'] ?? 0);

        $producto = ProductoModel::obtenerConStockPorId($idProducto);
        if (!$producto) {
            echo json_encode(['status' => false, 'mensaje' => 'Producto no encontrado.']);
            exit();
        }

        $stockDisponible = (int)($producto->stock ?? 0);
        $otrasUnidades   = $this->contarCantidadProductoEnCarrito($idProducto, $claveOriginal);

        if (($otrasUnidades + $nuevaCantidad) > $stockDisponible) {
            echo json_encode([
                'status'  => false,
                'mensaje' => "Stock insuficiente para '{$producto->nombre_prenda}'. Disponible total: {$stockDisponible} unidades."
            ]);
            exit();
        }

        $nuevaClave = $idProducto . '_' . $nuevoTalle . '_' . $nuevoColor;

        if ($nuevaClave === $claveOriginal) {
            $_SESSION['carrito'][$claveOriginal]['talle']    = $nuevoTalle;
            $_SESSION['carrito'][$claveOriginal]['color']    = $nuevoColor;
            $_SESSION['carrito'][$claveOriginal]['cantidad'] = $nuevaCantidad;
            $_SESSION['carrito'][$claveOriginal]['precio']   = (float)$producto->precio;
        } elseif (isset($_SESSION['carrito'][$nuevaClave])) {
            $_SESSION['carrito'][$nuevaClave]['cantidad'] += $nuevaCantidad;
            $_SESSION['carrito'][$nuevaClave]['precio']    = (float)$producto->precio;
            unset($_SESSION['carrito'][$claveOriginal]);
        } else {
            // Mantener la posición visual en el carrito
            $nuevoCarrito = [];
            foreach ($_SESSION['carrito'] as $clave => $item) {
                if ((string)$clave === $claveOriginal) {
                    $nuevoCarrito[$nuevaClave] = [
                        'id'       => $idProducto,
                        'nombre'   => $producto->nombre_prenda ?? $itemOriginal['nombre'],
                        'talle'    => $nuevoTalle,
                        'color'    => $nuevoColor,
                        'precio'   => (float)$producto->precio,
                        'cantidad' => $nuevaCantidad
                    ];
                } else {
                    $nuevoCarrito[$clave] = $item;
                }
            }
            $_SESSION['carrito'] = $nuevoCarrito;
        }

        echo json_encode(['status' => true, 'mensaje' => 'Pedido del carrito actualizado correctamente.']);
        exit();
    }

    /* Eliminar producto del carrito */
    public function actioneliminar_lista($var = null)
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->requireClienteJson();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'mensaje' => 'Método no permitido']);
            exit();
        }

        $claveEliminar = $_POST['id_producto'] ?? null;
        if ($claveEliminar !== null && isset($_SESSION['carrito'][$claveEliminar])) {
            unset($_SESSION['carrito'][$claveEliminar]);
        }

        echo json_encode(['status' => true]);
        exit();
    }

    /* Actualizar cantidad de un producto (+1 o -1, y eliminar directamente si llega a 0) */
    public function actionactualizar_cantidad($var = null)
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->requireClienteJson();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'mensaje' => 'Método no permitido']);
            exit();
        }

        $clave = $_POST['id_item'] ?? null;
        $operacion = $_POST['operacion'] ?? ''; // 'sumar' o 'restar'

        if (!$clave || !isset($_SESSION['carrito'][$clave])) {
            echo json_encode(['status' => false, 'mensaje' => 'Producto no encontrado en el carrito']);
            exit();
        }

        $item = $_SESSION['carrito'][$clave];
        $idProducto = (int)($item['id'] ?? 0);
        $cantidadActual = (int)($item['cantidad'] ?? 1);

        if ($operacion === 'sumar') {
            $producto = ProductoModel::obtenerConStockPorId($idProducto);
            $stockDisponible = (int)($producto->stock ?? 0);
            $cantidadTotalProducto = $this->contarCantidadProductoEnCarrito($idProducto);

            if (($cantidadTotalProducto + 1) > $stockDisponible) {
                echo json_encode([
                    'status'  => false,
                    'mensaje' => "No hay más stock disponible para esta prenda (Stock máximo: {$stockDisponible})."
                ]);
                exit();
            }

            $_SESSION['carrito'][$clave]['cantidad'] = $cantidadActual + 1;
            echo json_encode(['status' => true, 'accion' => 'actualizado']);
            exit();
        } elseif ($operacion === 'restar') {
            $nuevaCantidad = $cantidadActual - 1;

            if ($nuevaCantidad <= 0) {
                unset($_SESSION['carrito'][$clave]);
                echo json_encode(['status' => true, 'accion' => 'eliminado']);
                exit();
            } else {
                $_SESSION['carrito'][$clave]['cantidad'] = $nuevaCantidad;
                echo json_encode(['status' => true, 'accion' => 'actualizado']);
                exit();
            }
        }

        echo json_encode(['status' => false, 'mensaje' => 'Operación no válida']);
        exit();
    }

    /* Checkout y procesamiento de compra */
    public function actionCheckout($var = null)
    {
        SessionController::onlyUsers();
        static::path();
        $ruta = self::$path;

        $idUsuario = $_SESSION['USER']['id_usuario'] ?? null;
        if (!$idUsuario) {
            header("Location: " . $ruta . "auth/login");
            exit();
        }

        $carrito = $_SESSION['carrito'] ?? [];
        if (empty($carrito)) {
            header("Location: " . $ruta . "carrito/index");
            exit();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $modalidad   = $_POST['modalidad_entrega'] ?? 'envio';
            $direccion   = ($modalidad === 'retiro')
                ? 'Retiro en local - Necochea 2024'
                : trim($_POST['direccion'] ?? '');
            $medioPagoId = isset($_POST['medio_pago_id']) ? (int)$_POST['medio_pago_id'] : 0;

            if ($direccion === '' || $medioPagoId <= 0) {
                $error = "Por favor completá la modalidad de entrega/dirección y seleccioná un medio de pago.";
            } else {
                $idPedido = PedidoModel::registrarPedidoCompleto($idUsuario, $medioPagoId, $direccion, $carrito);

                if ($idPedido > 0) {
                    unset($_SESSION['carrito']);
                    unset($_SESSION['error_checkout']);

                    $datos = [
                        "titulo"    => "Pedido Exitoso",
                        "idPedido"  => $idPedido,
                        "direccion" => $direccion
                    ];
                    $parametros_de_vista = [
                        "head"   => SiteController::head(),
                        "topbar" => SiteController::topbar(),
                        "datos"  => $datos,
                        "ruta"   => $ruta
                    ];

                    Response::render($this->viewDir(__NAMESPACE__), 'exito', $parametros_de_vista);
                    return;
                } else {
                    $error = $_SESSION['error_checkout'] ?? "No se pudo procesar el pedido. Verificá el stock disponible.";
                    unset($_SESSION['error_checkout']);
                }
            }
        }

        $usuario = UserModel::obtenerPorId($idUsuario);
        $mediosPago = PedidoModel::obtenerMediosPago();
        $datos = [
            "titulo"            => "Finalizar Compra",
            "direccion_usuario" => $usuario->direccion ?? '',
            "medios_pago"       => $mediosPago
        ];
        $parametros_de_vista = [
            "head"   => SiteController::head(),
            "topbar" => SiteController::topbar(),
            "datos"  => $datos,
            "error"  => $error,
            "ruta"   => $ruta
        ];

        Response::render($this->viewDir(__NAMESPACE__), 'checkout', $parametros_de_vista);
    }
}