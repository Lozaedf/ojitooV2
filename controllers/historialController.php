<?php
SessionHelper::checkAuth();

$error = "";
$success = "";
$desperdicios = new Desperdicios();

// Use user_id from SessionHelper
$userId = SessionHelper::getUserId();

// Manejar filtros
$filtros = [
    'tipo' => isset($_GET['tipo']) ? $_GET['tipo'] : 'todos', // compras, ventas, todos
    'fecha_desde' => isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '',
    'fecha_hasta' => isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : ''
];

// Obtener historial con paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

$historial = $desperdicios->obtenerHistorial(
    $userId, 
    $filtros,
    $page, 
    $limit
);
$total = $desperdicios->contarHistorial($userId, $filtros);
$totalPages = ceil($total / $limit);

// Obtener estadísticas
$estadisticas = [
    'total_compras' => $desperdicios->contarCompras($userId),
    'total_ventas' => $desperdicios->contarVentas($userId),
    'material_mas_comprado' => $desperdicios->obtenerMaterialMasComprado($userId),
    'material_mas_vendido' => $desperdicios->obtenerMaterialMasVendido($userId)
];

$tpl = new Palta("historial");
$tpl->assign([
    "APP_SECTION" => "Historial",
    "ERROR" => $error,
    "SUCCESS" => $success,
    "HISTORIAL" => $historial,
    "ESTADISTICAS" => $estadisticas,
    "CURRENT_PAGE" => $page,
    "TOTAL_PAGES" => $totalPages,
    "FILTROS" => $filtros
]);

$tpl->printToScreen();
?>