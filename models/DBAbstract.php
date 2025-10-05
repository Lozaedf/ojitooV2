<?php 

	/**
	 * Clase abstracta para manejo de base de datos
	 */
	class DBAbstract
	{
		private static $instance = null;
		protected $db;
		protected $table;
		protected $primaryKey = 'id';
		
		public static function getInstance() {
			if (self::$instance === null) {
				self::$instance = new self();
			}
			return self::$instance;
		}
		
		public function __construct() {
			try {
				$dsn = "mysql:host=" . DB_HOST . 
					   ";dbname=" . DB_NAME . 
					   ";charset=" . DB_CHARSET;
				
				// Agregar timeout en la conexión
				$options = [
					PDO::ATTR_TIMEOUT => 5,
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
					PDO::ATTR_EMULATE_PREPARES => false
				];
				
				$this->db = new PDO($dsn, DB_USER, DB_PASS, $options);
			} catch (PDOException $e) {
				Logger::log($e->getMessage(), 'error');
				if (DEBUG_MODE) {
					throw $e;
				}
				die('Error de conexión a la base de datos');
			}
		}

		public function getAll() {
			return $this->query("SELECT * FROM {$this->table}");
		}

		public function getById($id) {
			return $this->query(
				"SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", 
				[$id]
			);
		}

		public function create($data) {
			$fields = array_keys($data);
			$values = array_fill(0, count($fields), '?');
			
			$query = "INSERT INTO {$this->table} (" . implode(',', $fields) . ") 
					 VALUES (" . implode(',', $values) . ")";
			
			return $this->query($query, array_values($data));
		}

		public function update($id, $data) {
			$fields = array_keys($data);
			$set = array_map(function($field) {
				return "$field = ?";
			}, $fields);
			
			$query = "UPDATE {$this->table} 
					 SET " . implode(',', $set) . " 
					 WHERE {$this->primaryKey} = ?";
			
			$values = array_values($data);
			$values[] = $id;
			
			return $this->query($query, $values);
		}

		public function delete($id) {
			return $this->query(
				"DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?", 
				[$id]
			);
		}

		protected function query($query, $params = []) {
			try {
				$stmt = $this->db->prepare($query);
				$stmt->execute($params);
				
				if (DEBUG_MODE && $stmt->errorCode() !== '00000') {
					error_log('SQL Error: ' . implode(', ', $stmt->errorInfo()));
				}
				
				// Si es un SELECT, retornar resultados
				if (stripos($query, 'SELECT') === 0) {
					return $stmt->fetchAll();
				}
				
				// Para INSERT, retornar el último ID insertado
				if (stripos($query, 'INSERT') === 0) {
					return [
						'errno' => 201,
						'last_insert_id' => $this->db->lastInsertId()
					];
				}
				
				// Para UPDATE/DELETE, retornar filas afectadas
				return [
					'errno' => 200,
					'affected_rows' => $stmt->rowCount()
				];
				
			} catch (PDOException $e) {
				if (DEBUG_MODE) {
					return [
						'errno' => 500,
						'error' => $e->getMessage()
					];
				}
				return [
					'errno' => 500,
					'error' => 'Error en la base de datos'
				];
			}
		}

		public function paginate($page = 1, $limit = 10, $where = '') {
			$offset = ($page - 1) * $limit;
			$whereClause = $where ? "WHERE $where" : '';
			
			$query = "SELECT * FROM {$this->table} 
					 {$whereClause} 
					 LIMIT ? OFFSET ?";
			
			return $this->query($query, [$limit, $offset]);
		}

		public function count($where = '') {
			$whereClause = $where ? "WHERE $where" : '';
			$query = "SELECT COUNT(*) as total FROM {$this->table} {$whereClause}";
			$result = $this->query($query);
			return $result[0]['total'];
		}

		protected function post($required = [], $optional = []) {
			$errors = [];
			$data = [];

			// Validar campos requeridos
			foreach ($required as $field) {
				if (!isset($_POST[$field]) || empty($_POST[$field])) {
					$errors[] = "El campo {$field} es requerido";
				} else {
					$data[$field] = $this->sanitize($_POST[$field]);
				}
			}

			// Procesar campos opcionales
			foreach ($optional as $field) {
				if (isset($_POST[$field]) && !empty($_POST[$field])) {
					$data[$field] = $this->sanitize($_POST[$field]);
				}
			}

			if (!empty($errors)) {
				return [
					'errno' => 400,
					'error' => implode('. ', $errors)
				];
			}

			return [
				'errno' => 200,
				'data' => $data
			];
		}

		protected function sanitize($data) {
			if (is_array($data)) {
				return array_map([$this, 'sanitize'], $data);
			}
			return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
		}

		protected function setResponse($type, $title, $message, $data = []) {
    Logger::log("$type: $title - $message", $type);
    return [
        'type' => $type,
        'title' => $title,
        'message' => $message,
        'data' => $data
    ];
}

		// Agregar manejo de transacciones más robusto:
		protected function beginTransaction() {
			if (!$this->db->inTransaction()) {
				$this->db->beginTransaction();
			}
		}

		protected function transaction(callable $callback) {
    try {
        $this->beginTransaction();
        $result = $callback();
        $this->db->commit();
        return $result;
    } catch (Exception $e) {
        $this->db->rollBack();
        Logger::log($e->getMessage(), 'error');
        throw $e;
    }
}

		protected function getCached($key, $callback, $ttl = 3600) {
			$cached = CacheHelper::get($key);
			if ($cached !== null) {
				return $cached;
			}
			
			$result = $callback();
			CacheHelper::set($key, $result, $ttl);
			return $result;
		}
	}
?>
