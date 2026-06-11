<?php

class User_model {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Fetch all users
     */
    public function getAllUsers() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id_user DESC");
        return $this->db->resultSet();
    }

    /**
     * Fetch user by primary key ID
     */
    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id_user = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Fetch user by unique username
     */
    public function getUserByUsername($username) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE username = :username");
        $this->db->bind(':username', $username);
        return $this->db->single();
    }

    /**
     * Authenticate user credentials
     * @return array|bool User data on success, false on failure
     */
    public function login($username, $password) {
        $user = $this->getUserByUsername($username);
        if ($user) {
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }

    /**
     * Create user record
     */
    public function addUser($data) {
        $this->db->query("INSERT INTO " . $this->table . " (username, password, nama_lengkap, role) VALUES (:username, :password, :nama_lengkap, :role)");
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind(':nama_lengkap', $data['nama_lengkap']);
        $this->db->bind(':role', $data['role']);
        return $this->db->execute();
    }

    /**
     * Update user record
     */
    public function editUser($data) {
        if (!empty($data['password'])) {
            $this->db->query("UPDATE " . $this->table . " SET username = :username, password = :password, nama_lengkap = :nama_lengkap, role = :role WHERE id_user = :id");
            $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        } else {
            $this->db->query("UPDATE " . $this->table . " SET username = :username, nama_lengkap = :nama_lengkap, role = :role WHERE id_user = :id");
        }
        
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':nama_lengkap', $data['nama_lengkap']);
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':id', $data['id_user']);
        return $this->db->execute();
    }

    /**
     * Delete user record
     */
    public function deleteUser($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id_user = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
