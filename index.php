<?php
// Remover session_start() ya que se maneja en SessionHelper
SessionHelper::start();

// Cargar middleware primero
require_once 'middleware/MaintenanceMiddleware.php';
require_once 'middleware/AuthMiddleware.php';

// Verificar modo mantenimiento
MaintenanceMiddleware::handle();

// Load environment configuration
require_once 'env.php';

// Verificar constantes requeridas
$required_constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'APP_NAME', 'APP_URL'];
foreach ($required_constants as $constant) {
    if (!defined($constant)) {
        die("Error: Constant $constant is not defined");
    }
}

// Load core files
require_once 'utils/Logger.php';
require_once 'utils/SessionHelper.php';
require_once 'utils/SecurityHelper.php';
require_once 'utils/CacheHelper.php';
require_once 'models/DBAbstract.php';

// Load models
require_once 'models/Usuarios.php';
require_once 'models/Desperdicios.php';
require_once 'models/Compras.php';
require_once 'models/Fabricas.php';
require_once 'models/TipoMaterial.php';
require_once 'models/Historial.php';

// Load helpers
require_once 'utils/FileHelper.php';
require_once 'utils/ValidationHelper.php';
require_once 'utils/MailHelper.php';

// Load template engine
require_once 'librarys/palta/Palta.php';

// Load routes configuration
$routes = require_once 'config/routes.php';

// Check route
$slug = $_GET['slug'] ?? 'landing';

// Validar que la ruta exista
if (!in_array($slug, $routes['available_routes'])) {
    Logger::log("404 - Ruta no encontrada: $slug", 'error');
    header("Location: ?slug=error&code=404");
    exit;
}

// Manejar autenticación usando middleware
AuthMiddleware::handle();

try {
    // Load controller
    $controller_file = "controllers/{$slug}Controller.php";
    if (!file_exists($controller_file)) {
        throw new Exception("Controller not found: $controller_file");
    }
    
    require_once $controller_file;
    
} catch (Exception $e) {
    Logger::log($e->getMessage(), 'error');
    header("Location: ?slug=error&code=500");
    exit;
}