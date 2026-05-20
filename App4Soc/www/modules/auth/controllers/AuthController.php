<?php
class AuthController extends Controller {
    protected $layout = 'login';

    public function login() {
        if (Auth::isLoggedIn()) {
            $this->redirect('dashboard');
        }

        if ($this->isPost()) {
            $username = $this->getPost('username');
            $password = $this->getPost('password');

            if (empty($username) || empty($password)) {
                $this->setFlash('error', 'Please enter username and password');
                $this->render('auth.login');
                return;
            }

            if (Auth::login($username, $password)) {
                $this->setFlash('success', 'Welcome back, ' . Auth::fullName() . '!');
                $this->redirect('dashboard');
            } else {
                $this->setFlash('error', 'Invalid username or password');
                $this->render('auth.login');
                return;
            }
        }

        $this->render('auth.login');
    }

    public function logout() {
        Auth::logout();
        $this->redirect('auth/login');
    }
}
