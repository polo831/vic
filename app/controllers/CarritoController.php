<?php

namespace app\controllers;

use \Controller;
use \Response;
use app\models\ProductoModel;
use app\models\PedidoModel;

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

    /* Agregar producto al carrito mediante jQuery/Fetch */
    public function actionagregar_producto_lista($var = null)
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'mensaje' => 'Método no permitido']);
            exit();
        }

        $idProducto = isset($_POST['id_producto']) ? (int)$_POST['id_producto'] : 0;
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

        $claveItem = $idProducto . '_' . ($talle !== '' ? $talle : 'unico') . '_' . ($color !== '' ? $color : 'default');
        $cantidadActualEnCarrito = isset($_SESSION['carrito'][$claveItem]) ? (int)$_SESSION['carrito'][$claveItem]['cantidad'] : 0;

        if (($cantidadActualEnCarrito + $cantidadEnviada) > $stockDisponible) {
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
                'talle'    => $talle !== '' ? $talle : null,
                'color'    => $color !== '' ? $color : null,
                'precio'   => (float)$producto->precio,
                'cantidad' => $cantidadEnviada
            ];
        }

        echo json_encode(['status' => true, 'mensaje' => 'Producto agregado al carrito']);
        exit();
    }

    /* Eliminar producto del carrito */
    public function actioneliminar_lista($var = null)
    {
        header('Content-Type: application/json; charset=utf-8');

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

            if (($cantidadActual + 1) > $stockDisponible) {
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
            $direccion = trim($_POST['direccion'] ?? '');
            $medioPagoId = isset($_POST['medio_pago_id']) ? (int)$_POST['medio_pago_id'] : 0;

            if ($direccion === '' || $medioPagoId <= 0) {
                $error = "Por favor completá la dirección de envío y seleccioná un medio de pago.";
            } else {
                $idPedido = PedidoModel::registrarPedidoCompleto($idUsuario, $medioPagoId, $direccion, $carrito);

                if ($idPedido > 0) {
                    unset($_SESSION['carrito']);
                    unset($_SESSION['error_checkout']);

                    $datos = [
                        "titulo"   => "Pedido Exitoso",
                        "idPedido" => $idPedido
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

        $datos = ["titulo" => "Finalizar Compra"];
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