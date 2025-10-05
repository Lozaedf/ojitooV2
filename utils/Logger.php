<?php
class Logger {
    public static function log(string $message, string $level = 'info'): void {
        if (!defined('LOG_PATH')) {
            define('LOG_PATH', __DIR__ . '/../logs/');
        }

        if (!is_dir(LOG_PATH)) {
            mkdir(LOG_PATH, 0777, true);
        }

        $logFile = LOG_PATH . date('Y-m-d') . '.log';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] [$level] $message" . PHP_EOL;

        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }

    public static function error($message) {
        self::log($message, 'error');
    }

    public static function info($message) {
        self::log($message, 'info');
    }

    public static function debug($message) {
        if (DEBUG_MODE) {
            self::log($message, 'debug');
        }
    }
}
?>