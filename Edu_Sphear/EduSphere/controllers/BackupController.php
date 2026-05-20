<?php
require_once __DIR__ . '/BaseController.php';

class BackupController extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index() {
        $backups = $this->db->query("SELECT * FROM backups ORDER BY created_at DESC LIMIT 50")->resultSet();
        $lastBackup = $this->db->query("SELECT * FROM backups WHERE status = 'completed' ORDER BY created_at DESC LIMIT 1")->single();
        $schedule = $this->db->query("SELECT * FROM settings WHERE setting_key LIKE 'backup_%'")->resultSet();
        $config = [];
        foreach ($schedule as $s) {
            $config[$s->setting_key] = $s->setting_value;
        }
        $this->viewData['backups'] = $backups;
        $this->viewData['last_backup'] = $lastBackup;
        $this->viewData['schedule_config'] = $config;
        $this->viewData['page_title'] = 'Backup & Restore';
        $this->adminView('settings/backup');
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonError('Invalid request method');
        }
        if (!$this->validateCSRF()) return;
        $type = $this->getPost('type', 'manual');
        $backupDir = dirname(__DIR__) . '/backups';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0777, true);
        }
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backupDir . '/' . $filename;
        $dbName = DB_NAME;
        $dbUser = DB_USER;
        $dbPass = DB_PASS;
        $dbHost = DB_HOST;
        $recordId = $this->db->query("INSERT INTO backups (name, file_path, type, status, created_by, created_at) VALUES (?, ?, ?, 'running', ?, NOW())")
            ->bind(1, $filename)
            ->bind(2, 'backups/' . $filename)
            ->bind(3, $type)
            ->bind(4, Session::userId())
            ->execute();
        $backupId = $this->db->lastInsertId();
        $success = false;
        $output = null;
        $returnCode = null;
        $mysqldumpPath = 'mysqldump';
        if (PHP_OS_FAMILY === 'Windows') {
            $mysqldumpPath = 'mysqldump.exe';
        }
        $cmd = sprintf('"%s" --host=%s --user=%s --password=%s --routines --triggers --single-transaction %s > "%s" 2>&1',
            $mysqldumpPath, $dbHost, $dbUser, $dbPass, $dbName, $filepath);
        exec($cmd, $output, $returnCode);
        if ($returnCode === 0 && file_exists($filepath) && filesize($filepath) > 0) {
            $success = true;
        }
        if (!$success) {
            $export = $this->phpExport($dbName);
            if ($export !== false) {
                file_put_contents($filepath, $export);
                $success = file_exists($filepath) && filesize($filepath) > 0;
            }
        }
        if ($success) {
            $fileSize = filesize($filepath);
            $compressed = $this->compressBackup($filepath);
            if ($compressed) {
                $filepath = $compressed;
                $filename = basename($compressed);
                $fileSize = filesize($compressed);
            }
            $this->db->query("UPDATE backups SET file_path = ?, file_size = ?, status = 'completed' WHERE id = ?")
                ->bind(1, 'backups/' . $filename)
                ->bind(2, $fileSize)
                ->bind(3, $backupId)
                ->execute();
            Audit::log('backup_created', 'backup', $backupId, 'Backup created: ' . $filename);
            if (isAjaxRequest()) {
                $this->jsonSuccess(['id' => $backupId, 'name' => $filename, 'size' => $fileSize], 'Backup created successfully');
            }
            showSuccess('Backup created successfully');
        } else {
            $this->db->query("UPDATE backups SET status = 'failed', notes = ? WHERE id = ?")
                ->bind(1, implode("\n", $output))
                ->bind(2, $backupId)
                ->execute();
            if (isAjaxRequest()) {
                $this->jsonError('Backup failed');
            }
            showError('Backup failed');
        }
        redirect('settings/backup');
    }

    public function download($id) {
        $backup = $this->db->query("SELECT * FROM backups WHERE id = ?")->bind(1, $id)->single();
        if (!$backup) {
            showError('Backup not found');
            redirect('settings/backup');
        }
        $filepath = dirname(__DIR__) . '/' . $backup->file_path;
        if (!file_exists($filepath)) {
            showError('Backup file not found on disk');
            redirect('settings/backup');
        }
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $backup->name . '"');
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        Audit::log('backup_downloaded', 'backup', $backup->id, 'Backup downloaded: ' . $backup->name);
        exit;
    }

    public function restore($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonError('Invalid request method');
        }
        if (!$this->validateCSRF()) return;
        $backup = $this->db->query("SELECT * FROM backups WHERE id = ?")->bind(1, $id)->single();
        if (!$backup || $backup->status !== 'completed') {
            showError('Backup not found or incomplete');
            redirect('settings/backup');
        }
        $filepath = dirname(__DIR__) . '/' . $backup->file_path;
        if (!file_exists($filepath)) {
            showError('Backup file not found');
            redirect('settings/backup');
        }
        $sql = file_get_contents($filepath);
        if (pathinfo($filepath, PATHINFO_EXTENSION) === 'gz') {
            $gz = gzopen($filepath, 'r');
            $sql = '';
            while ($chunk = gzread($gz, 4096)) {
                $sql .= $chunk;
            }
            gzclose($gz);
        }
        if (empty(trim($sql))) {
            showError('Backup file is empty');
            redirect('settings/backup');
        }
        try {
            $this->db->query("SET FOREIGN_KEY_CHECKS = 0")->execute();
            $statements = explode(";\n", $sql);
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement)) {
                    $this->db->query($statement)->execute();
                }
            }
            $this->db->query("SET FOREIGN_KEY_CHECKS = 1")->execute();
            Audit::log('backup_restored', 'backup', $backup->id, 'Database restored from: ' . $backup->name);
            showSuccess('Database restored successfully from: ' . $backup->name);
        } catch (Exception $e) {
            $this->db->query("SET FOREIGN_KEY_CHECKS = 1")->execute();
            showError('Restore failed: ' . $e->getMessage());
            logMessage('Restore failed: ' . $e->getMessage(), 'error');
        }
        redirect('settings/backup');
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonError('Invalid request method');
        }
        if (!$this->validateCSRF()) return;
        $backup = $this->db->query("SELECT * FROM backups WHERE id = ?")->bind(1, $id)->single();
        if (!$backup) {
            showError('Backup not found');
            redirect('settings/backup');
        }
        $filepath = dirname(__DIR__) . '/' . $backup->file_path;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        $this->db->query("DELETE FROM backups WHERE id = ?")->bind(1, $id)->execute();
        Audit::log('backup_deleted', 'backup', $id, 'Backup deleted: ' . $backup->name);
        showSuccess('Backup deleted');
        redirect('settings/backup');
    }

    public function schedule() {
        $config = [];
        $rows = $this->db->query("SELECT * FROM settings WHERE setting_key LIKE 'backup_%'")->resultSet();
        foreach ($rows as $row) {
            $config[$row->setting_key] = $row->setting_value;
        }
        $this->viewData['schedule_config'] = $config;
        $this->viewData['page_title'] = 'Backup Schedule';
        $this->adminView('settings/backup');
    }

    public function saveSchedule() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonError('Invalid request method');
        }
        if (!$this->validateCSRF()) return;
        $settings = [
            'backup_enabled' => $this->getPost('backup_enabled', '0'),
            'backup_frequency' => $this->getPost('backup_frequency', 'daily'),
            'backup_time' => $this->getPost('backup_time', '02:00'),
            'backup_retention' => $this->getPost('backup_retention', '7'),
            'backup_type' => $this->getPost('backup_type', 'manual'),
        ];
        $settingModel = new Setting();
        $settingModel->updateSettings($settings, 'backup');
        Audit::log('backup_schedule_updated', 'backup', null, 'Backup schedule settings updated');
        if (isAjaxRequest()) {
            $this->jsonSuccess(null, 'Backup schedule saved');
        }
        showSuccess('Backup schedule saved');
        redirect('settings/backup');
    }

    public function autoBackup() {
        $enabled = getSetting('backup_enabled', '0');
        if ($enabled !== '1') {
            if (isAjaxRequest()) {
                $this->jsonError('Auto backup is disabled');
            }
            exit('Auto backup is disabled');
        }
        $this->create();
        $retention = intval(getSetting('backup_retention', '7'));
        if ($retention > 0) {
            $backupHelper = new \Backup();
            $backupHelper->rotateBackups($retention);
        }
        logMessage('Scheduled backup completed', 'info');
        if (isAjaxRequest()) {
            $this->jsonSuccess(null, 'Auto backup completed');
        }
        echo 'Backup completed';
    }

    private function phpExport($dbName) {
        try {
            $tables = $this->db->query("SHOW TABLES")->resultSet();
            $key = 'Tables_in_' . $dbName;
            $sql = "-- EduSphere ERP Database Backup\n";
            $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
            $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";
            foreach ($tables as $table) {
                $tableName = $table->$key;
                $createTable = $this->db->query("SHOW CREATE TABLE `$tableName`")->single();
                $createStmt = 'Create Table';
                $sql .= "\n-- Table structure for `$tableName`\n";
                $sql .= $createTable->$createStmt . ";\n\n";
                $rows = $this->db->query("SELECT * FROM `$tableName`")->resultSet();
                if (!empty($rows)) {
                    $columns = array_keys(get_object_vars($rows[0]));
                    $columnList = '`' . implode('`, `', $columns) . '`';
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
                        $sql .= "INSERT INTO `$tableName` ($columnList) VALUES (" . implode(', ', $values) . ");\n";
                    }
                    $sql .= "\n";
                }
            }
            $sql .= "\nSET FOREIGN_KEY_CHECKS = 1;\n";
            return $sql;
        } catch (Exception $e) {
            logMessage('PHP Export failed: ' . $e->getMessage(), 'error');
            return false;
        }
    }

    private function compressBackup($filepath) {
        if (!function_exists('gzopen')) {
            return false;
        }
        $gzPath = $filepath . '.gz';
        $source = fopen($filepath, 'r');
        $dest = gzopen($gzPath, 'w9');
        if (!$source || !$dest) {
            return false;
        }
        while (!feof($source)) {
            gzwrite($dest, fread($source, 8192));
        }
        fclose($source);
        gzclose($dest);
        if (file_exists($gzPath) && filesize($gzPath) > 0) {
            unlink($filepath);
            return $gzPath;
        }
        return false;
    }

    public function __call($name, $arguments) {
        $this->index();
    }
}
