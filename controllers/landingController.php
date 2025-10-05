<?php
// Obtener estadísticas
$desperdicios = new Desperdicios();
$fabricas = new Fabricas();
$compras = new Compras();

$stats = [
    'empresas' => $fabricas->count(),
    'materiales' => $desperdicios->count(),
    'reciclaje' => $compras->getTotalKilosReciclados()
];

// Formatear números
$stats = array_map(function($num) {
    return number_format($num, 0, ',', '.');
}, $stats);

$tpl = new Palta("landing");
$tpl->assign([
    // SEO y títulos
    "site_title" => "RecicNet",
    "hero_title" => "Conectamos la industria con el reciclaje",
    "hero_subtitle" => "Únete a la red más grande de reciclaje industrial en Argentina",
    "cta_button" => "Comenzar Ahora",
    
    // Estadísticas
    "empresas_count" => $stats['empresas'],
    "empresas_label" => "Empresas Asociadas",
    "materiales_count" => $stats['materiales'],
    "materiales_label" => "Materiales Disponibles",
    "reciclaje_count" => $stats['reciclaje'],
    "reciclaje_label" => "Kg Reciclados",
    
    // Características
    "features_title" => "¿Por qué elegir RecicNet?",
    "feature_1_title" => "Conexión Directa",
    "feature_1_text" => "Conecta directamente con empresas que necesitan tus materiales reciclables",
    "feature_2_title" => "Proceso Simple",
    "feature_2_text" => "Publica tus materiales o encuentra lo que necesitas en minutos",
    "feature_3_title" => "Impacto Ambiental",
    "feature_3_text" => "Contribuye a la economía circular y reduce el impacto ambiental"
]);

$tpl->printToScreen();
?>