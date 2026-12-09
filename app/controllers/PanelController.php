<?php

namespace app\controllers;

use \Controller;

class PanelController extends Controller
{
    public function actionIndex($var = null)
    {
        static::path();
        header("Location: " . self::$path . "admin/panel");
        exit();
    }

    public function actionAdmin($var = null)
    {
        static::path();
        header("Location: " . self::$path . "admin/panel");
        exit();
    }
}
