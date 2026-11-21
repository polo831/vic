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
    }

    public static function sessionVerificacion()
    {
        self::setSession();

        if (!empty($_SESSION['SESSION']['STATUS']) && $_SESSION['SESSION']['STATUS'] === true) {
            return 'Online';
        }
        return 'OffLine';
    }

    public static function setSessionData($userEmailOrID)
    {
        self::setSession();
        $usuario = UserModel::findEmail($userEmailOrID);

        if ($usuario && isset($usuario->id)) {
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

    public static function getType()
    {
        return $_SESSION['USER']['rol'] ?? 0;
    }

    public static function onlyAdmins()
    {
        static::path();
        self::$sessionStatus = self::sessionVerificacion();
        $rolSesion = $_SESSION['USER']['rol'] ?? null;
        $esAdmin = ($rolSesion == 1 || $rolSesion === 'admin');

        if (self::$sessionStatus !== 'Online' || !$esAdmin) {
            header("Location: " . self::$path . "auth/login");
            exit();
        }
        return true;
    }

    public static function onlyUsers()
    {
        static::path();
        self::$sessionStatus = self::sessionVerificacion();

        if (self::$sessionStatus !== 'Online') {
            header("Location: " . self::$path . "auth/login");
            exit();
        }
        return true;
    }

    public static function onlyLogin()
    {
        return self::onlyUsers();
    }
}