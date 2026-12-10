<?php

namespace app\controllers;

use \Controller;
use \Response;
use \DataBase;
use app\models\UserModel;
use app\services\PasswordRecoveryService;

class AuthController extends Controller
{
    // Constructor
    public function __construct()
    {
        self::$sessionStatus = SessionController::sessionVerificacion();
    }
public function actionLogin() {
        if (isset($_GET['volver'])) {
            SessionController::guardarRutaPendiente((string)$_GET['volver']);
        }

        /* 1. Si ya tiene sesión de cliente iniciada, redirigir a su destino o a la tienda */
        if (self::$sessionStatus === "Online") {
            static::path();
            $destino = SessionController::limpiarRutaRetorno($_SESSION['redirect_after_login'] ?? null) ?? 'home';
            unset($_SESSION['redirect_after_login']);
            header("Location: " . self::$path . $destino);
            exit();
        }

        $error = null;
        $mensajeExito = null;
        $mensajeInfo = null;
        if (isset($_GET['registrado'])) {
            $mensajeExito = "¡Registro exitoso! Ya puedes iniciar sesión.";
        } elseif (isset($_GET['recuperado'])) {
            $mensajeExito = "¡Contraseña actualizada! Te enviamos un correo de confirmación.";
        } elseif (isset($_GET['compra'])) {
            $mensajeInfo = "Iniciá sesión o registrate para iniciar tu compra.";
        } elseif (isset($_GET['requiere'])) {
            $mensajeInfo = "Iniciá sesión con tu cuenta para acceder a esta sección.";
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (!empty($email) && !empty($password)) {
                $usuario = UserModel::login($email, $password);
                if ($usuario) {
                    static::path();

                    if (isset($usuario->rol) && ($usuario->rol == 1 || $usuario->rol === 'admin')) {
                        if (SessionController::setAdminSessionData($usuario) === true) {
                            unset($_SESSION['redirect_after_login']);
                            header("Location: " . self::$path . "admin/panel");
                            exit();
                        }
                    } else {
                        if (SessionController::setSessionData($email) === true) {
                            $destino = SessionController::limpiarRutaRetorno($_SESSION['redirect_after_login'] ?? null) ?? 'home';
                            unset($_SESSION['redirect_after_login']);
                            header("Location: " . self::$path . $destino);
                            exit();
                        }
                    }
                } else {
                    $error = "Correo electrónico o contraseña incorrectos.";
                }
            } else {
                $error = "Por favor completa todos los campos.";
            }
        }

        static::path();
        $nombre_de_archivoDeVista = 'login';
        $parametros_de_vista = [
            "head" => SiteController::head(),
            "header" => SiteController::header(),
            "topbar" => SiteController::topbar(),
            "menu" => SiteController::menu(),
            "menu_res" => SiteController::menu_res(),
            "error" => $error,
            "mensajeExito" => $mensajeExito,
            "mensajeInfo" => $mensajeInfo,
            "ruta" => self::$path,
        ];
        
        Response::render($this->viewDir(__NAMESPACE__), $nombre_de_archivoDeVista, $parametros_de_vista);
    }

    /*registrar*/
    public function actionRegister() {
        if (self::$sessionStatus === "Online") {
            static::path();
            header("Location: " . self::$path . "home");
            exit();
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $direccion = trim($_POST['direccion'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');

            if (!empty($nombre) && !empty($apellido) && !empty($email) && !empty($password) && !empty($confirm_password) && !empty($direccion) && !empty($telefono)) {
                
                // 1. Validar que las contraseñas coincidan
                if ($password !== $confirm_password) {
                    $error = "Las contraseñas no coinciden.";
                } else {
                    // 2. Validar requisitos de seguridad (Mínimo 8 caracteres, 1 mayúscula, 1 número, 1 símbolo)
                    $patron_seguridad = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
                    if (!preg_match($patron_seguridad, $password)) {
                        $error = "La contraseña debe tener al menos 8 caracteres, una letra mayúscula, un número y un símbolo especial.";
                    } else {
                        // Concatenar nombre y apellido para guardar el nombre completo
                        $nombreCompleto = trim($nombre . ' ' . $apellido);

                        // 3. Registrar en el modelo
                        $exito = UserModel::registrar($nombreCompleto, $email, $password, $direccion, $telefono);

                        if ($exito) {
                            static::path();
                            $ruta = self::$path.'auth/login?registrado=1';
                            header("Location: $ruta");
                            exit();
                        } else {
                            $error = "El correo electrónico ya está registrado o hubo un error.";
                        }
                    }
                }
            } else {
                $error = "Por favor completa todos los campos.";
            }
        }

        static::path();
        $nombre_de_archivoDeVista = 'registro';
        $parametros_de_vista = [
            "head" => SiteController::head(),
            "header" => SiteController::header(),
            "topbar" => SiteController::topbar(),
            "menu" => SiteController::menu(),
            "menu_res" => SiteController::menu_res(),
            "error" => $error,
            "ruta" => self::$path,
        ];
        Response::render($this->viewDir(__NAMESPACE__), $nombre_de_archivoDeVista, $parametros_de_vista);
    }

    /*cerrar sesion de cliente sin cerrar una posible sesion admin activa*/
    public function actionLogout(){
        unset(
            $_SESSION['USER'],
            $_SESSION['carrito'],
            $_SESSION['recuperar_codigo'],
            $_SESSION['perfil_exito'],
            $_SESSION['perfil_error'],
            $_SESSION['error_checkout']
        );
        $_SESSION['SESSION']['STATUS'] = false;

        static::path();
        $ruta = self::$path.'auth/login';
        header("Location: $ruta");
        exit();
    }

    public function actionRecuperar() {
        return $this->actionProcesarRecuperar();
    }

    /*recuperar contraseña en 2 pasos: 1. Envío de código OTP por email; 2. Validación de código y cambio de contraseña*/
    public function actionProcesarRecuperar() {
        // Reiniciar proceso si se solicita
        if (isset($_GET['reiniciar'])) {
            unset($_SESSION['recuperar_codigo']);
            static::path();
            header("Location: " . self::$path . "auth/procesarRecuperar");
            exit();
        }

        $resultado = PasswordRecoveryService::procesar([
            'sessionKey'   => 'recuperar_codigo',
            'onlyAdmin'    => false,
            'contextLabel' => 'Recuperación de Contraseña'
        ]);

        if (!empty($resultado['completado'])) {
            static::path();
            $ruta = self::$path . 'auth/login?recuperado=1';
            header("Location: $ruta");
            exit();
        }

        static::path();
        $nombre_de_archivoDeVista = 'recuperar';
        $parametros_de_vista = [
            "head" => SiteController::head(),
            "header" => SiteController::header(),
            "topbar" => SiteController::topbar(),
            "menu" => SiteController::menu(),
            "menu_res" => SiteController::menu_res(),
            "error" => $resultado['error'],
            "mensajeExito" => $resultado['mensajeExito'],
            "paso" => $resultado['paso'],
            "emailRecuperar" => $resultado['emailRecuperar'],
            "ruta" => self::$path,
        ];
        Response::render($this->viewDir(__NAMESPACE__), $nombre_de_archivoDeVista, $parametros_de_vista);
    }
}