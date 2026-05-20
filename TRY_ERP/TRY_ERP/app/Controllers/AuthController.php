<?php
// ============================================================
// TRY ERP - Authentication Controller
// ============================================================

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Security;

class AuthController extends Controller
{
    public function loginForm()
    {
        $auth = Auth::getInstance();
        if ($auth->check()) {
            $this->redirect('/dashboard');
        }

        $this->view->setLayout('layouts/login');
        $this->render('auth.login');
    }

    public function login()
    {
        if (!$this->isPost()) {
            $this->redirect('/login');
        }

        $username = $this->getPost('username');
        $password = $this->getPost('password');

        if (empty($username) || empty($password)) {
            $this->setFlash('error', 'Please enter username and password');
            $this->back();
        }

        $auth = Auth::getInstance();
        if ($auth->attempt($username, $password)) {
            $this->setFlash('success', 'Welcome back, ' . $auth->user()->first_name . '!');
            $this->redirect('/dashboard');
        } else {
            $this->setFlash('error', 'Invalid username or password');
            $this->back();
        }
    }

    public function logout()
    {
        $auth = Auth::getInstance();
        $auth->logout();
        $this->redirect('/login');
    }

    public function forgotPasswordForm()
    {
        $this->view->setLayout('layouts/login');
        $this->render('auth.forgot-password');
    }

    public function forgotPassword()
    {
        $email = $this->getPost('email');
        if (!$email) {
            $this->setFlash('error', 'Please enter your email');
            $this->back();
        }

        $user = $this->db->query(
            "SELECT * FROM users WHERE email = ? AND is_active = 1",
            [$email]
        )->fetch();

        if ($user) {
            $token = Security::generateToken(64);
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $this->db->query(
                "UPDATE users SET password_reset_token = ?, password_reset_expires = ? WHERE id = ?",
                [$token, $expires, $user->id]
            );

            // In production, send email here
            // mail($email, 'Password Reset', "Your reset link: " . url('/reset-password/' . $token));
        }

        $this->setFlash('success', 'If the email exists, a reset link has been sent');
        $this->redirect('/login');
    }

    public function resetPasswordForm($token)
    {
        $user = $this->db->query(
            "SELECT * FROM users WHERE password_reset_token = ? AND password_reset_expires > NOW()",
            [$token]
        )->fetch();

        if (!$user) {
            $this->setFlash('error', 'Invalid or expired reset token');
            $this->redirect('/login');
        }

        $this->view->setLayout('layouts/login');
        $this->render('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword()
    {
        $token = $this->getPost('token');
        $password = $this->getPost('password');
        $confirm = $this->getPost('password_confirmation');

        if (!$password || $password !== $confirm) {
            $this->setFlash('error', 'Passwords do not match');
            $this->back();
        }

        $user = $this->db->query(
            "SELECT * FROM users WHERE password_reset_token = ? AND password_reset_expires > NOW()",
            [$token]
        )->fetch();

        if (!$user) {
            $this->setFlash('error', 'Invalid or expired reset token');
            $this->redirect('/login');
        }

        $this->db->query(
            "UPDATE users SET password = ?, password_reset_token = NULL, password_reset_expires = NULL WHERE id = ?",
            [Security::hash($password), $user->id]
        );

        $this->setFlash('success', 'Password has been reset successfully');
        $this->redirect('/login');
    }
}
