<?php
class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('admin/dashboard');
        }
        echo $this->view('admin/auth/login', ['title' => 'Login'], 'guest');
    }

    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            Session::flash('error', 'Please enter email and password');
            $this->redirect('admin/login');
        }

        $result = Auth::attempt($email, $password);

        if ($result === true) {
            Logger::logLogin(Auth::id());
            Session::flash('success', 'Welcome back, ' . Session::get('username'));
            $this->redirect('admin/dashboard');
        } elseif ($result === 'inactive') {
            Session::flash('error', 'Your account has been deactivated');
        } else {
            Session::flash('error', 'Invalid email or password');
        }

        $this->redirect('admin/login');
    }

    public function logout(): void
    {
        Logger::logLogout(Auth::id());
        Auth::logout();
        Session::flash('success', 'You have been logged out');
        $this->redirect('admin/login');
    }

    public function forgotPasswordForm(): void
    {
        echo $this->view('admin/auth/forgot-password', ['title' => 'Forgot Password'], 'guest');
    }

    public function forgotPassword(): void
    {
        $email = $_POST['email'] ?? '';

        if (!$email) {
            Session::flash('error', 'Please enter your email address');
            $this->redirect('admin/forgot-password');
        }

        $user = (new User())->getByEmail($email);

        if ($user) {
            $token = Security::generateToken();
            $db = Database::getInstance();
            $db->insert('sessions', [
                'user_id' => $user['id'],
                'token' => $token,
                'expires_at' => date('Y-m-d H:i:s', time() + 3600)
            ]);

            // In production, send email with reset link
            Session::flash('success', 'If the email exists, a reset link has been sent');
        } else {
            Session::flash('success', 'If the email exists, a reset link has been sent');
        }

        $this->redirect('admin/login');
    }
}
