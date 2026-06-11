<?php

class Kategori_model {
    private $table = 'kategori_barang';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Fetch all categories
     */
    public function getAllKategori() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id_kategori DESC");
        return $this->db->resultSet();
    }

    /**
     * Fetch category by ID
     */
    public function getKategoriById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id_kategori = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Create category record
     */
    public function addKategori($data) {
        $this->db->query("INSERT INTO " . $this->table . " (nama_kategori, deskripsi) VALUES (:nama_kategori, :deskripsi)");
        $this->db->bind(':nama_kategori', $data['nama_kategori']);
        $this->db->bind(':deskripsi', $data['deskripsi']);
        return $this->db->execute();
    }

    /**
     * Update category record
     */
    public function editKategori($data) {
        $this->db->query("UPDATE " . $this->table . " SET nama_kategori = :nama_kategori, deskripsi = :deskripsi WHERE id_kategori = :id");
        $this->db->bind(':nama_kategori', $data['nama_kategori']);
        $this->db->bind(':deskripsi', $data['deskripsi']);
        $this->db->bind(':id', $data['id_kategori']);
        return $this->db->execute();
    }

    /**
     * Delete category record
     */
    public function deleteKategori($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id_kategori = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * Search category by keyword
     */
    public function searchKategori($keyword) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE nama_kategori LIKE :keyword OR deskripsi LIKE :keyword");
        $this->db->bind(':keyword', "%$keyword%");
        return $this->db->resultSet();
    }
}
