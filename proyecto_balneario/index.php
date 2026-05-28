<?php
////////////..login..///////////////
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); 
session_set_cookie_params([
    'lifetime' => 0,           
    'path' => '/',             
    'domain' => '',            
    'secure' => false,         
    'httponly' => true
]);

session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: view/login.php");
    exit;
}
//////////////////////..index...////////////////////////////
header("Access-Control-Allow-Origin: *");
require_once 'model/conexion.php';

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Controlador por defecto
$controller = 'dashboard';

// Verificar si la solicitud es de Flutter (se puede distinguir por el Content-Type o por un parámetro especial)
if (!isset($_REQUEST['c'])) {
    // Si la solicitud es desde Flutter, redirigir al método ListarJson
    $isFlutterRequest = isset($_REQUEST['dsn']) && $_REQUEST['dsn'] === 'flutter';
    if ($isFlutterRequest) {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        require_once "controller/$controller.controller.php";
        $controller = ucwords($controller) . 'controller';
        $controller = new $controller;
        $controller->ListarJson();  // Llama al método para Flutter
    } else {
        // Si es desde la web, carga la página principal (dashboard)
        require_once "controller/$controller.controller.php";
        $controller = ucwords($controller) . 'controller';
        $controller = new $controller;
        $controller->Index();  // Llama al método Index() para la página web
    }
} else {
    // Obtiene el controlador y la acción a cargar
    $controller = strtolower($_REQUEST['c']);
    $accion = isset($_REQUEST['a']) ? $_REQUEST['a'] : 'IndexPage';    

    // Verificar que el controlador existe
    $controllerFile = "controller/$controller.controller.php";
    if (!file_exists($controllerFile)) {
        // Si no existe, redirigir al dashboard
        header('Location: index.php');
        
        exit;
    }

    // Instancia el controlador
    require_once $controllerFile;
    $controller = ucwords($controller) . 'controller';
    $controller = new $controller;    
    
    // Verificar que el método existe
    if (!method_exists($controller, $accion)) {
        // Si no existe el método, usar IndexPage por defecto
        $accion = 'IndexPage';
    }
    
    // Llama la acción correspondiente
    call_user_func(array($controller, $accion));
    
}

?>
