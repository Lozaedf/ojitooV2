<?php
$error_code = $_GET['code'] ?? '404';
$error_messages = [
    '404' => 'Página no encontrada',
    '403' => 'Acceso denegado',
    '500' => 'Error interno del servidor'
];

$tpl = new Palta("error");
$tpl->assign([
    "APP_SECTION" => "Error $error_code",
    "ERROR_CODE" => $error_code,
    "ERROR_TITLE" => $error_messages[$error_code] ?? 'Error',
    "ERROR_MESSAGE" => "Lo sentimos, ha ocurrido un error."
]);

$tpl->printToScreen();
?>