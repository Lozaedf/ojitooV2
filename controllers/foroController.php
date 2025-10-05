<?php 

	$is_logged_in = SessionHelper::isLoggedIn();
	$username = SessionHelper::getUsername();
	$user_type = $is_logged_in ? 'user' : 'guest';

	$error = "";
	$success = "";

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	    if (isset($_POST['nueva_publicacion'])) {
	        $fabricas = new Fabricas();
	        $response = $fabricas->crearPublicacion([
	            'id_usuario' => $_SESSION['user_id'],
	            'titulo' => $_POST['titulo'],
	            'contenido' => $_POST['contenido']
	        ]);
	        
	        if ($response['errno'] === 201) {
	            $success = "Publicación creada exitosamente";
	        } else {
	            $error = $response['error'];
	        }
	    }
	}

	$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
	$limit = 10;

	$fabricas = new Fabricas();
	$publicaciones = $fabricas->listarPublicaciones($page, $limit);
	$total = $fabricas->contarPublicaciones();
	$totalPages = ceil($total / $limit);

	/* IMPRIMO LA VISTA */
	$tpl = new Palta("foro");

	$tpl->assign([
		"APP_SECTION" => "Foro",
		"IS_LOGGED_IN" => $is_logged_in ? 'true' : 'false',
		"USER_NAME" => $username,
		"USER_TYPE" => $user_type,
		"ERROR" => $error,
		"SUCCESS" => $success,
		"PUBLICACIONES" => $publicaciones,
		"CURRENT_PAGE" => $page,
		"TOTAL_PAGES" => $totalPages
	]);

	$tpl->printToScreen();
?>