<?php
require_once dirname(dirname(__DIR__)) . '/models/BaseModel.php';

class Permission extends BaseModel {
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'slug', 'module', 'description'];
    protected $softDelete = false;

    public function getByModule($module) {
        return $this->getBy('module', $module);
    }

    public function getAllGrouped() {
        $sql = "SELECT * FROM permissions ORDER BY module, name";
        $permissions = $this->db->query($sql)->resultSet();
        $grouped = [];
        foreach ($permissions as $perm) {
            $grouped[$perm->module][] = $perm;
        }
        return $grouped;
    }

    public function getModules() {
        $sql = "SELECT DISTINCT module FROM permissions ORDER BY module";
        return $this->db->query($sql)->resultSet();
    }
}
