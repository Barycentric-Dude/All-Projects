<?php
require_once dirname(dirname(__DIR__)) . '/models/BaseModel.php';

class Setting extends BaseModel {
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $fillable = ['setting_key', 'setting_value', 'setting_group', 'description', 'is_system'];
    protected $softDelete = false;

    public function getByGroup($group) {
        return $this->getBy('setting_group', $group);
    }

    public function set($key, $value) {
        $existing = $this->getOneBy('setting_key', $key);
        if ($existing) {
            return $this->update($existing->id, ['setting_value' => $value]);
        }
        return $this->create([
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_group' => 'general'
        ]);
    }

    public function get($key, $default = null) {
        $setting = $this->getOneBy('setting_key', $key);
        return $setting ? $setting->setting_value : $default;
    }

    public function getAllAsArray() {
        $settings = $this->getAll();
        $result = [];
        foreach ($settings as $s) {
            $result[$s->setting_key] = $s->setting_value;
        }
        return $result;
    }

    public function updateSettings($data, $group = 'general') {
        foreach ($data as $key => $value) {
            $this->set($key, $value);
        }
        Audit::log('settings_updated', 'settings', null, "Settings group: {$group}");
        return true;
    }

    public function getGroups() {
        $sql = "SELECT DISTINCT setting_group FROM settings ORDER BY setting_group";
        return $this->db->query($sql)->resultSet();
    }

    public function saveLogo($file) {
        $result = uploadFile($file, dirname(__DIR__, 2) . '/uploads/settings/', ['jpg', 'jpeg', 'png', 'gif', 'svg']);
        if ($result['success']) {
            $this->set('logo', 'uploads/settings/' . $result['filename']);
            return true;
        }
        return false;
    }

    public function saveFavicon($file) {
        $result = uploadFile($file, dirname(__DIR__, 2) . '/uploads/settings/', ['ico', 'png', 'svg']);
        if ($result['success']) {
            $this->set('favicon', 'uploads/settings/' . $result['filename']);
            return true;
        }
        return false;
    }
}
