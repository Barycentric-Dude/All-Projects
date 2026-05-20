<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $entityId = Auth::getInstance()->getCurrentEntityId();
        $entity = Auth::getInstance()->getCurrentEntity();
        $this->render('settings.index', ['entity' => $entity]);
    }

    public function users()
    {
        $users = $this->db->query("
            SELECT u.*, GROUP_CONCAT(DISTINCT r.name SEPARATOR ', ') as role_names
            FROM users u
            LEFT JOIN user_roles ur ON u.id = ur.user_id
            LEFT JOIN roles r ON ur.role_id = r.id
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ")->fetchAll();

        $this->render('settings.users', ['users' => $users]);
    }

    public function roles()
    {
        $roles = $this->db->query("
            SELECT r.*, COUNT(ur.user_id) as user_count
            FROM roles r
            LEFT JOIN user_roles ur ON r.id = ur.role_id
            GROUP BY r.id
            ORDER BY r.name
        ")->fetchAll();

        $this->render('settings.roles', ['roles' => $roles]);
    }
}
