<?php
class Backup {

    protected $db;
    protected $backupDir;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->backupDir = dirname(__DIR__) . '/backups';
        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0777, true);
        }
    }

    public function dumpDatabase() {
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $this->backupDir . '/' . $filename;
        $dbName = DB_NAME;
        $dbUser = DB_USER;
        $dbPass = DB_PASS;
        $dbHost = DB_HOST;
        $mysqldumpPath = PHP_OS_FAMILY === 'Windows' ? 'mysqldump.exe' : 'mysqldump';
        $cmd = sprintf('"%s" --host=%s --user=%s --password=%s --routines --triggers --single-transaction %s > "%s" 2>&1',
            $mysqldumpPath, $dbHost, $dbUser, $dbPass, $dbName, $filepath);
        exec($cmd, $output, $returnCode);
        if ($returnCode === 0 && file_exists($filepath) && filesize($filepath) > 0) {
            return $filepath;
        }
        $sql = $this->phpExport();
        if ($sql !== false) {
            file_put_contents($filepath, $sql);
            if (file_exists($filepath) && filesize($filepath) > 0) {
                return $filepath;
            }
        }
        return false;
    }

    public function compressFile($path) {
        if (!file_exists($path) || !function_exists('gzopen')) {
            return false;
        }
        $gzPath = $path . '.gz';
        $source = fopen($path, 'rb');
        $dest = gzopen($gzPath, 'wb9');
        if (!$source || !$dest) {
            return false;
        }
        while (!feof($source)) {
            gzwrite($dest, fread($source, 8192));
        }
        fclose($source);
        gzclose($dest);
        if (file_exists($gzPath) && filesize($gzPath) > 0) {
            unlink($path);
            return $gzPath;
        }
        return false;
    }

    public function getBackupSize($path) {
        if (!file_exists($path)) {
            return 0;
        }
        return filesize($path);
    }

    public function rotateBackups($keepCount = 7) {
        $backups = $this->db->query("SELECT id, file_path FROM backups WHERE status = 'completed' ORDER BY created_at DESC")->resultSet();
        if (count($backups) <= $keepCount) {
            return 0;
        }
        $toDelete = array_slice($backups, $keepCount);
        $deleted = 0;
        foreach ($toDelete as $backup) {
            $filepath = dirname(__DIR__) . '/' . $backup->file_path;
            if (file_exists($filepath)) {
                unlink($filepath);
            }
            $this->db->query("DELETE FROM backups WHERE id = ?")->bind(1, $backup->id)->execute();
            $deleted++;
        }
        return $deleted;
    }

    public function sendBackupToRemote($path) {
        if (!file_exists($path)) {
            return false;
        }
        $provider = getSetting('backup_remote_provider', '');
        if (empty($provider)) {
            return false;
        }
        switch ($provider) {
            case 's3':
                return $this->sendToS3($path);
            case 'ftp':
                return $this->sendToFTP($path);
            case 'local':
                return $this->sendToLocal($path);
            default:
                return false;
        }
    }

    protected function sendToS3($path) {
        $key = getSetting('backup_s3_key', '');
        $secret = getSetting('backup_s3_secret', '');
        $bucket = getSetting('backup_s3_bucket', '');
        $region = getSetting('backup_s3_region', 'us-east-1');
        if (empty($key) || empty($secret) || empty($bucket)) {
            return false;
        }
        $filename = basename($path);
        $url = "https://{$bucket}.s3.{$region}.amazonaws.com/{$filename}";
        $content = file_get_contents($path);
        if ($content === false) {
            return false;
        }
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_PUT, true);
        curl_setopt($ch, CURLOPT_INFILE, fopen($path, 'r'));
        curl_setopt($ch, CURLOPT_INFILESIZE, filesize($path));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/octet-stream',
            'x-amz-acl: private',
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $httpCode === 200;
    }

    protected function sendToFTP($path) {
        $host = getSetting('backup_ftp_host', '');
        $user = getSetting('backup_ftp_user', '');
        $pass = getSetting('backup_ftp_pass', '');
        $remoteDir = getSetting('backup_ftp_dir', '/backups');
        if (empty($host) || empty($user)) {
            return false;
        }
        $conn = ftp_connect($host);
        if (!$conn) {
            return false;
        }
        if (!ftp_login($conn, $user, $pass)) {
            ftp_close($conn);
            return false;
        }
        ftp_pasv($conn, true);
        $remotePath = rtrim($remoteDir, '/') . '/' . basename($path);
        $result = ftp_put($conn, $remotePath, $path, FTP_BINARY);
        ftp_close($conn);
        return $result;
    }

    protected function sendToLocal($path) {
        $targetDir = getSetting('backup_local_dir', dirname(__DIR__) . '/backups/remote');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $targetPath = rtrim($targetDir, '/') . '/' . basename($path);
        return copy($path, $targetPath);
    }

    protected function phpExport() {
        try {
            $dbName = DB_NAME;
            $tables = $this->db->query("SHOW TABLES")->resultSet();
            $key = 'Tables_in_' . $dbName;
            $sql = "-- EduSphere ERP Database Backup\n";
            $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- Engine: MySQL\n\n";
            $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n";
            $sql .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n";
            $sql .= "SET AUTOCOMMIT = 0;\n";
            $sql .= "START TRANSACTION;\n\n";
            foreach ($tables as $table) {
                $tableName = $table->$key;
                $createTable = $this->db->query("SHOW CREATE TABLE `$tableName`")->single();
                $createStmt = 'Create Table';
                $sql .= "\n-- Table structure: `$tableName`\n";
                $sql .= "DROP TABLE IF EXISTS `$tableName`;\n";
                $sql .= $createTable->$createStmt . ";\n\n";
                $rows = $this->db->query("SELECT * FROM `$tableName`")->resultSet();
                if (empty($rows)) continue;
                $columns = array_keys(get_object_vars($rows[0]));
                $colList = '`' . implode('`, `', $columns) . '`';
                $sql .= "-- Data: `$tableName`\n";
                foreach ($rows as $row) {
                    $values = [];
                    foreach ($columns as $col) {
                        $val = $row->$col;
                        if ($val === null) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = "'" . str_replace("'", "''", $val) . "'";
                        }
                    }
                    $sql .= "INSERT INTO `$tableName` ($colList) VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }
            $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
            $sql .= "COMMIT;\n";
            return $sql;
        } catch (Exception $e) {
            logMessage('PHP Export failed: ' . $e->getMessage(), 'error');
            return false;
        }
    }
}
