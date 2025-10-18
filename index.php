<?php
session_start();

// Configuración de rutas
define('ROOT_PATH', __DIR__);
define('CONTROLLER_PATH', ROOT_PATH . '/controller');
define('MODEL_PATH', ROOT_PATH . '/model');
define('VIEW_PATH', ROOT_PATH . '/view');
define('CONFIG_PATH', ROOT_PATH . '/config');

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        CONTROLLER_PATH . '/' . $class . '.php',
        MODEL_PATH . '/' . $class . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Incluir configuración de base de datos
require_once CONFIG_PATH . '/conexion.php';

// Obtener parámetros de la URL
$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$busqueda = $_GET['busqueda'] ?? '';

// Routing centralizado
switch ($controller) {
    case 'auth':
        $authController = new AuthController();
        switch ($action) {
            case 'login':
                $authController->login();
                break;
            case 'logout':
                $authController->logout();
                break;
            case 'register':
                $authController->register();
                break;
            default:
                $authController->login();
        }
        break;
        
    case 'admin':
        // Verificar autenticación y rol de administrador
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrador') {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        $adminController = new AdminController();
        $adminController->index();
        break;
        
    case 'cliente':
        // Verificar autenticación
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        $clienteController = new ClienteController();
        $clienteController->index();
        break;
        
    case 'producto':
        $productoController = new ProductoController();
        switch ($action) {
            case 'create':
                $productoController->create();
                break;
            case 'edit':
                $productoController->edit($_GET['id'] ?? 0);
                break;
            case 'delete':
                $productoController->delete($_GET['id'] ?? 0);
                break;
            case 'update':
                $productoController->update();
                break;
            case 'store':
                $productoController->store();
                break;
            default:
                $productoController->index();
        }
        break;
        
    case 'home':
    default:
        $homeController = new HomeController();
        if ($busqueda) {
            $homeController->search($busqueda);
        } else {
            $homeController->index();
        }
        break;
}
?>
