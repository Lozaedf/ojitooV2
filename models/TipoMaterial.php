<?php 

	/**
	 * Modelo TipoMaterial
	 * Maneja los tipos de materiales disponibles
	 */
	class TipoMaterial extends DBAbstract
	{
		public $tipo_material_id, $nombre, $descripcion;
		
		function __construct()
		{
			parent::__construct();
		}

		/**
		 * Obtiene todos los tipos de material
		 */
		public function obtenerTodos() {
			return $this->getCached('tipos_material', function() {
				return $this->query("SELECT * FROM tipo_material ORDER BY nombre");
			}, 3600);
		}

		/**
		 * Obtiene un tipo de material por ID
		 */
		public function obtenerPorId($id)
		{
			// Change from query to query
			$result = $this->query("SELECT * FROM tipo_material WHERE tipo_material_id = ?", [$id]);
			return count($result) > 0 ? $result[0] : null;
		}
	}
?>