<?php

require_once __DIR__ . '/config/database.php';

class CronExecutor
{
    private PDO $pdo;
    private string $logFile;
    private array $config;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->logFile = __DIR__ . '/storage/logs/cron.log';
        $this->config = $this->loadConfig();
    }

    private function loadConfig(): array
    {
        try {
            $stmt = $this->pdo->query("SELECT `key`, `value` FROM settings WHERE `group` = 'cron'");
            $config = [];
            while ($row = $stmt->fetch()) {
                $config[$row['key']] = $row['value'];
            }
            return $config;
        } catch (Exception $e) {
            return [
                'backup_enabled' => '1',
                'backup_frequency' => 'daily',
                'backup_retention_days' => '30',
                'audit_log_retention_days' => '90',
                'reminder_enabled' => '1',
            ];
        }
    }

    public function execute(): void
    {
        $startTime = microtime(true);
        $this->log('Cron execution started');

        try {
            $this->runScheduledBackups();
            $this->sendFeeDueReminders();
            $this->cleanupAuditLogs();
            $this->sendPendingNotifications();
            $this->updateAcademicYearStatus();
            $this->runHousekeeping();
        } catch (Throwable $e) {
            $this->log('Cron error: ' . $e->getMessage());
        }

        $elapsed = round((microtime(true) - $startTime) * 1000, 2);
        $this->log("Cron execution completed in {$elapsed}ms");
    }

    private function runScheduledBackups(): void
    {
        if (empty($this->config['backup_enabled'])) {
            return;
        }

        $this->log('Running scheduled backup check');

        $lastBackup = $this->pdo->query(
            "SELECT MAX(created_at) FROM backup_log WHERE type = 'scheduled'"
        )->fetchColumn();

        $frequency = $this->config['backup_frequency'] ?? 'daily';
        $shouldRun = false;

        if (!$lastBackup) {
            $shouldRun = true;
        } else {
            $lastTime = strtotime($lastBackup);
            switch ($frequency) {
                case 'hourly':
                    $shouldRun = (time() - $lastTime) >= 3600;
                    break;
                case 'daily':
                    $shouldRun = (time() - $lastTime) >= 86400;
                    break;
                case 'weekly':
                    $shouldRun = (time() - $lastTime) >= 604800;
                    break;
                case 'monthly':
                    $shouldRun = (time() - $lastTime) >= 2592000;
                    break;
            }
        }

        if ($shouldRun) {
            $this->createBackup();
        }
    }

    private function createBackup(): void
    {
        $backupDir = __DIR__ . '/storage/backups';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_' . date('Y_m_d_His') . '.sql';
        $filepath = $backupDir . '/' . $filename;

        try {
            $host = $_ENV['DB_HOST'] ?? 'localhost';
            $user = $_ENV['DB_USER'] ?? 'root';
            $pass = $_ENV['DB_PASS'] ?? '';
            $name = $_ENV['DB_NAME'] ?? 'edusphere';

            $command = sprintf(
                'mysqldump --host=%s --user=%s --password=%s --routines --triggers --single-transaction %s > %s',
                escapeshellarg($host),
                escapeshellarg($user),
                escapeshellarg($pass),
                escapeshellarg($name),
                escapeshellarg($filepath)
            );

            exec($command, $output, $exitCode);

            if ($exitCode === 0) {
                $size = filesize($filepath);
                $stmt = $this->pdo->prepare("
                    INSERT INTO backup_log (filename, size, type, status, created_at)
                    VALUES (:filename, :size, 'scheduled', 'completed', NOW())
                ");
                $stmt->execute(['filename' => $filename, 'size' => $size]);
                $this->log("Backup created: {$filename} ({$size} bytes)");
            } else {
                $this->log("Backup failed for: {$filename}");
            }

            $this->cleanupOldBackups();
        } catch (Exception $e) {
            $this->log("Backup error: " . $e->getMessage());
        }
    }

    private function cleanupOldBackups(): void
    {
        $retentionDays = (int) ($this->config['backup_retention_days'] ?? 30);
        $cutoff = date('Y-m-d H:i:s', strtotime("-{$retentionDays} days"));

        $stmt = $this->pdo->prepare("
            SELECT filename FROM backup_log
            WHERE created_at < :cutoff AND type = 'scheduled'
        ");
        $stmt->execute(['cutoff' => $cutoff]);
        $oldBackups = $stmt->fetchAll();

        $backupDir = __DIR__ . '/storage/backups';
        foreach ($oldBackups as $backup) {
            $filepath = $backupDir . '/' . $backup['filename'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }

        $this->pdo->prepare("
            DELETE FROM backup_log WHERE created_at < :cutoff AND type = 'scheduled'
        ")->execute(['cutoff' => $cutoff]);

        $this->log("Cleaned up backups older than {$retentionDays} days");
    }

    private function sendFeeDueReminders(): void
    {
        if (empty($this->config['reminder_enabled'])) {
            return;
        }

        $this->log('Checking fee due reminders');

        $stmt = $this->pdo->query("
            SELECT fs.id, fs.name, fs.due_date, fs.class_id,
                   s.id AS student_id, s.first_name, s.last_name,
                   s.email, s.phone,
                   CONCAT(s.first_name, ' ', s.last_name) AS student_name
            FROM fee_structures fs
            JOIN class_enrollments ce ON ce.class_id = fs.class_id
            JOIN students s ON s.id = ce.student_id
            WHERE fs.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
              AND s.status = 'active'
              AND s.id NOT IN (
                  SELECT student_id FROM fee_payments WHERE fee_structure_id = fs.id AND status = 'paid'
              )
        ");

        $dueFees = $stmt->fetchAll();
        $this->log("Found {$stmt->rowCount()} pending fee reminders");

        foreach ($dueFees as $fee) {
            $this->queueNotification($fee['student_id'], 'fee_reminder', [
                'student_name' => $fee['student_name'],
                'fee_name' => $fee['name'],
                'due_date' => $fee['due_date'],
                'amount' => $fee['amount'] ?? 'N/A',
            ]);
        }
    }

    private function cleanupAuditLogs(): void
    {
        $retentionDays = (int) ($this->config['audit_log_retention_days'] ?? 90);
        $cutoff = date('Y-m-d H:i:s', strtotime("-{$retentionDays} days"));

        $stmt = $this->pdo->prepare("DELETE FROM audit_logs WHERE created_at < :cutoff");
        $stmt->execute(['cutoff' => $cutoff]);
        $deletedCount = $stmt->rowCount();

        if ($deletedCount > 0) {
            $this->log("Cleaned up {$deletedCount} audit log entries older than {$retentionDays} days");
        }
    }

    private function sendPendingNotifications(): void
    {
        $stmt = $this->pdo->query("
            SELECT * FROM notifications
            WHERE status = 'pending' AND scheduled_at <= NOW()
            ORDER BY priority DESC, scheduled_at ASC
            LIMIT 50
        ");

        $notifications = $stmt->fetchAll();

        foreach ($notifications as $notification) {
            try {
                $sent = $this->sendNotification($notification);

                $updateStmt = $this->pdo->prepare("
                    UPDATE notifications
                    SET status = :status, sent_at = NOW(), attempts = attempts + 1
                    WHERE id = :id
                ");
                $updateStmt->execute([
                    'status' => $sent ? 'sent' : 'failed',
                    'id' => $notification['id'],
                ]);
            } catch (Exception $e) {
                $this->log("Failed to send notification #{$notification['id']}: " . $e->getMessage());
            }
        }

        $this->log("Processed " . count($notifications) . " pending notifications");
    }

    private function sendNotification(array $notification): bool
    {
        // In production, integrate with mail/SMS API here
        $this->log("Simulating send of notification #{$notification['id']} to {$notification['recipient']}");
        return true;
    }

    private function queueNotification(int $studentId, string $type, array $data): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO notifications (type, recipient, data, status, scheduled_at, created_at)
            VALUES (:type, :recipient, :data, 'pending', NOW(), NOW())
        ");
        $stmt->execute([
            'type' => $type,
            'recipient' => (string) $studentId,
            'data' => json_encode($data),
        ]);
    }

    private function updateAcademicYearStatus(): void
    {
        $this->pdo->exec("
            UPDATE academic_years
            SET status = CASE
                WHEN start_date <= CURDATE() AND end_date >= CURDATE() THEN 'active'
                WHEN end_date < CURDATE() THEN 'completed'
                ELSE 'pending'
            END
        ");

        $this->log('Academic year statuses updated');
    }

    private function runHousekeeping(): void
    {
        $this->pdo->exec("
            DELETE FROM password_resets WHERE expires_at < NOW()
        ");
        $this->pdo->exec("
            DELETE FROM sessions WHERE last_activity < DATE_SUB(NOW(), INTERVAL 24 HOUR)
        ");
        $this->pdo->exec("
            DELETE FROM temp_uploads WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)
        ");

        $this->log('Housekeeping tasks completed');
    }

    private function log(string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[{$timestamp}] {$message}" . PHP_EOL;

        file_put_contents($this->logFile, $logLine, FILE_APPEND | LOCK_EX);

        echo $logLine;
    }
}

try {
    $pdo = getDbConnection();
    $cron = new CronExecutor($pdo);
    $cron->execute();
} catch (Throwable $e) {
    $errorLine = '[' . date('Y-m-d H:i:s') . '] CRON FATAL: ' . $e->getMessage() . PHP_EOL;
    file_put_contents(__DIR__ . '/storage/logs/cron.log', $errorLine, FILE_APPEND | LOCK_EX);
    echo $errorLine;
    exit(1);
}
