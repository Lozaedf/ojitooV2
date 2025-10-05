<?php
SessionHelper::checkAuth();

	/* LÓGICA DE NEGOCIO */
	$desperdicios = new Desperdicios();
	$tipoMaterial = new TipoMaterial();

	// Manejar filtros y búsquedas
	$filtros = [];
	if (isset($_GET['material'])) {
	    $filtros['id_tipo_material'] = $_GET['material'];
	}
	if (isset($_GET['search'])) {
	    $filtros['search'] = $_GET['search'];
	}

	// Obtener datos necesarios
	// Error: No maneja errores de consulta
	try {
	    // Agregar paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Items por página
$offset = ($page - 1) * $limit;

$catalogo = $desperdicios->listarTodos($filtros, $page, $limit);
$total = $desperdicios->contarTodos($filtros);
$total_pages = ceil($total / $limit);
	} catch (Exception $e) {
	    Logger::log($e->getMessage(), 'error');
	    $error = "Error al cargar el catálogo";
	}

	$materiales = $tipoMaterial->listarTodos();

	/* IMPRIMO LA VISTA */
	$tpl = new Palta("catalogo");

	$tpl->assign([
		"APP_SECTION" => "Catálogo",
		"CATALOGO" => $catalogo,
		"MATERIALES" => $materiales,
		"FILTROS" => $filtros
	]);

	$tpl->printToScreen();
?>