<?php 
	
	/*==== CONSTANTES de la aplicacion*/
	define("APP_NAME", "RecicNet");
	define("APP_DESCRIPTION", "Plataforma de intercambio de materiales reciclables.");	
	define("APP_AUTHOR", "Ian Basly");
	define('APP_URL', 'http://localhost/nose');
	define('APP_VERSION', '1.0.0');

	/* colores de la app*/
	define("COLOR_FONDO_PRINCIPAL", "#f4f4f4");
	define("COLOR_TEXTO_PRINCIPAL", "#333");
	define("COLOR_TEXTO_SECUNDARIO", "#666");
	define("COLOR_ACENTO_PRINCIPAL", "#2ecc71"); 
	define("COLOR_ACENTO_SECUNDARIO", "#27ae60"); 
	define("COLOR_BOTON_PRINCIPAL_TEXTO", "#fff");
	define("COLOR_BOTON_SECUNDARIO_TEXTO", "#fff");
	define("COLOR_HEADER_FONDO", "#f8f9fa");
	define("COLOR_FOOTER_FONDO", "#222");
	define("COLOR_FOOTER_TEXTO", "#fff");

	/*==== CONSTANTES para la conexión a la DB */
	define("DB_HOST", "localhost");
	define("DB_USER", "root");
	define("DB_PASS", "");
	define("DB_NAME", "recicnet");
	define('DB_CHARSET', 'utf8mb4');

	// Configuración de correo
	define('MAIL_HOST', 'smtp.gmail.com');
	define('MAIL_PORT', 587);
	define('MAIL_USERNAME', 'tu-email@gmail.com');
	define('MAIL_PASSWORD', 'tu-password');

	// Configuración de archivos
	define('UPLOAD_PATH', 'uploads/');
	define('MAX_FILE_SIZE', 5242880); // 5MB

	// Configuración de sesión
	define('SESSION_LIFETIME', 7200); // 2 horas
	ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
	ini_set('session.cookie_lifetime', SESSION_LIFETIME);

	// Zona horaria
	date_default_timezone_set('America/Argentina/Buenos_Aires');

	// Modo debug
	define('DEBUG_MODE', true);
	if (DEBUG_MODE) {
	    error_reporting(E_ALL);
	    ini_set('display_errors', 1);
	} else {
	    error_reporting(0);
	    ini_set('display_errors', 0);
	}

	// Error: No verifica entorno
	if (!defined('APP_ENV')) {
	    define('APP_ENV', 'development');
	}

	// En env.php verificar variables requeridas
	$required_constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
	foreach ($required_constants as $constant) {
	    if (!defined($constant)) {
	        die("Constant $constant is not defined");
	    }
	}
?>