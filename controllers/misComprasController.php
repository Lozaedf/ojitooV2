<?php
SessionHelper::checkAuth();

$error = "";
$success = "";

// Procesar cancelación de compra
if (isset($_POST['cancelar_compra'])) {
    $compras = new Compras();
    $response = $compras->cancelarCompra($_POST['id_compra'], SessionHelper::getUserId());
    
    if ($response['errno'] === 200) {
        $success = "Compra cancelada correctamente";
        header("Location: ?slug=mis-compras&success=" . urlencode($success));
        exit;
    }
    
    $error = $response['error'];
}

// Obtener filtros
$filtros = [
    'fecha_desde' => $_GET['fecha_desde'] ?? '',
    'fecha_hasta' => $_GET['fecha_hasta'] ?? ''
];

// Obtener compras con paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

$compras = new Compras();
$listaCompras = $compras->listarPorComprador(SessionHelper::getUserId(), $filtros, $page, $limit);
$total = $compras->contarPorComprador(SessionHelper::getUserId(), $filtros);
$totalPages = ceil($total / $limit);

$tpl = new Palta("misCompras");
$tpl->assign([
    "APP_SECTION" => "Mis Compras",
    "ERROR" => $error,
    "SUCCESS" => isset($_GET['success']) ? $_GET['success'] : '',
    "COMPRAS" => $listaCompras,
    "FILTROS" => $filtros,
    "CURRENT_PAGE" => $page,
    "TOTAL_PAGES" => $totalPages
]);

$tpl->printToScreen();
?>