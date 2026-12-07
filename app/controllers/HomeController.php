<?php

namespace app\controllers;

use \Controller;
use \Response;
use \DataBase;
use app\models\UserModel;
use app\models\ProductoModel;
use app\models\CategoriaModel;

class HomeController extends Controller
{

    // Constructor
    public function __construct()
    {
        self::$sessionStatus = SessionController::sessionVerificacion();
    }

    public function actionIndex($var = null)
    {
        SessionController::onlyUsers();
        static::path();
        /*sirve para no usar tantos ../ */
        $ruta = self::$path;

        /*traer categorias de bd para no hardcodear*/
        $categorias = CategoriaModel::obtenerTodasCategorias();

        // 1. Capturamos búsqueda o categoría seleccionada desde la URL
        $categoriaSeleccionada = $_GET['categoria'] ?? null;
        $terminoBusqueda = trim($_GET['buscar'] ?? '');

        // 2. Evaluamos si hay búsqueda activa, filtro por categoría o todos los productos
        if (!empty($terminoBusqueda)) {
            $productos = ProductoModel::buscarPorNombre($terminoBusqueda);
        } elseif ($categoriaSeleccionada) {
            $productos = ProductoModel::obtenerPorCategoria($categoriaSeleccionada);
        } else {
            $productos = ProductoModel::obtenerTodos();
        }

        $nombre_de_archivoDeVista = 'home';
       $parametros_de_vista = [
            "head" => SiteController::head(),
            "header" => SiteController::header(),
            "topbar" => SiteController::topbar(),
            "menu" => SiteController::menu(),
            "menu_res" => SiteController::menu_res(),
            "productos" => $productos,
            "ruta"=>$ruta,
            "categorias"=>$categorias,
            "js" => self::loadJS(["path" => self::$path], 'carrito'),
        ];
        
        Response::render($this->viewDir(__NAMESPACE__), $nombre_de_archivoDeVista, $parametros_de_vista);
    }

    public function actionCambios($var = null)
    {
        static::path();
        $ruta = self::$path;

        $nombre_de_archivoDeVista = 'cambios';
        $parametros_de_vista = [
            "head"     => SiteController::head(),
            "topbar"   => SiteController::topbar(),
            "ruta"     => $ruta,
            "titulo"   => "Cambios & Devoluciones - Nova Void"
        ];

        Response::render($this->viewDir(__NAMESPACE__), $nombre_de_archivoDeVista, $parametros_de_vista);
    }
}