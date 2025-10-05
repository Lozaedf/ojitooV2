<?php
<?php
class AuthMiddleware {
    public static function handle() {
        $routes = require_once __DIR__ . '/../config/routes.php';
        $slug = $_GET['slug'] ?? 'landing';

        if (in_array($slug, $routes['auth_required']) && !SessionHelper::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: ?slug=login");
            exit;
        }

        if (in_array($slug, $routes['guest_only']) && SessionHelper::isLoggedIn()) {
            header("Location: ?slug=catalogo");
            exit;
        }
    }
}