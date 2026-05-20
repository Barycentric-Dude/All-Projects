<?php
class AuditLog extends Model
{
    protected string $table = 'audit_logs';

    public function getAllWithUser(int $page = 1, int $perPage = 20, array $filters = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['action'])) {
            $where[] = 'a.action = ?';
            $params[] = $filters['action'];
        }
        if (!empty($filters['module'])) {
            $where[] = 'a.module = ?';
            $params[] = $filters['module'];
        }
        if (!empty($filters['user_id'])) {
            $where[] = 'a.user_id = ?';
            $params[] = (int)$filters['user_id'];
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countResult = $this->rawSingle(
            "SELECT COUNT(*) as count FROM audit_logs a {$whereClause}",
            $params
        );
        $total = $countResult['count'] ?? 0;
        $pages = max(1, ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        $data = $this->raw(
            "SELECT a.*, u.username, u.first_name, u.last_name
             FROM audit_logs a
             LEFT JOIN users u ON a.user_id = u.id
             {$whereClause}
             ORDER BY a.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'pages' => $pages
        ];
    }

    public function getActions(): array
    {
        return $this->raw("SELECT DISTINCT action FROM audit_logs ORDER BY action");
    }

    public function getModules(): array
    {
        return $this->raw("SELECT DISTINCT module FROM audit_logs ORDER BY module");
    }

    public function getRecent(int $limit = 10): array
    {
        return $this->raw(
            "SELECT a.*, u.username, u.first_name, u.last_name
             FROM audit_logs a
             LEFT JOIN users u ON a.user_id = u.id
             ORDER BY a.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getStatsByDay(int $days = 7): array
    {
        return $this->raw(
            "SELECT DATE(created_at) as date, COUNT(*) as count
             FROM audit_logs
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
             GROUP BY DATE(created_at)
             ORDER BY date",
            [$days]
        );
    }
}
