<?php
require_once __DIR__ . '/BaseController.php';
require_once dirname(__DIR__) . '/models/auth/User.php';
require_once dirname(__DIR__) . '/models/auth/Role.php';

class AuthController extends BaseController {

    public function login() {
        if (Session::isLoggedIn()) {
            redirect('dashboard');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->getPost('email');
            $password = $this->getPost('password');
            $remember = $this->getPost('remember') === 'on';
            $userModel = new User();
            if ($userModel->authenticate($email, $password, $remember)) {
                $userModel->loadPermissionsIntoSession(Session::userId());
                $redirect = Session::get('redirect_after_login', 'dashboard');
                Session::remove('redirect_after_login');
                if (isAjaxRequest()) {
                    jsonSuccess(['redirect' => $redirect], 'Login successful');
                }
                redirect($redirect);
            } else {
                if (isAjaxRequest()) {
                    jsonError('Invalid email or password');
                }
                showError('Invalid email or password');
            }
        }
        $this->viewData['page_title'] = 'Login';
        $this->authView('auth/login');
    }

    public function logout() {
        $userModel = new User();
        $userModel->logout();
        redirect('login');
    }

    public function forgotPassword() {
        if (Session::isLoggedIn()) redirect('dashboard');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->getPost('email');
            $userModel = new User();
            if ($userModel->sendPasswordReset($email)) {
                showSuccess('Password reset link has been sent to your email');
            } else {
                showError('Email not found in our system');
            }
        }
        $this->viewData['page_title'] = 'Forgot Password';
        $this->authView('auth/forgot_password');
    }

    public function resetPassword() {
        if (Session::isLoggedIn()) redirect('dashboard');
        $token = $this->getGet('token');
        if (!$token) {
            showError('Invalid reset token');
            redirect('login');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $this->getPost('password');
            $confirm = $this->getPost('password_confirmation');
            if ($password !== $confirm) {
                showError('Passwords do not match');
            } elseif (strlen($password) < 8) {
                showError('Password must be at least 8 characters');
            } else {
                $userModel = new User();
                if ($userModel->resetPassword($token, $password)) {
                    showSuccess('Password has been reset successfully. Please login.');
                    redirect('login');
                } else {
                    showError('Invalid or expired reset token');
                }
            }
        }
        $this->viewData['token'] = $token;
        $this->viewData['page_title'] = 'Reset Password';
        $this->authView('auth/reset_password');
    }

    public function verifyEmail() {
        $token = $this->getGet('token');
        if ($token) {
            $userModel = new User();
            if ($userModel->verifyEmail($token)) {
                showSuccess('Email verified successfully. You can now login.');
            } else {
                showError('Invalid verification token');
            }
        }
        redirect('login');
    }

    public function profile() {
        $this->requireAuth();
        $userModel = new User();
        $user = $userModel->getById(Session::userId());
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'full_name' => $this->getPost('full_name'),
                'phone' => $this->getPost('phone'),
                'address' => $this->getPost('address'),
                'city' => $this->getPost('city'),
                'state' => $this->getPost('state'),
                'country' => $this->getPost('country'),
                'zipcode' => $this->getPost('zipcode'),
                'gender' => $this->getPost('gender'),
                'date_of_birth' => $this->getPost('date_of_birth'),
            ];
            if ($userModel->updateProfile(Session::userId(), $data)) {
                if (!empty($_FILES['avatar']['name'])) {
                    $result = uploadFile($_FILES['avatar'], dirname(__DIR__) . '/uploads/photos/');
                    if ($result['success']) {
                        $userModel->update(Session::userId(), ['avatar' => 'uploads/photos/' . $result['filename']]);
                    }
                }
                showSuccess('Profile updated successfully');
            } else {
                showError('Failed to update profile');
            }
            redirect('profile');
        }
        $this->viewData['user'] = $user;
        $this->viewData['page_title'] = 'My Profile';
        $this->adminView('auth/profile');
    }

    public function changePassword() {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = $this->getPost('current_password');
            $new = $this->getPost('new_password');
            $confirm = $this->getPost('confirm_password');
            if ($new !== $confirm) {
                showError('New passwords do not match');
            } elseif (strlen($new) < 8) {
                showError('Password must be at least 8 characters');
            } else {
                $userModel = new User();
                $user = $userModel->getById(Session::userId());
                if (Security::verifyPassword($current, $user->password)) {
                    $userModel->updateProfile(Session::userId(), ['password' => $new]);
                    showSuccess('Password changed successfully');
                } else {
                    showError('Current password is incorrect');
                }
            }
            redirect('change-password');
        }
        $this->viewData['page_title'] = 'Change Password';
        $this->adminView('auth/change_password');
    }
}
