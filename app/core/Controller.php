<?php 
/**
 * Controllador 
 */

class Controller
{

	protected $title = 'ISEI 4030 | Proyecto Final';
	protected static $path;
	protected static $sessionStatus;
	protected static $ruta;

    public static function ruta(){

		$camino = $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
		$camino = str_replace('?', '&', $camino);
		$removerUrl = $_SERVER['QUERY_STRING'];

		$removerUrl = str_replace('url=','', $removerUrl);
		$camino = str_replace($removerUrl,'', $camino);

		$camino = $_SERVER["REQUEST_SCHEME"].'://'.$camino;

		self::$ruta = $camino;
    }



	public function actionIndex($var = null){
		$this->action404();
	}

	public function action404(){
		http_response_code(404);
		static::path();
		$ruta = self::$path;
		echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>404 - Página no encontrada</title></head>'
			. '<body style="font-family: Arial, sans-serif; text-align: center; padding: 60px; background: #f8f9fa; color: #212529;">'
			. '<h1 style="font-size: 48px; margin-bottom: 10px;">404</h1>'
			. '<p style="font-size: 18px; color: #6c757d;">La página solicitada no existe o no está disponible.</p>'
			. '<a href="' . htmlspecialchars($ruta) . 'home" style="display:inline-block;margin-top:16px;padding:10px 22px;background:#212529;color:#fff;text-decoration:none;border-radius:6px;">Volver al inicio</a>'
			. '</body></html>';
	}
	
	public static function path(){
		if (isset($_GET['url'])) {
			$urlLimpia = rtrim($_GET['url'], '/');
			$url = $urlLimpia !== '' ? explode('/', $urlLimpia) : [];
			if (count($url) > 1) {
				$dirFiles = '';
				for ($i = 1; $i < count($url); $i++) { 
					$dirFiles .= '../';
				}
			} else {
				$dirFiles = '';
			} 
		} else {
			$dirFiles = '';
		}
		self::$path = $dirFiles;
	}

	protected function viewDir($nameSpace){
		$replace = array($nameSpace,'Controller');
		$viewDir = str_replace($replace , '', get_class($this)).'/';
		$viewDir = str_replace('\\', '', $viewDir);
		$viewDir = strtolower($viewDir);
		return $viewDir;
	}

	protected static function loadJS($vars = [], $specific_controller = null){

		// if (isset($_GET['url'])) {
			if (!isset($specific_controller)) {
				$url = explode('/', $_GET['url']);
				$controller = $url[0];

			}else{
				$controller = strtolower($specific_controller);
			}

				$arr =[];

				foreach ($vars as $key => $value) {
					$$key = $value;
					$arr["#$key#"] = $value;
				}
				// echo "<pre>";
				// var_dump($arr);
				// echo "</pre>";

			$resultado = file_get_contents(APP_PATH."helpers/js/".$controller."_js".".php");
			$resultado = strtr($resultado,$arr);


			return $resultado;
	}

	protected static function loadLibreria($vars, $type, $name){
			$arr =[];

			foreach ($vars as $key => $value) {
				$$key = $value;
				$arr =["#$key#" =>  $value];
			}

			// var_dump($arr);

			$resultado = file_get_contents(APP_PATH."librerias/".$type."/".$name.".".$type);
			$resultado = strtr($resultado,$arr);
			if ($type == 'js') {
				$result = "<script>$resultado</script>";
			}elseif ($type == 'css') {
				$result = "<style>$resultado</style>";
			}
			return $result;
	}

	protected static function tokenSeguro(){
		$longitud = 25;
		return bin2hex(random_bytes(($longitud - ($longitud % 2)) / 2));
	}



}