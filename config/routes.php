<?php 

	/**
	 * Configuración de rutas de la aplicación
	 */
	return [
		'default' => 'catalogo',
		'available_routes' => [
			'landing', // Agregar esta ruta
			'login',
			'register',
			'catalogo',
			'foro',
			'perfil',
			'publicar',
			'logout',
			'error',
			'mis-publicaciones',
			'mis-compras',
			'historial'
		],
		'auth_required' => [
			'catalogo',
			'foro',
			'perfil',
			'publicar',
			'mis-publicaciones', 
			'mis-compras',
			'historial'
		]
	];
?>