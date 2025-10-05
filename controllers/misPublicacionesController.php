<?php
SessionHelper::checkAuth();

$error = "";
$success = "";
$desperdicios = new Desperdicios();

// Use SessionHelper instead of direct $_SESSION access
$userId = SessionHelper::getUserId();

// Manejar eliminación de publicación
if (isset($_POST['eliminar_publicacion'])) {
    $response = $desperdicios->eliminar($_POST['id_desperdicio'], $userId);
    if ($response['errno'] === 200) {
        $success = "Publicación eliminada correctamente";
    } else {
        $error = $response['error'];
    }
}

// Obtener publicaciones con paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

$publicaciones = $desperdicios->listarPorUsuario($userId, $page, $limit);
$total = $desperdicios->contarPorUsuario($userId);
$totalPages = ceil($total / $limit);

$tpl = new Palta("misPublicaciones");
$tpl->assign([
    "APP_SECTION" => "Mis Publicaciones",
    "ERROR" => $error,
    "SUCCESS" => $success,
    "PUBLICACIONES" => $publicaciones,
    "CURRENT_PAGE" => $page,
    "TOTAL_PAGES" => $totalPages
]);

$tpl->printToScreen();
?>

<h5 class="card-title"><?php echo htmlspecialchars($publicacion['titulo'], ENT_QUOTES, 'UTF-8'); ?></h5>