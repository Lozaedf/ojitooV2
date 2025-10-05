<?php 

	$error_register = "";
	$success_register = "";

	if (SessionHelper::isLoggedIn()) {
		header("Location: ?slug=catalogo");
		exit;
	}

	// Procesar registro
	if (isset($_POST['btn_registrar'])) {
		$usuario = new Usuarios();
		$response = $usuario->registrar($_POST);

		if ($response["errno"] == 201) {
			SessionHelper::setFlash('success', 'Registro exitoso', 'Usuario registrado correctamente');
			header("Location: ?slug=login");
			exit;
		}

		$error_register = $response["error"];
	}

	// Manejo de peticiones AJAX
	if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['btn_registrar'])) {
		header('Content-Type: application/json');
		
		$input = json_decode(file_get_contents('php://input'), true);
		if ($input) {
			$usuario = new Usuarios();
			$response = $usuario->registrar($input);
			
			if ($response["errno"] == 201) {
				echo json_encode([
					'success' => true, 
					'message' => 'Usuario registrado exitosamente',
					'user' => [
						'username' => $_SESSION['username'],
						'email' => $_SESSION['email']
					]
				]);
			} else {
				echo json_encode(['success' => false, 'message' => $response['error']]);
			}
			exit;
		}
	}

	/* IMPRIMO LA VISTA */
	$tpl = new Palta("register");

	$tpl->assign([
		"APP_SECTION" => "Registro",
		"ERROR_REGISTER" => $error_register,
		"SUCCESS_REGISTER" => isset($_GET['success']) ? $_GET['success'] : ''
	]);

	$tpl->printToScreen();
?>