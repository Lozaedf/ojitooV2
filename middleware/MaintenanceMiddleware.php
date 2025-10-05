<?php
<?php
class MaintenanceMiddleware {
    public static function handle() {
        $maintenanceFile = __DIR__ . '/../storage/maintenance.json';
        
        if (file_exists($maintenanceFile)) {
            $maintenance = json_decode(file_get_contents($maintenanceFile), true);
            
            if ($maintenance['enabled'] && !in_array($_SERVER['REMOTE_ADDR'], $maintenance['allowed_ips'])) {
                header('HTTP/1.1 503 Service Unavailable');
                include __DIR__ . '/../views/maintenance.php';
                exit;
            }
        }
    }
}