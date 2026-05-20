<?php
// ============================================================
// TRY ERP - Base Model
// ============================================================

namespace App\Core;

class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $guarded = ['id'];

    public function __construct()
    {
        $this->db = \App::getInstance()->getDatabase();
    }

    public function all($orderBy = null, $direction = 'ASC')
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy} {$direction}";
        }
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?",
            [$id]
        )->fetch();
    }

    public function findBy($column, $value)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE {$column} = ?",
            [$value]
        )->fetchAll();
    }

    public function findFirstBy($column, $value)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1",
            [$value]
        )->fetch();
    }

    public function create($data)
    {
        $data = $this->filterFillable($data);
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $this->db->query(
            "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        );

        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $data = $this->filterFillable($data);
        $sets = implode(' = ?, ', array_keys($data)) . ' = ?';
        $values = array_values($data);
        $values[] = $id;

        $this->db->query(
            "UPDATE {$this->table} SET {$sets} WHERE {$this->primaryKey} = ?",
            $values
        );

        return $this->find($id);
    }

    public function delete($id)
    {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?",
            [$id]
        )->rowCount();
    }

    public function count($where = null, $params = [])
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $result = $this->db->query($sql, $params)->fetch();
        return $result ? $result->count : 0;
    }

    public function paginate($page = 1, $perPage = 20, $where = null, $params = [], $orderBy = null, $direction = 'ASC')
    {
        $offset = ($page - 1) * $perPage;

        $countSql = "SELECT COUNT(*) as count FROM {$this->table}";
        if ($where) {
            $countSql .= " WHERE {$where}";
        }
        $total = $this->db->query($countSql, $params)->fetch()->count;

        $sql = "SELECT * FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy} {$direction}";
        }
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";

        $data = $this->db->query($sql, $params)->fetchAll();

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'lastPage' => ceil($total / $perPage),
        ];
    }

    public function query($sql, $params = [])
    {
        return $this->db->query($sql, $params);
    }

    public function beginTransaction()
    {
        $this->db->beginTransaction();
    }

    public function commit()
    {
        $this->db->commit();
    }

    public function rollback()
    {
        $this->db->rollback();
    }

    protected function filterFillable($data)
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }
}
