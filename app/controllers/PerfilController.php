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
        // Priorizamos 'id' que es el nombre real de la columna en tu BD
        $idUsuario = $_SESSION['USER']['id'] ?? $_SESSION['USER']['id_usuario'] ?? null;

        if (!$idUsuario) {
            header("Location: /novavoid-new2/public/auth/login");
            exit();
        }

        static::path();
        $ruta = self::$path;
        $usuario = UserModel::obtenerPorId($idUsuario);
        $pedidos = PedidoModel::obtenerPorUsuario($idUsuario);

        $exito = $_SESSION['perfil_exito'] ?? null;
        $error = $_SESSION['perfil_error'] ?? null;
        unset($_SESSION['perfil_exito'], $_SESSION['perfil_error']);

        $datos = [
            "titulo"   => "Mi Perfil",
            "usuario"  => $usuario,
            "pedidos"  => $pedidos,
            "exito"    => $exito,
            "error"    => $error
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
            header("Location: /novavoid-new2/public/auth/login");
            exit();
        }

        $usuario = UserModel::obtenerPorId($idUsuario);
        if (!$usuario) {
            header("Location: /novavoid-new2/public/auth/login");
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
}