<?php 
namespace app\controllers;

use \Controller;
use app\models\UserModel;

class SessionController extends Controller
{
    private static function setSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['SESSION']['STATUS'])) {
            $_SESSION['SESSION']['STATUS'] = false;
        }
        if (!isset($_SESSION['ADMIN_STATUS'])) {
            $_SESSION['ADMIN_STATUS'] = false;
        }
    }

    public static function sessionVerificacion()
    {
        self::setSession();

        if (!empty($_SESSION['SESSION']['STATUS']) && $_SESSION['SESSION']['STATUS'] === true) {
            return 'Online';
        }
        return 'OffLine';
    }

    public static function adminVerificacion()
    {
        self::setSession();

        $rolAdmin = $_SESSION['ADMIN']['rol'] ?? null;
        if (!empty($_SESSION['ADMIN_STATUS']) && $_SESSION['ADMIN_STATUS'] === true && ($rolAdmin == 1 || $rolAdmin === 'admin')) {
            return 'Online';
        }
        return 'OffLine';
    }

    public static function setSessionData($userEmailOrID)
    {
        self::setSession();
        $usuario = is_object($userEmailOrID) ? $userEmailOrID : UserModel::findEmail($userEmailOrID);

        if ($usuario && isset($usuario->id) && (int)$usuario->rol === 0) {
            $_SESSION['SESSION']['STATUS'] = true;
            $_SESSION['USER']['name']       = $usuario->nombre;
            $_SESSION['USER']['mail']       = $usuario->email;
            $_SESSION['USER']['id_usuario'] = (int) $usuario->id;
            $_SESSION['USER']['id']         = (int) $usuario->id;
            $_SESSION['USER']['rol']        = (int) $usuario->rol;
            return true;
        }

        return false;
    }

    public static function setAdminSessionData($userEmailOrID)
    {
        self::setSession();
        $usuario = is_object($userEmailOrID) ? $userEmailOrID : UserModel::findEmail($userEmailOrID);

        if ($usuario && isset($usuario->id) && ($usuario->rol == 1 || $usuario->rol === 'admin')) {
            $_SESSION['ADMIN_STATUS']        = true;
            $_SESSION['ADMIN']['name']       = $usuario->nombre;
            $_SESSION['ADMIN']['mail']       = $usuario->email;
            $_SESSION['ADMIN']['id_usuario'] = (int) $usuario->id;
            $_SESSION['ADMIN']['id']         = (int) $usuario->id;
            $_SESSION['ADMIN']['rol']        = (int) $usuario->rol;
            return true;
        }

        return false;
    }

    public static function getType()
    {
        return $_SESSION['USER']['rol'] ?? 0;
    }

    public static function onlyAdmins()
    {
        static::path();
        if (self::adminVerificacion() !== 'Online') {
            header("Location: " . self::$path . "admin/login");
            exit();
        }
        return true;
    }

    public static function limpiarRutaRetorno(?string $ruta): ?string
    {
        if ($ruta === null) {
            return null;
        }
        $limpia = trim($ruta, " \t\n\r\0\x0B/");
        if ($limpia === '' || !preg_match('#^[a-zA-Z0-9_\/\-]+$#', $limpia)) {
            return null;
        }
        $lower = strtolower($limpia);
        if ($lower === 'auth' || strpos($lower, 'auth/') === 0 || $lower === 'admin' || strpos($lower, 'admin/') === 0) {
            return null;
        }
        return $limpia;
    }

    public static function guardarRutaPendiente(?string $ruta): void
    {
        self::setSession();
        $limpia = self::limpiarRutaRetorno($ruta);
        if ($limpia !== null) {
            $_SESSION['redirect_after_login'] = $limpia;
        }
    }

    public static function onlyUsers()
    {
        static::path();
        self::$sessionStatus = self::sessionVerificacion();

        if (self::$sessionStatus !== 'Online') {
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['url'])) {
                self::guardarRutaPendiente((string)$_GET['url']);
            }
            $urlActual = strtolower((string)($_GET['url'] ?? ''));
            $param = (strpos($urlActual, 'carrito') !== false) ? '?compra=1' : '?requiere=1';
            header("Location: " . self::$path . "auth/login" . $param);
            exit();
        }
        return true;
    }

    public static function onlyLogin()
    {
        return self::onlyUsers();
    }
}