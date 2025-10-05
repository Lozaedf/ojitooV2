<?php
class BackupHelper {
    public static function createBackup() {
        try {
            $backupDir = 'backups/';
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0777, true);
            }

            $filename = $backupDir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $command = sprintf(
                'mysqldump --host=%s --user=%s --password=%s %s > %s',
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME,
                $filename
            );

            exec($command, $output, $return);

            if ($return !== 0) {
                throw new Exception('Error creating backup');
            }

            return ['success' => true, 'filename' => $filename];
        } catch (Exception $e) {
            Logger::log($e->getMessage(), 'error');
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
?>