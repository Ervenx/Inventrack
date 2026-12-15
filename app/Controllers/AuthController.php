<?php
class AuthController extends Controller {
    public function index() {
        $data['judul'] = 'Login - InvenTrack Pro';
        $this->view('auth/login', $data);
    }

    public function login() {
        $user = $this->model('User_model')->getUserByEmail($_POST['email'] ?? '');

        // Email tidak ada atau password salah
        if (!$user || !password_verify($_POST['password'] ?? '', $user['password'])) {
            $this->redirect('/auth');
        }

        Session::start();
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        // Redirect berdasarkan role
        $this->redirect($user['role'] == 'admin' ? '/admin' : '/user');
    }

    public function logout() {
        Session::start();
        session_destroy();
        $this->redirect('/auth');
    }
}
