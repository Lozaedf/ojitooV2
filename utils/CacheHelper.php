<?php
class CacheHelper {
    private static $cache_path = 'cache/';
    
    public static function set($key, $data, $ttl = 3600) {
        if (!is_dir(self::$cache_path)) {
            mkdir(self::$cache_path, 0777, true);
        }
        
        $file = self::$cache_path . md5($key);
        $content = [
            'expires' => time() + $ttl,
            'data' => $data
        ];
        
        file_put_contents($file, serialize($content));
    }
    
    public static function get($key) {
        $file = self::$cache_path . md5($key);
        
        if (!file_exists($file)) {
            return null;
        }
        
        $content = unserialize(file_get_contents($file));
        
        if ($content['expires'] < time()) {
            unlink($file);
            return null;
        }
        
        return $content['data'];
    }
}
?>