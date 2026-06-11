<?php

class Barang_model {
    private $table = 'barang';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Fetch all items joined with category names
     */
    public function getAllBarang() {
        $this->db->query("SELECT b.*, k.nama_kategori 
                          FROM " . $this->table . " b 
                          LEFT JOIN kategori_barang k ON b.id_kategori = k.id_kategori 
                          ORDER BY b.kode_barang DESC");
        return $this->db->resultSet();
    }

    /**
     * Fetch one item by its primary key (kode_barang)
     */
    public function getBarangByKode($kode) {
        $this->db->query("SELECT b.*, k.nama_kategori 
                          FROM " . $this->table . " b 
                          LEFT JOIN kategori_barang k ON b.id_kategori = k.id_kategori 
                          WHERE b.kode_barang = :kode");
        $this->db->bind(':kode', $kode);
        return $this->db->single();
    }

    /**
     * Auto generate sequential kode_barang in form of BRG-XXXX
     */
    public function generateKodeBarang() {
        $this->db->query("SELECT kode_barang FROM " . $this->table . " ORDER BY CAST(SUBSTRING(kode_barang, 5) AS UNSIGNED) DESC LIMIT 1");
        $lastRow = $this->db->single();
        if ($lastRow) {
            $lastCode = $lastRow['kode_barang'];
            $numPart = intval(substr($lastCode, 4));
            $nextNum = $numPart + 1;
            return 'BRG-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        } else {
            return 'BRG-0001';
        }
    }

    /**
     * Create product item record
     */
    public function addBarang($data) {
        $this->db->query("INSERT INTO " . $this->table . " 
                          (kode_barang, nama_barang, id_kategori, satuan, stok, stok_minimum, lokasi, keterangan, foto) 
                          VALUES (:kode_barang, :nama_barang, :id_kategori, :satuan, :stok, :stok_minimum, :lokasi, :keterangan, :foto)");
        
        $this->db->bind(':kode_barang', $data['kode_barang']);
        $this->db->bind(':nama_barang', $data['nama_barang']);
        $this->db->bind(':id_kategori', $data['id_kategori']);
        $this->db->bind(':satuan', $data['satuan']);
        $this->db->bind(':stok', $data['stok']);
        $this->db->bind(':stok_minimum', $data['stok_minimum']);
        $this->db->bind(':lokasi', $data['lokasi']);
        $this->db->bind(':keterangan', $data['keterangan']);
        $this->db->bind(':foto', $data['foto']);
        return $this->db->execute();
    }

    /**
     * Update product item record
     */
    public function editBarang($data) {
        $this->db->query("UPDATE " . $this->table . " SET 
                            nama_barang = :nama_barang, 
                            id_kategori = :id_kategori, 
                            satuan = :satuan, 
                            stok = :stok, 
                            stok_minimum = :stok_minimum, 
                            lokasi = :lokasi, 
                            keterangan = :keterangan, 
                            foto = :foto 
                          WHERE kode_barang = :kode_barang");
        
        $this->db->bind(':nama_barang', $data['nama_barang']);
        $this->db->bind(':id_kategori', $data['id_kategori']);
        $this->db->bind(':satuan', $data['satuan']);
        $this->db->bind(':stok', $data['stok']);
        $this->db->bind(':stok_minimum', $data['stok_minimum']);
        $this->db->bind(':lokasi', $data['lokasi']);
        $this->db->bind(':keterangan', $data['keterangan']);
        $this->db->bind(':foto', $data['foto']);
        $this->db->bind(':kode_barang', $data['kode_barang']);
        return $this->db->execute();
    }

    /**
     * Delete product item and remove its photo from disk
     */
    public function deleteBarang($kode) {
        $barang = $this->getBarangByKode($kode);
        if ($barang && !empty($barang['foto'])) {
            $filePath = dirname(__DIR__, 2) . '/public/uploads/' . $barang['foto'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $this->db->query("DELETE FROM " . $this->table . " WHERE kode_barang = :kode");
        $this->db->bind(':kode', $kode);
        return $this->db->execute();
    }

    /**
     * Update stock amount by positive/negative offset
     */
    public function updateStok($kode, $jumlah) {
        $this->db->query("UPDATE " . $this->table . " SET stok = stok + :jumlah WHERE kode_barang = :kode");
        $this->db->bind(':jumlah', $jumlah);
        $this->db->bind(':kode', $kode);
        return $this->db->execute();
    }

    /**
     * Get stock and status breakdown
     */
    public function getStokStatus() {
        $this->db->query("SELECT b.*, k.nama_kategori, 
                            CASE 
                                WHEN b.stok = 0 THEN 'habis'
                                WHEN b.stok <= b.stok_minimum THEN 'menipis'
                                ELSE 'aman'
                            END AS status_stok
                          FROM " . $this->table . " b
                          LEFT JOIN kategori_barang k ON b.id_kategori = k.id_kategori
                          ORDER BY FIELD(status_stok, 'habis', 'menipis', 'aman'), b.kode_barang ASC");
        return $this->db->resultSet();
    }
}
