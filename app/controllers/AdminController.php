<?php

namespace app\controllers;

use \Controller;
use \Response;
use app\models\UserModel;
use app\models\ProductoModel;
use app\models\CategoriaModel;
use app\models\PedidoModel;
use app\services\PasswordRecoveryService;

class AdminController extends Controller
{
    public function __construct()
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        $url = isset($_GET['url']) ? explode('/', trim($_GET['url'], '/')) : [];
        $accion = strtolower($url[1] ?? 'index');

        if (!in_array($accion, ['login', 'logout', 'recuperar'], true)) {
            SessionController::onlyAdmins();
            self::$sessionStatus = 'Online';
        } else {
            self::$sessionStatus = SessionController::adminVerificacion();
        }

        static::path();
    }

    public function actionIndex($var = null)
    {
        $this->actionPanel();
    }

    private function renderAdmin($vista, $datos = [])
    {
        $parametros = [
            "head"     => SiteController::head(),
            "header"   => SiteController::header(),
            "topbar"   => SiteController::topbar(),
            "menu"     => SiteController::menu(),
            "menu_res" => SiteController::menu_res(),
            "datos"    => $datos,
            "ruta"     => self::$path
        ];
        Response::render($this->viewDir(__NAMESPACE__), $vista, $parametros);
    }

    public function actionPanel()
    {
        $ultimosPedidos = [];
        $totalPedidos = 0;
        try {
            $pedidos = PedidoModel::obtenerTodosAdmin();
            if (!empty($pedidos) && is_array($pedidos)) {
                $totalPedidos = count($pedidos);
                $ultimosPedidos = array_slice($pedidos, 0, 8);
            }
        } catch (\Exception $e) {}

        $this->renderAdmin('panel', [
            "titulo"         => "Panel de Administración",
            "mensaje"        => "Bienvenido al panel de control de tu tienda.",
            "ultimosPedidos" => $ultimosPedidos,
            "totalPedidos"   => $totalPedidos
        ]);
    }

    /* ================= PRODUCTOS ================= */

    public function actionProductos()
    {
        $this->renderAdmin('productos', [
            "titulo"    => "Gestión de Productos",
            "productos" => ProductoModel::obtenerProductosConStock()
        ]);
    }

    public function actionCrearProducto()
    {
        $this->renderAdmin('form_producto', [
            "titulo"     => "Nuevo Producto",
            "categorias" => CategoriaModel::obtenerTodasCategorias()
        ]);
    }

    public function actionEditarProducto()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $producto = ($id > 0) ? ProductoModel::obtenerConStockPorId($id) : null;

        $this->renderAdmin('form_producto', [
            "titulo"     => "Editar Producto",
            "producto"   => $producto,
            "categorias" => CategoriaModel::obtenerTodasCategorias()
        ]);
    }

    public function actionGuardarProducto()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . self::$path . "admin/productos");
            exit();
        }

        $id            = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $nombre        = trim($_POST['nombre'] ?? '');
        $precio        = (float)($_POST['precio'] ?? 0);
        $stockCantidad = (int)($_POST['stock'] ?? 0);
        $idCategoria   = (int)($_POST['id_categoria'] ?? 0);

        if ($nombre === '' || $precio <= 0 || $stockCantidad < 0 || $idCategoria <= 0) {
            die('Todos los campos son obligatorios y deben contener valores válidos.');
        }

        if (!CategoriaModel::existeCategoria($idCategoria)) {
            die('La categoría seleccionada no existe.');
        }

        if ($id !== null && !ProductoModel::existeProducto($id)) {
            die('El producto que intentás editar no existe.');
        }

        // Validación segura de imagen
        $imagen = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
            $mime = mime_content_type($_FILES['imagen']['tmp_name']);
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));

            if (!in_array($mime, $permitidos, true) || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                die('Formato de imagen no válido. Solo se permiten JPG, PNG o WEBP.');
            }

            if ($_FILES['imagen']['size'] > 5 * 1024 * 1024) {
                die('La imagen supera el tamaño máximo permitido (5 MB).');
            }

            $nombreArchivo = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destino = __DIR__ . '/../../public/img/productos/' . $nombreArchivo;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                $imagen = 'productos/' . $nombreArchivo;
            }
        }

        ProductoModel::guardarProductoConStock([
            'nombre'       => $nombre,
            'precio'       => $precio,
            'id_categoria' => $idCategoria,
            'stock'        => $stockCantidad,
            'imagen'       => $imagen
        ], $id);

        header("Location: " . self::$path . "admin/productos");
        exit();
    }

    public function actionEliminarProducto()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            ProductoModel::eliminarProductoConStock($id);
        }

        header("Location: " . self::$path . "admin/productos");
        exit();
    }

    /* ================= USUARIOS ================= */

    public function actionUsuarios()
    {
        $this->renderAdmin('usuarios', [
            "titulo"   => "Gestión de Usuarios",
            "usuarios" => UserModel::obtenerTodosDesc()
        ]);
    }

    public function actionCrearUsuario()
    {
        $this->renderAdmin('form_usuario', [
            "titulo" => "Nuevo Usuario"
        ]);
    }

    public function actionEditarUsuario()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $usuario = ($id > 0) ? UserModel::obtenerPorId($id) : null;

        $this->renderAdmin('form_usuario', [
            "titulo"  => "Editar Usuario",
            "usuario" => $usuario
        ]);
    }

    public function actionGuardarUsuario()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id        = !empty($_POST['id']) ? (int)$_POST['id'] : null;
            $nombre    = trim($_POST['nombre'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $password  = $_POST['password'] ?? '';
            $direccion = trim($_POST['direccion'] ?? '');
            $telefono  = trim($_POST['telefono'] ?? '');
            $rol       = $_POST['rol'] ?? 0;

            if ($nombre === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['admin_mensaje'] = ['tipo' => 'danger', 'texto' => 'Ingresá un nombre y un correo electrónico válido.'];
                header("Location: " . self::$path . "admin/usuarios");
                exit();
            }

            if ($id === null && $password === '') {
                $_SESSION['admin_mensaje'] = ['tipo' => 'danger', 'texto' => 'La contraseña es obligatoria al crear un usuario nuevo.'];
                header("Location: " . self::$path . "admin/usuarios");
                exit();
            }

            $existente = UserModel::findEmail($email);
            if ($existente && ($id === null || (int)$existente->id !== (int)$id)) {
                $_SESSION['admin_mensaje'] = ['tipo' => 'danger', 'texto' => "El correo '{$email}' ya está registrado en otra cuenta."];
                header("Location: " . self::$path . "admin/usuarios");
                exit();
            }

            $datosUsuario = [
                'nombre'    => $nombre,
                'email'     => $email,
                'password'  => $password,
                'direccion' => $direccion,
                'telefono'  => $telefono,
                'rol'       => $rol
            ];

            UserModel::guardarUsuarioAdmin($datosUsuario, $id);
            $_SESSION['admin_mensaje'] = [
                'tipo'  => 'success',
                'texto' => $id ? 'Usuario actualizado correctamente.' : 'Usuario creado correctamente.'
            ];
        }

        header("Location: " . self::$path . "admin/usuarios");
        exit();
    }

    public function actionEliminarUsuario()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $idSesion = (int)($_SESSION['ADMIN']['id'] ?? $_SESSION['ADMIN']['id_usuario'] ?? 0);

        if ($id > 0 && $id === $idSesion) {
            $_SESSION['admin_mensaje'] = ['tipo' => 'danger', 'texto' => 'No podés eliminar tu propia cuenta mientras tenés la sesión activa.'];
        } elseif ($id > 0) {
            $eliminado = UserModel::eliminarUsuario($id);
            if ($eliminado) {
                $_SESSION['admin_mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario eliminado correctamente.'];
            } else {
                $_SESSION['admin_mensaje'] = ['tipo' => 'danger', 'texto' => 'No se puede eliminar este usuario porque tiene pedidos históricos asociados.'];
            }
        }

        header("Location: " . self::$path . "admin/usuarios");
        exit();
    }

    /* ================= PEDIDOS ================= */

    public function actionPedidos()
    {
        $this->renderAdmin('pedidos', [
            "titulo"  => "Gestión de Pedidos",
            "pedidos" => PedidoModel::obtenerTodosAdmin()
        ]);
    }

    public function actionDetallePedido()
    {
        $pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $pedido = null;
        $detalles = [];

        if ($pedido_id > 0) {
            $pedido = PedidoModel::obtenerPedidoConCliente($pedido_id);
            $detalles = PedidoModel::obtenerDetallesPorPedidoId($pedido_id);
        }

        $this->renderAdmin('detallepedido', [
            "titulo"   => "Detalle del Pedido #" . ($pedido_id ?: ''),
            "pedido"   => $pedido,
            "detalles" => $detalles
        ]);
    }

    public function actionActualizarEstadoPedido()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pedido_id = isset($_POST['pedido_id']) ? (int)$_POST['pedido_id'] : 0;
            $nuevo_estado = trim($_POST['estado'] ?? 'Pendiente');

            if ($pedido_id > 0) {
                $res = PedidoModel::actualizarEstadoConStock($pedido_id, $nuevo_estado);

                if (empty($res['status'])) {
                    $_SESSION['admin_mensaje'] = [
                        'tipo'  => 'danger',
                        'texto' => htmlspecialchars($res['error'] ?? "No se pudo actualizar el estado del pedido #{$pedido_id}.")
                    ];
                } elseif (strcasecmp($nuevo_estado, 'Entregado') === 0) {
                    // Si se marca en estado "Entregado", se genera y envía la factura en PDF por correo al cliente
                    $envio = \app\services\FacturaService::enviarFacturaEntregado($pedido_id);
                    if ($envio['status']) {
                        $_SESSION['admin_mensaje'] = [
                            'tipo'  => 'success',
                            'texto' => "¡Estado actualizado a 'Entregado'! Se generó la factura en PDF y se envió automáticamente por correo a " . htmlspecialchars($envio['email'] ?? 'su casilla') . "."
                        ];
                    } else {
                        $_SESSION['admin_mensaje'] = [
                            'tipo'  => 'warning',
                            'texto' => "El pedido se actualizó a 'Entregado', pero ocurrió un aviso con el envío del correo: " . htmlspecialchars($envio['error'])
                        ];
                    }
                } elseif (strcasecmp($nuevo_estado, 'Cancelado') === 0) {
                    $extra = '';
                    if (strcasecmp($res['estado_anterior'] ?? '', 'Cancelado') !== 0) {
                        $aviso = \app\services\FacturaService::enviarAvisoCancelacion($pedido_id, '', 'admin');
                        if (!empty($aviso['email_cliente'])) {
                            $extra = " Se envió un aviso por correo al cliente.";
                        }
                    }
                    $_SESSION['admin_mensaje'] = [
                        'tipo'  => 'success',
                        'texto' => "El pedido #{$pedido_id} fue marcado como 'Cancelado' y se restauró el stock de sus prendas.{$extra}"
                    ];
                } else {
                    $_SESSION['admin_mensaje'] = [
                        'tipo'  => 'success',
                        'texto' => "El estado del pedido #{$pedido_id} se actualizó correctamente a '{$nuevo_estado}'."
                    ];
                }
            }

            header("Location: " . self::$path . "admin/detallePedido?id=" . $pedido_id);
            exit();
        }
    }

    public function actionEditarPedido()
    {
        $pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $pedido = null;
        $detalles = [];

        if ($pedido_id > 0) {
            $pedido = PedidoModel::obtenerPedidoConCliente($pedido_id);
            if ($pedido && in_array(strtolower($pedido->estado ?? ''), ['entregado', 'cancelado'], true)) {
                $_SESSION['admin_mensaje'] = [
                    'tipo'  => 'warning',
                    'texto' => "El pedido #{$pedido_id} ya figura como '" . htmlspecialchars($pedido->estado) . "' y está bloqueado para edición."
                ];
                header("Location: " . self::$path . "admin/detallePedido?id=" . $pedido_id);
                exit();
            }
            $detalles = PedidoModel::obtenerDetallesPorPedidoId($pedido_id);
        }

        $this->renderAdmin('form_pedido', [
            "titulo"      => "Editar Pedido #" . ($pedido_id ?: ''),
            "pedido"      => $pedido,
            "detalles"    => is_array($detalles) ? $detalles : [],
            "productos"   => ProductoModel::obtenerProductosConStock(),
            "medios_pago" => PedidoModel::obtenerMediosPago()
        ]);
    }

    public function actionGuardarPedido()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . self::$path . "admin/pedidos");
            exit();
        }

        $pedido_id    = isset($_POST['pedido_id']) ? (int)$_POST['pedido_id'] : 0;
        $direccion    = trim($_POST['direccion'] ?? '');
        $idPago       = isset($_POST['id_pago']) ? (int)$_POST['id_pago'] : 0;
        $nuevo_estado = trim($_POST['estado'] ?? 'Pendiente');

        $productosIds = $_POST['producto_id'] ?? [];
        $talles       = $_POST['talle'] ?? [];
        $colores      = $_POST['color'] ?? [];
        $cantidades   = $_POST['cantidad'] ?? [];

        $itemsNuevos = [];
        if (is_array($productosIds)) {
            foreach ($productosIds as $i => $prodId) {
                $pid  = (int)$prodId;
                $cant = isset($cantidades[$i]) ? (int)$cantidades[$i] : 0;
                if ($pid > 0 && $cant > 0) {
                    $itemsNuevos[] = [
                        'producto_id' => $pid,
                        'talle'       => trim($talles[$i] ?? ''),
                        'color'       => trim($colores[$i] ?? ''),
                        'cantidad'    => $cant
                    ];
                }
            }
        }

        $res = PedidoModel::actualizarPedidoCompleto(
            $pedido_id,
            [
                'direccion' => $direccion,
                'id_pago'   => $idPago,
                'estado'    => $nuevo_estado
            ],
            $itemsNuevos,
            false,
            null
        );

        if (empty($res['status'])) {
            $_SESSION['admin_mensaje'] = [
                'tipo'  => 'danger',
                'texto' => htmlspecialchars($res['error'] ?? "No se pudo guardar la edición del pedido #{$pedido_id}.")
            ];
            $pedidoActual = $pedido_id > 0 ? PedidoModel::obtenerPedidoConCliente($pedido_id) : null;
            $destino = ($pedidoActual && in_array(strtolower($pedidoActual->estado ?? ''), ['entregado', 'cancelado'], true))
                ? "admin/detallePedido?id="
                : "admin/editarPedido?id=";
            header("Location: " . self::$path . $destino . $pedido_id);
            exit();
        }

        if (
            strcasecmp($nuevo_estado, 'Entregado') === 0 &&
            strcasecmp($res['estado_anterior'] ?? '', 'Entregado') !== 0
        ) {
            $envio = \app\services\FacturaService::enviarFacturaEntregado($pedido_id);
            if ($envio['status']) {
                $_SESSION['admin_mensaje'] = [
                    'tipo'  => 'success',
                    'texto' => "¡Pedido #{$pedido_id} editado y marcado como 'Entregado'! Se envió la factura en PDF por correo a " . htmlspecialchars($envio['email'] ?? 'su casilla') . "."
                ];
            } else {
                $_SESSION['admin_mensaje'] = [
                    'tipo'  => 'warning',
                    'texto' => "Pedido #{$pedido_id} actualizado a 'Entregado', pero ocurrió un aviso con el envío del correo: " . htmlspecialchars($envio['error'])
                ];
            }
        } elseif (strcasecmp($nuevo_estado, 'Cancelado') === 0 && strcasecmp($res['estado_anterior'] ?? '', 'Cancelado') !== 0) {
            $aviso = \app\services\FacturaService::enviarAvisoCancelacion($pedido_id, '', 'admin');
            $extra = !empty($aviso['email_cliente']) ? " Se notificó al cliente por correo." : "";
            $_SESSION['admin_mensaje'] = [
                'tipo'  => 'success',
                'texto' => "El pedido #{$pedido_id} fue editado y cancelado correctamente (se restauró el stock de las prendas).{$extra}"
            ];
        } else {
            $_SESSION['admin_mensaje'] = [
                'tipo'  => 'success',
                'texto' => "El pedido #{$pedido_id} se actualizó correctamente."
            ];
        }

        header("Location: " . self::$path . "admin/detallePedido?id=" . $pedido_id);
        exit();
    }

    public function actionDescargarFactura()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            die('ID de pedido inválido.');
        }

        $pedido = PedidoModel::obtenerPedidoConCliente($id);
        if (!$pedido) {
            die('El pedido solicitado no fue encontrado.');
        }

        if (strcasecmp($pedido->estado ?? '', 'Entregado') !== 0) {
            $_SESSION['admin_mensaje'] = [
                'tipo'  => 'warning',
                'texto' => "No se puede descargar la factura del pedido #{$id} porque su estado actual es '" . htmlspecialchars($pedido->estado ?? 'Desconocido') . "'. La factura solo se emite para pedidos entregados."
            ];
            header("Location: " . self::$path . "admin/detallePedido?id=" . $id);
            exit();
        }

        $detalles = PedidoModel::obtenerDetallesPorPedidoId($id);
        if (!is_array($detalles)) {
            $detalles = [];
        }

        $pdfBinario = \app\services\FacturaService::generarPDF($pedido, $detalles);

        $nombreArchivo = 'Factura_Pedido_' . $id . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nombreArchivo . '"');
        header('Content-Length: ' . strlen($pdfBinario));
        echo $pdfBinario;
        exit();
    }

    public function actionLogin()
    {
        if (SessionController::adminVerificacion() === 'Online') {
            header("Location: " . self::$path . "admin/panel");
            exit();
        }

        $error = null;
        $mensajeExito = isset($_GET['recuperado'])
            ? "¡Contraseña actualizada! Ya podés iniciar sesión en el panel administrador."
            : null;
        $emailIngresado = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emailIngresado = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($emailIngresado !== '' && $password !== '') {
                $admin = UserModel::loginAdmin($emailIngresado, $password);
                if ($admin && SessionController::setAdminSessionData($admin)) {
                    header("Location: " . self::$path . "admin/panel");
                    exit();
                } else {
                    $error = "Correo o contraseña incorrectos, o la cuenta no tiene permisos de administrador.";
                }
            } else {
                $error = "Por favor completá todos los campos.";
            }
        }

        Response::render($this->viewDir(__NAMESPACE__), 'loguin', [
            "error"        => $error,
            "mensajeExito" => $mensajeExito,
            "email"        => $emailIngresado,
            "ruta"         => self::$path
        ]);
    }

    public function actionRecuperar()
    {
        if (SessionController::adminVerificacion() === 'Online') {
            header("Location: " . self::$path . "admin/panel");
            exit();
        }

        if (isset($_GET['reiniciar'])) {
            unset($_SESSION['admin_recuperar_codigo']);
            header("Location: " . self::$path . "admin/recuperar");
            exit();
        }

        $resultado = PasswordRecoveryService::procesar([
            'sessionKey'   => 'admin_recuperar_codigo',
            'onlyAdmin'    => true,
            'contextLabel' => 'Recuperación de Contraseña - Panel Administrador'
        ]);

        if (!empty($resultado['completado'])) {
            header("Location: " . self::$path . "admin/login?recuperado=1");
            exit();
        }

        Response::render($this->viewDir(__NAMESPACE__), 'recuperar', [
            "error"          => $resultado['error'],
            "mensajeExito"   => $resultado['mensajeExito'],
            "paso"           => $resultado['paso'],
            "emailRecuperar" => $resultado['emailRecuperar'],
            "ruta"           => self::$path
        ]);
    }

    public function actionLogout()
    {
        unset($_SESSION['ADMIN'], $_SESSION['admin_mensaje'], $_SESSION['admin_recuperar_codigo']);
        $_SESSION['ADMIN_STATUS'] = false;

        header("Location: " . self::$path . "admin/login");
        exit();
    }

    /* ================= VISTA PREVIA TIENDA (SOLO LECTURA) ================= */

    public function actionTienda()
    {
        $categoriaId = $_GET['categoria'] ?? null;
        $buscar = trim($_GET['buscar'] ?? '');

        $categorias = CategoriaModel::obtenerTodasCategorias();
        $todosLosProductos = ProductoModel::obtenerTodos();
        $productos = [];

        if (!empty($todosLosProductos)) {
            foreach ($todosLosProductos as $prod) {
                $catProd = $prod->id_categoria ?? $prod->categoria_id ?? null;
                $nombreProd = $prod->nombre_prenda ?? '';

                if ($categoriaId && $catProd != $categoriaId) {
                    continue;
                }
                if ($buscar !== '' && stripos($nombreProd, $buscar) === false) {
                    continue;
                }
                $productos[] = $prod;
            }
        }

        Response::render($this->viewDir(__NAMESPACE__), 'tienda', [
            "productos"  => $productos,
            "categorias" => $categorias,
            "buscar"     => $buscar,
            "ruta"       => self::$path
        ]);
    }

    public function actionTiendaDetalle($id_producto = 0)
    {
        $id_producto = (int)$id_producto;
        $producto = $id_producto > 0 ? ProductoModel::obtenerConStockPorId($id_producto) : null;

        Response::render($this->viewDir(__NAMESPACE__), 'tienda_detalle', [
            "producto" => $producto,
            "ruta"     => self::$path
        ]);
    }
}