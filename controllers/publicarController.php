<?php
SessionHelper::checkAuth();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $desperdicios = new Desperdicios();
    $fileHelper = new FileHelper();
    
    // Validar datos del formulario
    if (empty($_POST['titulo']) || empty($_POST['precio'])) {
        $error = "Todos los campos son obligatorios";
    } else {
        // Procesar imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $imagen = $fileHelper->procesarImagen($_FILES['imagen'], 'desperdicios');
            if (!$imagen['success']) {
                $error = $imagen['error'];
            }
        }

        if (empty($error)) {
            $datos = $_POST;
            $datos['id_usuario'] = SessionHelper::getUserId();
            $datos['imagen'] = $imagen['path'] ?? null;

            $response = $desperdicios->crear($datos);

            if ($response['errno'] === 201) {
                $success = "Publicación creada correctamente";
                header("Location: ?slug=mis-publicaciones&success=" . urlencode($success));
                exit;
            }
            
            $error = $response['error'];
        }
    }
}

// Obtener tipos de materiales para el formulario
$tipoMaterial = new TipoMaterial();
$materiales = $tipoMaterial->listarTodos();

$tpl = new Palta("publicar");
$tpl->assign([
    "APP_SECTION" => "Publicar Desperdicio",
    "ERROR" => $error,
    "SUCCESS" => isset($_GET['success']) ? $_GET['success'] : '',
    "MATERIALES" => $materiales
]);

$tpl->printToScreen();
?>