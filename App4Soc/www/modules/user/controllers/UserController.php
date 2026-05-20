<?php
class UserController extends Controller {
    public function __construct() {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['super_admin']);
    }

    public function index() {
        $societyId = Auth::societyId();
        $users = $this->db->fetchAll(
            "SELECT u.*, r.role_name, s.society_name FROM users u 
             JOIN roles r ON u.role_id = r.id 
             LEFT JOIN societies s ON u.society_id = s.id 
             ORDER BY u.created_at DESC"
        );
        $this->render('user.index', ['users' => $users]);
    }

    public function create() {
        $roles = $this->db->fetchAll("SELECT * FROM roles");
        $societies = $this->db->fetchAll("SELECT * FROM societies WHERE status = 'active'");
        $this->render('user.form', ['user' => null, 'roles' => $roles, 'societies' => $societies]);
    }

    public function store() {
        $data = [
            'society_id' => $this->getPost('society_id') ?: null,
            'role_id' => $this->getPost('role_id'),
            'username' => $this->getPost('username'),
            'password' => password_hash($this->getPost('password'), PASSWORD_DEFAULT),
            'email' => $this->getPost('email'),
            'mobile' => $this->getPost('mobile'),
            'full_name' => $this->getPost('full_name'),
            'is_active' => $this->getPost('is_active', 1),
        ];
        $this->db->insert('users', $data);
        $this->setFlash('success', 'User created');
        $this->redirect('users');
    }

    public function edit($id) {
        $user = $this->db->fetch("SELECT * FROM users WHERE id = :id", ['id' => $id]);
        $roles = $this->db->fetchAll("SELECT * FROM roles");
        $societies = $this->db->fetchAll("SELECT * FROM societies WHERE status = 'active'");
        $this->render('user.form', ['user' => $user, 'roles' => $roles, 'societies' => $societies]);
    }

    public function update($id) {
        $data = [
            'society_id' => $this->getPost('society_id') ?: null,
            'role_id' => $this->getPost('role_id'),
            'email' => $this->getPost('email'),
            'mobile' => $this->getPost('mobile'),
            'full_name' => $this->getPost('full_name'),
            'is_active' => $this->getPost('is_active', 1),
        ];
        if ($this->getPost('password')) {
            $data['password'] = password_hash($this->getPost('password'), PASSWORD_DEFAULT);
        }
        $this->db->update('users', $data, 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'User updated');
        $this->redirect('users');
    }

    public function delete($id) {
        $this->db->update('users', ['is_active' => 0], 'id = :id', ['id' => $id]);
        $this->setFlash('success', 'User deactivated');
        $this->redirect('users');
    }
}
