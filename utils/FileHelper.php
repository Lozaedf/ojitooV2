<?php 

	/**
	 * Helper para manejo de archivos
	 */
	class FileHelper
	{
		/**
		 * Sube un archivo de imagen
		 */
		public static function uploadImage($file, $upload_dir = UPLOAD_PATH, $max_size = MAX_FILE_SIZE)
		{
			try {
				// Verificar errores
				if ($file['error'] !== UPLOAD_ERR_OK) {
					return ['success' => false, 'error' => 'Error al subir el archivo'];
				}

				// Crear directorio si no existe
				if (!file_exists($upload_dir)) {
					mkdir($upload_dir, 0777, true);
				}

				// Validar tamaño
				if ($file['size'] > $max_size) {
					return ['success' => false, 'error' => 'Archivo demasiado grande'];
				}

				// Validar extensión
				if (!ValidationHelper::validateFileExtension($file['name'])) {
					return ['success' => false, 'error' => 'Tipo de archivo no permitido'];
				}

				// Validar tipo MIME
				if (!self::validateMimeType($file)) {
					return ['success' => false, 'error' => 'Tipo de archivo no permitido'];
				}

				// Generar nombre único
				$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
				$filename = uniqid('img_') . '.' . $extension;
				$upload_path = $upload_dir . $filename;

				// Validar directorio de destino
				if (!is_writable($upload_dir)) {
					throw new Exception("Directorio no escribible: $upload_dir");
				}

				// Mover archivo
				if (move_uploaded_file($file['tmp_name'], $upload_path)) {
					return ['success' => true, 'filename' => $filename, 'path' => $upload_path];
				}

				return ['success' => false, 'error' => 'Error al mover el archivo'];
			} catch (Exception $e) {
				Logger::log($e->getMessage(), 'error');
				return ['success' => false, 'error' => $e->getMessage()];
			}
		}

		/**
		 * Elimina un archivo
		 */
		public static function deleteFile($filepath)
		{
			if (file_exists($filepath)) {
				return unlink($filepath);
			}
			return false;
		}

		/**
		 * Valida el tipo MIME de un archivo
		 */
		private static function validateMimeType($file) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			$mimeType = finfo_file($finfo, $file['tmp_name']);
			finfo_close($finfo);
			
			$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
			return in_array($mimeType, $allowed_types);
		}
		
		/**
		 * Optimiza una imagen reduciendo su tamaño
		 */
		private static function optimizeImage($filepath) {
			$image = imagecreatefromstring(file_get_contents($filepath));
			if ($image === false) return false;
			
			$width = imagesx($image);
			$height = imagesy($image);
			
			if ($width > 1200) {
				$newWidth = 1200;
				$newHeight = ($height / $width) * 1200;
				$tmpImage = imagecreatetruecolor($newWidth, $newHeight);
				imagecopyresampled($tmpImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
				imagejpeg($tmpImage, $filepath, 80);
			}
		}
	}
?>