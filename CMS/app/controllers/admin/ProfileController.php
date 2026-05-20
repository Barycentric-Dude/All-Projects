<?php
class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $user = (new User())->find(Auth::id());
        echo $this->view('admin/profile/index', ['user' => $user], 'admin');
    }

    public function update(): void
    {
        $this->requireAuth();

        $userId = Auth::id();
        $data = [
            'first_name' => Security::sanitize($_POST['first_name'] ?? ''),
            'last_name' => Security::sanitize($_POST['last_name'] ?? ''),
            'email' => Security::sanitize($_POST['email'] ?? ''),
        ];

        $validation = $this->validate($data, [
            'email' => "required|email|unique:users,email,{$userId}",
            'first_name' => 'required',
            'last_name' => 'required',
        ]);

        if ($validation['fails']) {
            Session::flash('error', $validation['errors'][array_key_first($validation['errors'])][0]);
            $this->redirect('admin/profile');
        }

        (new User())->update($userId, $data);

        Session::set('user_name', $data['first_name'] . ' ' . $data['last_name']);
        Session::set('user_email', $data['email']);

        Logger::logUpdate('profile', $userId, 'Updated profile');
        Session::flash('success', 'Profile updated successfully');
        $this->redirect('admin/profile');
    }

    public function password(): void
    {
        $this->requireAuth();

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!$currentPassword || !$newPassword) {
            Session::flash('error', 'Please fill in all password fields');
            $this->redirect('admin/profile');
        }

        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'New passwords do not match');
            $this->redirect('admin/profile');
        }

        if (strlen($newPassword) < 6) {
            Session::flash('error', 'New password must be at least 6 characters');
            $this->redirect('admin/profile');
        }

        $user = (new User())->find(Auth::id());
        if (!Security::verifyPassword($currentPassword, $user['password'])) {
            Session::flash('error', 'Current password is incorrect');
            $this->redirect('admin/profile');
        }

        (new User())->updatePassword(Auth::id(), $newPassword);

        Logger::logUpdate('profile', Auth::id(), 'Changed password');
        Session::flash('success', 'Password changed successfully');
        $this->redirect('admin/profile');
    }
}
