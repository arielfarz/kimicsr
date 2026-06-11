<?php

class Helper {
    /**
     * Sanitize input data to prevent XSS attacks
     * @param mixed $data String or Array of inputs
     * @return mixed Sanitized output
     */
    public static function sanitize($data) {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::sanitize($value);
            }
        } else {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
        return $data;
    }

    /**
     * Redirect to relative path with base URL
     * @param string $path Target path
     */
    public static function redirect($path) {
        header('Location: ' . BASEURL . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Generate or fetch CSRF token
     * @return string CSRF token
     */
    public static function csrfToken() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Validate CSRF token from POST request
     */
    public static function validateCsrf() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
            if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
                http_response_code(403);
                die('Validasi CSRF gagal. Akses ditolak.');
            }
        }
    }

    /**
     * Set a flash message to display using SweetAlert2 on the next page load
     * @param string $type alert type (success, error, warning, info)
     * @param string $title alert title
     * @param string $message alert description
     */
    public static function setFlash($type, $title, $message) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = [
            'type' => $type,
            'title' => $title,
            'message' => $message
        ];
    }

    /**
     * Fetch and clear the flash message
     * @return array|null Flash message data
     */
    public static function flash() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    /**
     * Check if a user is currently logged in
     * @return bool True if logged in
     */
    public static function isLoggedIn() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
    }

    /**
     * Enforce user login. Redirects to login page if unauthenticated.
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            self::setFlash('error', 'Akses Ditolak', 'Silakan login terlebih dahulu.');
            self::redirect('auth/login');
        }
    }

    /**
     * Enforce specific roles (Role Based Access Control).
     * Redirects to dashboard if user role is not authorized.
     * @param array $allowedRoles Array of permitted roles (e.g., ['admin', 'petugas'])
     */
    public static function requireRole($allowedRoles = []) {
        self::requireLogin();
        $userRole = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
        if (!empty($allowedRoles) && !in_array($userRole, $allowedRoles)) {
            self::setFlash('warning', 'Akses Terbatas', 'Anda tidak memiliki hak akses untuk halaman ini.');
            self::redirect('dashboard');
        }
    }
}
