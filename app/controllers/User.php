<?php

class User extends Controller {
    public function __construct() {
        // Only Admin role can access user management
        Helper::requireRole(['admin']);
    }

    /**
     * Display all users
     */
    public function index() {
        $userModel = $this->model('User_model');
        $users = $userModel->getAllUsers();

        $data = [
            'title' => 'Kelola User',
            'active_menu' => 'user',
            'users' => $users
        ];

        $this->view('user/index', $data);
    }

    /**
     * Create new user record (POST only)
     */
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            $data = [
                'username' => Helper::sanitize($_POST['username']),
                'password' => $_POST['password'], // keep plain for hashing
                'nama_lengkap' => Helper::sanitize($_POST['nama_lengkap']),
                'role' => Helper::sanitize($_POST['role'])
            ];

            // Validations
            if (empty($data['username']) || empty($data['password']) || empty($data['nama_lengkap']) || empty($data['role'])) {
                Helper::setFlash('error', 'Gagal', 'Semua kolom form wajib diisi.');
                Helper::redirect('user');
            }

            $userModel = $this->model('User_model');
            
            // Check if username already exists
            $existing = $userModel->getUserByUsername($data['username']);
            if ($existing) {
                Helper::setFlash('error', 'Gagal', 'Username sudah terdaftar.');
                Helper::redirect('user');
            }

            if ($userModel->addUser($data)) {
                Helper::setFlash('success', 'Berhasil', 'User baru berhasil ditambahkan.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal menambahkan user baru.');
            }
            Helper::redirect('user');
        } else {
            Helper::redirect('user');
        }
    }

    /**
     * Fetch user profile details as JSON for AJAX edit forms
     */
    public function getJson($id) {
        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($id);
        
        if ($user) {
            unset($user['password']); // Strip hashed credentials before transferring
            header('Content-Type: application/json');
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User tidak ditemukan']);
        }
        exit;
    }

    /**
     * Update user record (POST only)
     */
    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            $data = [
                'id_user' => intval($_POST['id_user']),
                'username' => Helper::sanitize($_POST['username']),
                'password' => $_POST['password'], // empty if not changing
                'nama_lengkap' => Helper::sanitize($_POST['nama_lengkap']),
                'role' => Helper::sanitize($_POST['role'])
            ];

            if (empty($data['id_user']) || empty($data['username']) || empty($data['nama_lengkap']) || empty($data['role'])) {
                Helper::setFlash('error', 'Gagal', 'Semua kolom form wajib diisi.');
                Helper::redirect('user');
            }

            $userModel = $this->model('User_model');
            
            // Check if username is taken by another user
            $existing = $userModel->getUserByUsername($data['username']);
            if ($existing && $existing['id_user'] != $data['id_user']) {
                Helper::setFlash('error', 'Gagal', 'Username telah digunakan oleh akun lain.');
                Helper::redirect('user');
            }

            if ($userModel->editUser($data)) {
                // If editing self, update current session variables
                if ($data['id_user'] == $_SESSION['user_id']) {
                    $_SESSION['user_fullname'] = $data['nama_lengkap'];
                    $_SESSION['user_username'] = $data['username'];
                }
                Helper::setFlash('success', 'Berhasil', 'User berhasil diperbarui.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal memperbarui user.');
            }
            Helper::redirect('user');
        } else {
            Helper::redirect('user');
        }
    }

    /**
     * Delete user record
     */
    public function delete($id) {
        // Admin cannot delete their own account
        if ($id == $_SESSION['user_id']) {
            Helper::setFlash('error', 'Gagal', 'Anda tidak dapat menghapus akun Anda sendiri.');
            Helper::redirect('user');
        }

        $userModel = $this->model('User_model');
        if ($userModel->deleteUser($id)) {
            Helper::setFlash('success', 'Berhasil', 'User berhasil dihapus.');
        } else {
            Helper::setFlash('error', 'Gagal', 'Gagal menghapus user.');
        }
        Helper::redirect('user');
    }
}
