<?php
class UsersController extends Controller
{
    private User $userModel;
    private Role $roleModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->roleModel = new Role();
    }

    public function index(): void
    {
        $this->requireAuth();
        $users = $this->userModel->getAllWithRoles();
        echo $this->view('admin/users/index', ['users' => $users], 'admin');
    }

    public function create(): void
    {
        $this->requireAuth();
        $roles = $this->roleModel->all();
        echo $this->view('admin/users/create', ['roles' => $roles], 'admin');
    }

    public function store(): void
    {
        $this->requireAuth();

        $data = [
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'role_id' => (int)($_POST['role_id'] ?? 0),
            'status' => (int)($_POST['status'] ?? 1),
        ];

        $validation = $this->validate($data, [
            'username' => 'required|min:3|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'first_name' => 'required',
            'last_name' => 'required',
        ]);

        if ($validation['fails']) {
            Session::flash('error', $validation['errors'][array_key_first($validation['errors'])][0]);
            $this->redirect('admin/users/create');
        }

        $data['password'] = Security::hashPassword($data['password']);
        $userId = $this->userModel->create($data);
        Logger::logCreate('user', $userId, "Created user: {$data['username']}");

        Session::flash('success', 'User created successfully');
        $this->redirect('admin/users');
    }

    public function edit(int $id): void
    {
        $this->requireAuth();
        $user = $this->userModel->find($id);
        if (!$user) {
            Session::flash('error', 'User not found');
            $this->redirect('admin/users');
        }
        $roles = $this->roleModel->all();
        echo $this->view('admin/users/edit', ['user' => $user, 'roles' => $roles], 'admin');
    }

    public function update(int $id): void
    {
        $this->requireAuth();

        $user = $this->userModel->find($id);
        if (!$user) {
            Session::flash('error', 'User not found');
            $this->redirect('admin/users');
        }

        $data = [
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? '',
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'role_id' => (int)($_POST['role_id'] ?? 0),
            'status' => (int)($_POST['status'] ?? 1),
        ];

        $validation = $this->validate($data, [
            'username' => "required|min:3|unique:users,username,{$id}",
            'email' => "required|email|unique:users,email,{$id}",
            'first_name' => 'required',
            'last_name' => 'required',
        ]);

        if ($validation['fails']) {
            Session::flash('error', $validation['errors'][array_key_first($validation['errors'])][0]);
            $this->redirect("admin/users/edit/{$id}");
        }

        $this->userModel->update($id, $data);

        if (!empty($_POST['password'])) {
            $this->userModel->updatePassword($id, $_POST['password']);
        }

        Logger::logUpdate('user', $id, "Updated user: {$data['username']}");
        Session::flash('success', 'User updated successfully');
        $this->redirect('admin/users');
    }

    public function delete(int $id): void
    {
        $this->requireAuth();

        if ($id === Auth::id()) {
            Session::flash('error', 'You cannot delete your own account');
            $this->redirect('admin/users');
        }

        $user = $this->userModel->find($id);
        $this->userModel->delete($id);
        Logger::logDelete('user', $id, "Deleted user: {$user['username']}");
        Session::flash('success', 'User deleted successfully');
        $this->redirect('admin/users');
    }
}
