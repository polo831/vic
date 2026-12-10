<?php

namespace app\controllers;

use Controller;
use Response;
use DataBase;
use app\models\UserModel;
use app\models\PedidoModel;

class PerfilController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function actionIndex($var = null)
    {
        SessionController::onlyUsers();
        static::path();
        // Priorizamos 'id' que es el nombre real de la columna en tu BD
        $idUsuario = $_SESSION['USER']['id'] ?? $_SESSION['USER']['id_usuario'] ?? null;

        if (!$idUsuario) {
            header("Location: " . self::$path . "auth/login");
            exit();
        }

        $ruta = self::$path;
        $usuario = UserModel::obtenerPorId($idUsuario);
        $pedidos = PedidoModel::obtenerPorUsuario($idUsuario);
        $mediosPago = PedidoModel::obtenerMediosPago();

        $exito = $_SESSION['perfil_exito'] ?? null;
        $error = $_SESSION['perfil_error'] ?? null;
        unset($_SESSION['perfil_exito'], $_SESSION['perfil_error']);

        $datos = [
            "titulo"      => "Mi Perfil",
            "usuario"     => $usuario,
            "pedidos"     => $pedidos,
            "medios_pago" => $mediosPago,
            "exito"       => $exito,
            "error"       => $error
        ];

        $head = SiteController::head();
        $topbar = SiteController::topbar();

        require_once APP_PATH . "views/auth/perfil.php";
    }

    public function actionActualizar($var = null)
    {
        SessionController::onlyUsers();
        static::path();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $idUsuario = $_SESSION['USER']['id'] ?? $_SESSION['USER']['id_usuario'] ?? null;

        if (!$idUsuario) {
            header("Location: " . self::$path . "auth/login");
            exit();
        }

        $usuario = UserModel::obtenerPorId($idUsuario);
        if (!$usuario) {
            header("Location: " . self::$path . "auth/login");
            exit();
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        $passActual = $_POST['password_actual'] ?? '';
        $passNueva  = $_POST['password_nueva'] ?? '';
        $passConf   = $_POST['password_confirmar'] ?? '';

        $error = null;
        $exito = null;

        if (empty($nombre) || empty($apellido) || empty($direccion) || empty($telefono)) {
            $error = "Por favor completa todos los campos personales obligatorios.";
        } else {
            // Verificar si se solicitó cambio de contraseña
            $quiereCambiarPass = (!empty($passActual) || !empty($passNueva) || !empty($passConf));
            $passwordActualizado = false;

            if ($quiereCambiarPass) {
                if (empty($passActual) || empty($passNueva) || empty($passConf)) {
                    $error = "Para cambiar la contraseña debes ingresar la contraseña actual, la nueva y confirmarla.";
                } elseif (!password_verify($passActual, $usuario->password)) {
                    $error = "La contraseña actual ingresada es incorrecta.";
                } elseif ($passNueva !== $passConf) {
                    $error = "Las nuevas contraseñas no coinciden.";
                } else {
                    $patron_seguridad = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
                    if (!preg_match($patron_seguridad, $passNueva)) {
                        $error = "La nueva contraseña debe tener al menos 8 caracteres, una letra mayúscula, un número y un símbolo especial.";
                    } else {
                        $nuevoHash = password_hash($passNueva, PASSWORD_DEFAULT);
                        UserModel::actualizarPasswordPorId($idUsuario, $nuevoHash);
                        $passwordActualizado = true;
                    }
                }
            }

            if (!$error) {
                $nombreCompleto = trim($nombre . ' ' . $apellido);
                $actualizado = UserModel::actualizarPerfil($idUsuario, $nombreCompleto, $direccion, $telefono);

                if ($actualizado || $passwordActualizado) {
                    $_SESSION['USER']['name'] = $nombreCompleto;
                    $mensaje = "¡Tus datos han sido actualizados con éxito!";
                    if ($passwordActualizado) {
                        $mensaje .= " Además, tu contraseña fue cambiada correctamente.";
                    }
                    $exito = $mensaje;
                } else {
                    $error = "No se realizaron modificaciones en los datos.";
                }
            }
        }

        if ($error) {
            $_SESSION['perfil_error'] = $error;
        }
        if ($exito) {
            $_SESSION['perfil_exito'] = $exito;
        }

        header("Location: " . self::$path . "perfil");
        exit();
    }

    public function actionDescargarFactura()
    {
        SessionController::onlyUsers();
        $idUsuario = $_SESSION['USER']['id'] ?? $_SESSION['USER']['id_usuario'] ?? null;
        $idPedido = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$idUsuario || $idPedido <= 0) {
            static::path();
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $pedido = PedidoModel::obtenerPedidoConCliente($idPedido);
        // Validar que el pedido pertenezca al usuario en sesión
        if (!$pedido || (int)($pedido->id_usuario ?? 0) !== (int)$idUsuario) {
            die('No tienes permiso para descargar esta factura.');
        }

        if (strcasecmp($pedido->estado ?? '', 'Entregado') !== 0) {
            static::path();
            $_SESSION['perfil_error'] = "La factura del pedido #{$idPedido} solo está disponible cuando el pedido figura como 'Entregado'.";
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $detalles = PedidoModel::obtenerDetallesPorPedidoId($idPedido);
        if (!is_array($detalles)) {
            $detalles = [];
        }

        $pdfBinario = \app\services\FacturaService::generarPDF($pedido, $detalles);

        $nombreArchivo = 'Factura_Pedido_' . $idPedido . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nombreArchivo . '"');
        header('Content-Length: ' . strlen($pdfBinario));
        echo $pdfBinario;
        exit();
    }

    public function actionEditarPedido()
    {
        SessionController::onlyUsers();
        static::path();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $idUsuario = $_SESSION['USER']['id'] ?? $_SESSION['USER']['id_usuario'] ?? null;
        $idPedido  = isset($_POST['pedido_id']) ? (int)$_POST['pedido_id'] : 0;

        if (!$idUsuario || $idPedido <= 0) {
            $_SESSION['perfil_error'] = "Pedido inválido.";
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $direccion = trim($_POST['direccion'] ?? '');
        $idPago    = isset($_POST['id_pago']) ? (int)$_POST['id_pago'] : 0;

        $productosIds = $_POST['producto_id'] ?? [];
        $talles       = $_POST['talle'] ?? [];
        $colores      = $_POST['color'] ?? [];
        $cantidades   = $_POST['cantidad'] ?? [];

        $itemsNuevos = [];
        if (is_array($productosIds)) {
            foreach ($productosIds as $i => $prodId) {
                $pid = (int)$prodId;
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
            $idPedido,
            [
                'direccion' => $direccion,
                'id_pago'   => $idPago,
                'estado'    => 'Pendiente'
            ],
            $itemsNuevos,
            true,
            (int)$idUsuario
        );

        if (!empty($res['status'])) {
            $_SESSION['perfil_exito'] = "El pedido #{$idPedido} fue actualizado correctamente.";
        } else {
            $_SESSION['perfil_error'] = $res['error'] ?? "No se pudo actualizar el pedido.";
        }

        header("Location: " . self::$path . "perfil");
        exit();
    }

    public function actionCancelarPedido()
    {
        SessionController::onlyUsers();
        static::path();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $idUsuario = $_SESSION['USER']['id'] ?? $_SESSION['USER']['id_usuario'] ?? null;
        $idPedido  = isset($_POST['pedido_id']) ? (int)$_POST['pedido_id'] : 0;
        $motivo    = mb_substr(trim($_POST['motivo'] ?? ''), 0, 300);

        if (!$idUsuario || $idPedido <= 0) {
            $_SESSION['perfil_error'] = "Pedido inválido.";
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $pedido = PedidoModel::obtenerPedidoConCliente($idPedido);
        if (!$pedido || (int)($pedido->id_usuario ?? 0) !== (int)$idUsuario) {
            $_SESSION['perfil_error'] = "No tienes permiso para cancelar este pedido.";
            header("Location: " . self::$path . "perfil");
            exit();
        }

        if (strcasecmp($pedido->estado ?? '', 'Pendiente') !== 0) {
            $_SESSION['perfil_error'] = "Solo se pueden cancelar desde la web los pedidos en estado 'Pendiente'. Si ya está en preparación o enviado, comunicate con el local.";
            header("Location: " . self::$path . "perfil");
            exit();
        }

        $res = PedidoModel::actualizarEstadoConStock($idPedido, 'Cancelado');
        if (!empty($res['status'])) {
            $envio = \app\services\FacturaService::enviarAvisoCancelacion($idPedido, $motivo, 'cliente');
            $mensaje = "Tu pedido #{$idPedido} fue cancelado correctamente y el stock fue restaurado.";
            if (!empty($envio['status'])) {
                $mensaje .= " Enviamos el aviso por correo electrónico.";
            }
            $_SESSION['perfil_exito'] = $mensaje;
        } else {
            $_SESSION['perfil_error'] = $res['error'] ?? "No se pudo cancelar el pedido.";
        }

        header("Location: " . self::$path . "perfil");
        exit();
    }
}