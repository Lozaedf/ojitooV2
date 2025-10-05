<?php 

	/**
	 * Helper para manejo de sesiones
	 */
	class SessionHelper
	{
		/**
		 * Verifica si el usuario está logueado
		 */
		public static function isLoggedIn()
		{
			if (isset($_SESSION['expires']) && $_SESSION['expires'] < time()) {
				self::logout();
				return false;
			}
			return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
		}

		/**
		 * Obtiene el ID del usuario actual
		 */
		public static function getUserId()
		{
			return $_SESSION['user_id'] ?? null;
		}

		/**
		 * Obtiene el username del usuario actual
		 */
		public static function getUsername()
		{
			return $_SESSION['username'] ?? null;
		}

		/**
		 * Obtiene el email del usuario actual
		 */
		public static function getUserEmail()
		{
			return self::isLoggedIn() ? $_SESSION['email'] : null;
		}

		/**
		 * Inicia sesión para el usuario con los datos proporcionados
		 */
		public static function login($userData)
		{
			session_regenerate_id(true);
			$_SESSION['expires'] = time() + SESSION_LIFETIME;
			$_SESSION['logged_in'] = true;
			$_SESSION['user_id'] = $userData['id'];
			$_SESSION['username'] = $userData['username'];
			$_SESSION['email'] = $userData['email'];
		}

		/**
		 * Cierra la sesión del usuario actual
		 */
		public static function logout()
		{
			$_SESSION = array();
			if (ini_get("session.use_cookies")) {
				$params = session_get_cookie_params();
				setcookie(session_name(), '', time() - 42000, $params["path"]);
			}
			session_destroy();
		}

		/**
		 * Requiere que el usuario esté autenticado
		 */
		public static function requireAuth($redirect = '?slug=login')
		{
			if (!self::isLoggedIn()) {
				header("Location: " . $redirect);
				exit;
			}
		}

		/**
		 * Requiere que el usuario NO esté autenticado
		 */
		public static function requireGuest($redirect = '?slug=catalogo')
		{
			if (self::isLoggedIn()) {
				header("Location: " . $redirect);
				exit;
			}
		}
	}
?>