<?php

class Auth extends Controller {
    public function index() {
        Helper::redirect('auth/login');
    }

    /**
     * Handle Login authentication and page load
     */
    public function login() {
        // Redirect to dashboard if session is already active
        if (Helper::isLoggedIn()) {
            Helper::redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF Token
            Helper::validateCsrf();
            
            $username = Helper::sanitize($_POST['username']);
            $password = $_POST['password']; // Retrieve plain password for hashing check
            
            if (empty($username) || empty($password)) {
                Helper::setFlash('error', 'Login Gagal', 'Username dan Password wajib diisi.');
                Helper::redirect('auth/login');
            }
            
            $userModel = $this->model('User_model');
            $user = $userModel->login($username, $password);
            
            if ($user) {
                // Populate session storage
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['user_username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_fullname'] = $user['nama_lengkap'];
                
                Helper::setFlash('success', 'Login Berhasil', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
                Helper::redirect('dashboard');
            } else {
                Helper::setFlash('error', 'Login Gagal', 'Username atau Password salah.');
                Helper::redirect('auth/login');
            }
        } else {
            // Load login view with layout disabled
            $data = [
                'title' => 'Login Sistem Inventaris CSR',
                'no_layout' => true
            ];
            $this->view('auth/login', $data);
        }
    }

    /**
     * Terminate active user sessions
     */
    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Flush all session variables
        $_SESSION = [];
        session_destroy();
        
        // Start a temporary session to pass logout SweetAlert notification
        session_start();
        Helper::setFlash('success', 'Logout Berhasil', 'Anda telah aman keluar dari sistem.');
        Helper::redirect('auth/login');
    }
}
