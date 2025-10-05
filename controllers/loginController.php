<?php 

	$error = "";
	$success = "";

	// Si ya está logueado, redirigir
	if (SessionHelper::isLoggedIn()) {
	    header("Location: " . APP_URL . "?slug=catalogo");
	    exit;
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	    if (!SecurityHelper::validateToken($_POST['csrf_token'])) {
	        $error = "Token de seguridad inválido";
	        return;
	    }

	    $usuario = new Usuarios();
	    
	    $email = $_POST['email'];
	    if (!checkLoginAttempts($email)) {
	        $error = "Demasiados intentos fallidos. Intente más tarde.";
	        return;
	    }
	    
	    $response = $usuario->login($_POST);
	    
	    if ($response["errno"] == 200) {
	        SessionHelper::login($response['user']);
	        
	        $redirect = isset($_SESSION['redirect_after_login']) 
	            ? $_SESSION['redirect_after_login'] 
	            : APP_URL . '?slug=catalogo';
	        
	        unset($_SESSION['redirect_after_login']);
	        header("Location: " . $redirect);
	        exit;
	    }
	    
	    $error = $response["error"];
	}

	private function checkLoginAttempts($email) {
	    $key = 'login_attempts_' . md5($email);
	    $attempts = CacheHelper::get($key) ?? 0;
	    
	    if ($attempts >= 3) {
	        return false;
	    }
	    
	    CacheHelper::set($key, $attempts + 1, 1800); // 30 minutos
	    return true;
	}
	
	$tpl = new Palta("login");
	$tpl->assign([
	    "APP_SECTION" => "Iniciar Sesión",
	    "APP_NAME" => APP_NAME,
	    "ERROR" => $error,
	    "SUCCESS" => $success
	]);

	$tpl->printToScreen();
?>