<?php
class AuthController extends Controller {
    public function index() {
        $data['judul'] = 'Login - InvenTrack Pro';
        $this->view('auth/login', $data);
    }

    public function login() {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->model('User_model')->getUserByEmail($email);

        if ($user) {
            // HANYA MENERIMA PASSWORD DENGAN HASH BCRYPT YANG VALID
            if (password_verify($password, $user['password'])) {
                
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $user['id']; 
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name']; 

                // Redirect berdasarkan role
                if ($user['role'] == 'admin') {
                    header('Location: ' . BASEURL . '/admin');
                } else {
                    header('Location: ' . BASEURL . '/user');
                }
                exit;
            }
        }

        // Jika email tidak ada atau password salah
        header('Location: ' . BASEURL . '/auth');
        exit;
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASEURL . '/auth');
        exit;
    }
}