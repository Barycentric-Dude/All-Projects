<?php
class BaseModel {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $guarded = ['id', 'created_at', 'updated_at'];
    protected $softDelete = true;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($orderBy = 'id DESC', $limit = null, $offset = null) {
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        $sql .= " ORDER BY {$orderBy}";
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
            if ($offset) {
                $sql .= " OFFSET " . intval($offset);
            }
        }
        return $this->db->query($sql)->resultSet();
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        return $this->db->query($sql)->bind(1, $id)->single();
    }

    public function getBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        return $this->db->query($sql)->bind(1, $value)->resultSet();
    }

    public function getOneBy($field, $value) {
        $sql = "SELECT * FROM {$this->table} WHERE {$field} = ?";
        if ($this->softDelete) {
            $sql .= " AND deleted_at IS NULL";
        }
        return $this->db->query($sql)->bind(1, $value)->single();
    }

    public function create($data) {
        $data = $this->filterFillable($data);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $query = $this->db->query($sql);
        $i = 1;
        foreach ($data as $value) {
            $query->bind($i++, $value);
        }
        if ($query->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function update($id, $data) {
        $data = $this->filterFillable($data);
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = '';
        $values = [];
        foreach ($data as $column => $value) {
            $sets .= "{$column} = ?, ";
            $values[] = $value;
        }
        $sets = rtrim($sets, ', ');
        $values[] = $id;
        $sql = "UPDATE {$this->table} SET {$sets} WHERE {$this->primaryKey} = ?";
        $query = $this->db->query($sql);
        $i = 1;
        foreach ($values as $value) {
            $query->bind($i++, $value);
        }
        return $query->execute();
    }

    public function delete($id) {
        if ($this->softDelete) {
            return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
        }
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->query($sql)->bind(1, $id)->execute();
    }

    public function forceDelete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->query($sql)->bind(1, $id)->execute();
    }

    public function restore($id) {
        if ($this->softDelete) {
            return $this->update($id, ['deleted_at' => null]);
        }
        return false;
    }

    public function count($where = null, $params = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
            if ($where) {
                $sql .= " AND {$where}";
            }
        } elseif ($where) {
            $sql .= " WHERE {$where}";
        }
        $query = $this->db->query($sql);
        foreach ($params as $key => $val) {
            $query->bind($key + 1, $val);
        }
        return $query->single()->count;
    }

    public function exists($field, $value) {
        return $this->count("{$field} = ?", [$value]) > 0;
    }

    public function pluck($column, $key = null) {
        $items = $this->getAll();
        $result = [];
        foreach ($items as $item) {
            if ($key) {
                $result[$item->$key] = $item->$column;
            } else {
                $result[] = $item->$column;
            }
        }
        return $result;
    }

    public function paginate($page = 1, $perPage = null, $where = '', $params = []) {
        $perPage = $perPage ?: PAGINATION_LIMIT;
        $offset = ($page - 1) * $perPage;
        $total = $this->count($where, $params);
        $paginationData = paginate($total, $page, $perPage);
        $sql = "SELECT * FROM {$this->table}";
        if ($this->softDelete) {
            $sql .= " WHERE deleted_at IS NULL";
            if ($where) {
                $sql .= " AND {$where}";
            }
        } elseif ($where) {
            $sql .= " WHERE {$where}";
        }
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $query = $this->db->query($sql);
        $i = 1;
        foreach ($params as $val) {
            $query->bind($i++, $val);
        }
        $query->bind($i++, $perPage, PDO::PARAM_INT);
        $query->bind($i++, $offset, PDO::PARAM_INT);
        return ['items' => $query->resultSet(), 'pagination' => $paginationData];
    }

    public function raw($sql, $params = []) {
        $query = $this->db->query($sql);
        foreach ($params as $key => $val) {
            $query->bind($key + 1, $val);
        }
        return $query->execute() ? $query->resultSet() : [];
    }

    public function rawSingle($sql, $params = []) {
        $query = $this->db->query($sql);
        foreach ($params as $key => $val) {
            $query->bind($key + 1, $val);
        }
        return $query->execute() ? $query->single() : null;
    }

    public function beginTransaction() {
        return $this->db->beginTransaction();
    }

    public function commit() {
        return $this->db->commit();
    }

    public function rollback() {
        return $this->db->rollback();
    }

    protected function filterFillable($data) {
        if (empty($this->fillable)) {
            return array_diff_key($data, array_flip($this->guarded));
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function getTable() {
        return $this->table;
    }

    public function getPrimaryKey() {
        return $this->primaryKey;
    }
}
