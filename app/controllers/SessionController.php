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