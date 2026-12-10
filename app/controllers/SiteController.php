<?php 
namespace app\controllers;
use \Controller;

class SiteController extends Controller
{
    // Constructor
    public function __construct(){
        self::$sessionStatus = SessionController::sessionVerificacion();
    }

	public static function head(){
		static::ruta();
		$camino = self::$ruta;
		$camino = str_replace('&', '', $camino);
		$head = file_get_contents(APP_PATH.'/views/inc/head.php');
		$head = str_replace('#PATH#', $camino, $head);
		return $head;
	}

	public static function menu() {
	    static::path();
	    $menu = file_get_contents(APP_PATH . '/views/inc/menu-usuario.php');

	    // Obtener el número del mes actual
	    $numero_mes = date('n'); // 1-12
	    $arr = array(
	        "#PATH#" => self::$path,
	        "#MES_NUMERO#" => $numero_mes, // Agregar el número del mes
	    );

	    $menu = strtr($menu, $arr);
	    return $menu;
	}


    public static function menu_res(){
		static::path();
	    $menu = file_get_contents(APP_PATH.'/views/inc/menu-usuario-res.php');
		
		$arr = array(
		    "#PATH#" 	=> self::$path,
		);
		$menu = strtr($menu,$arr);
		return $menu;
	}


	public static function header($from_request = null){
	}

	public static function topbar() {
	    static::path();
	    
	    $filePath = APP_PATH . '/views/inc/topbar.php';
	    if (!file_exists($filePath)) {
	        return '';
	    }
	    
	    $topbar = file_get_contents($filePath);
	    
	    // Obtener los datos de sesión de forma segura
	    $nombreUsuario = isset($_SESSION['USER']['name']) ? htmlspecialchars($_SESSION['USER']['name']) : 'Usuario';
	    $isLogged = isset($_SESSION['USER']['id_usuario']);
	    $rolUsuario = $_SESSION['USER']['rol'] ?? 'cliente';

	    // Cantidad total de productos en el carrito
	    $cartCount = 0;
	    if (!empty($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
	        foreach ($_SESSION['carrito'] as $item) {
	            $cartCount += (int)($item['cantidad'] ?? 1);
	        }
	    }
		// Submenú de categorías para el menú lateral (drawer)
        $categoriasSubmenu = '';
        try {
            if (class_exists('app\models\CategoriaModel')) {
                $categorias = \app\models\CategoriaModel::obtenerTodasCategorias();
                if (!empty($categorias)) {
                    foreach ($categorias as $cat) {
                        $idCat = $cat->id_categoria ?? $cat->id ?? '';
                        $nomCat = htmlspecialchars($cat->nombre_categoria ?? $cat->nombre ?? '');
                        $categoriasSubmenu .= '<a href="' . static::$path . 'productos/catalogo?categoria=' . $idCat . '" class="drawer-sublink">' . $nomCat . '</a>';
                    }
                }
            }
        } catch (\Exception $e) {
            $categoriasSubmenu = '';
        }



		
	    // Construir dinámicamente el fragmento HTML según la sesión
	    if ($isLogged) {
	        $authSection = '
	            <span class="fw-semibold text-light d-none d-lg-inline me-1" style="font-size: 13px; white-space: nowrap;">Hola, ' . $nombreUsuario . '</span>
	            <a class="btn btn-outline-light btn-sm px-2 px-md-3" href="' . static::$path . 'perfil" style="font-size: 12.5px; white-space: nowrap;">Mi Perfil</a>
	            <a class="btn btn-outline-light btn-sm px-2 px-md-3" href="' . static::$path . 'auth/logout" style="font-size: 12.5px; white-space: nowrap; border-color: rgba(255,190,190,0.6); color: #ffdede;">Cerrar Sesión</a>';

	        $drawerAuth = '
	            <div class="d-flex align-items-center gap-2 mb-2">
	                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
	                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
	                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
	                </svg>
	                <span class="fw-semibold text-dark">' . $nombreUsuario . '</span>
	            </div>
	            <div class="d-flex flex-wrap gap-2 small">
	                <a href="' . static::$path . 'perfil" class="drawer-auth-link">Mi Perfil</a>
	                ' . (($rolUsuario === 'admin' || $rolUsuario == 1) ? '<span class="text-muted">•</span><a href="' . static::$path . 'admin/panel" class="drawer-auth-link fw-bold text-primary">Panel Admin</a>' : '') . '
	                <span class="text-muted">•</span>
	                <a href="' . static::$path . 'auth/logout" class="drawer-auth-link text-danger">Cerrar Sesión</a>
	            </div>';
	    } else {
	        $authSection = '
	            <a class="btn btn-outline-light btn-sm px-2 px-md-3" href="' . static::$path . 'auth/login" style="font-size: 12.5px; white-space: nowrap;">Iniciar sesión</a>
	            <a class="btn btn-light btn-sm px-2 px-md-3 fw-bold" href="' . static::$path . 'auth/register" style="font-size: 12.5px; color: #3d382c; white-space: nowrap;">Registrarse</a>';

	        $drawerAuth = '
	            <div class="d-flex align-items-center gap-2">
	                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-person text-secondary" viewBox="0 0 16 16">
	                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
	                </svg>
	                <a href="' . static::$path . 'auth/register" class="drawer-auth-link">Registrarse</a>
	                <span class="text-muted">|</span>
	                <a href="' . static::$path . 'auth/login" class="drawer-auth-link">Iniciar sesión</a>
	            </div>';
	    }

	    $adminBadge = ($isLogged && ($rolUsuario === 'admin' || $rolUsuario == 1))
	        ? '<a href="' . static::$path . 'admin/panel" class="btn btn-light btn-sm fw-bold px-2 py-1" style="font-size: 11.5px; color: #3d382c;">Panel Admin</a>'
	        : '';

	    // Array de reemplazo para strtr manteniendo tu estructura original
	    $arr = array(
	        "#PATH#"                => static::$path,
	        "#AUTH_SECTION#"        => $authSection,
	        "#AUTH_DRAWER_SECTION#" => $drawerAuth,
	        "#ADMIN_BADGE#"         => $adminBadge,
	        "#CATEGORIAS_SUBMENU#"  => $categoriasSubmenu,
	        "#CART_COUNT#"          => (string)$cartCount,
	        "#USER_NAME#"           => $nombreUsuario
	    );
	    
	    $topbar = strtr($topbar, $arr);
	    return $topbar;
	}

	public static function footer(){
		static::path();
		$var = '';
		$footer = file_get_contents(APP_PATH.'/views/inc/footer.php');
		$footer_registro = 'un dato';
		$arr = array(
		    "#var#"		=> $var,
		    "#FOOTER_DATO#" => $footer_registro,
		    "#PATH#" 			=> self::$path);
		$footer = strtr($footer,$arr);
		return $footer;
	}

}
