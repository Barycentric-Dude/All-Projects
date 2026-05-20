<?php
class Setting extends Model
{
    protected string $table = 'settings';

    public function get(string $key, string $group = 'general', mixed $default = null): mixed
    {
        $result = $this->rawSingle(
            "SELECT value FROM settings WHERE `key` = ? AND group_name = ?",
            [$key, $group]
        );
        return $result ? $result['value'] : $default;
    }

    public function set(string $key, string $value, string $group = 'general'): void
    {
        $existing = $this->rawSingle(
            "SELECT id FROM settings WHERE `key` = ? AND group_name = ?",
            [$key, $group]
        );
        if ($existing) {
            $this->update($existing['id'], ['value' => $value]);
        } else {
            $this->create([
                'key' => $key,
                'value' => $value,
                'group_name' => $group
            ]);
        }
    }

    public function getGroup(string $group): array
    {
        return $this->raw(
            "SELECT `key`, `value` FROM settings WHERE group_name = ?",
            [$group]
        );
    }

    public function getAllGrouped(): array
    {
        $settings = $this->all();
        $grouped = [];
        foreach ($settings as $setting) {
            $grouped[$setting['group_name']][] = $setting;
        }
        return $grouped;
    }
}
