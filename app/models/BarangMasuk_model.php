<?php

class BarangMasuk_model {
    private $table = 'barang_masuk';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Fetch all incoming transactions with item details
     */
    public function getAllBarangMasuk() {
        $this->db->query("SELECT bm.*, b.nama_barang, b.satuan 
                          FROM " . $this->table . " bm
                          LEFT JOIN barang b ON bm.kode_barang = b.kode_barang
                          ORDER BY bm.created_at DESC");
        return $this->db->resultSet();
    }

    /**
     * Fetch transaction details by transaction number
     */
    public function getBarangMasukByNomor($nomor) {
        $this->db->query("SELECT bm.*, b.nama_barang, b.satuan 
                          FROM " . $this->table . " bm
                          LEFT JOIN barang b ON bm.kode_barang = b.kode_barang
                          WHERE bm.nomor_transaksi = :nomor");
        $this->db->bind(':nomor', $nomor);
        return $this->db->single();
    }

    /**
     * Generate sequential Transaction ID (e.g. BM-20260603-0001)
     */
    public function generateNomorTransaksi() {
        $today = date('Ymd');
        $prefix = 'BM-' . $today . '-';
        
        $this->db->query("SELECT nomor_transaksi FROM " . $this->table . " WHERE nomor_transaksi LIKE :prefix ORDER BY nomor_transaksi DESC LIMIT 1");
        $this->db->bind(':prefix', $prefix . '%');
        $lastRow = $this->db->single();
        
        if ($lastRow) {
            $lastNum = intval(substr($lastRow['nomor_transaksi'], -4));
            $nextNum = $lastNum + 1;
            return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        } else {
            return $prefix . '0001';
        }
    }

    /**
     * Save transaction record and increase item stock level
     * Uses atomic transactions
     */
    public function addBarangMasuk($data) {
        try {
            $this->db->beginTransaction();
            
            // 1. Insert transaction
            $this->db->query("INSERT INTO " . $this->table . " 
                              (nomor_transaksi, tanggal, kode_barang, jumlah, penerima, keterangan) 
                              VALUES (:nomor_transaksi, :tanggal, :kode_barang, :jumlah, :penerima, :keterangan)");
            $this->db->bind(':nomor_transaksi', $data['nomor_transaksi']);
            $this->db->bind(':tanggal', $data['tanggal']);
            $this->db->bind(':kode_barang', $data['kode_barang']);
            $this->db->bind(':jumlah', $data['jumlah']);
            $this->db->bind(':penerima', $data['penerima']);
            $this->db->bind(':keterangan', $data['keterangan']);
            $this->db->execute();
            
            // 2. Increment stock in barang table
            $this->db->query("UPDATE barang SET stok = stok + :jumlah WHERE kode_barang = :kode_barang");
            $this->db->bind(':jumlah', $data['jumlah']);
            $this->db->bind(':kode_barang', $data['kode_barang']);
            $this->db->execute();
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Remove transaction record and decrement item stock level
     * Uses atomic transactions
     */
    public function deleteBarangMasuk($nomor) {
        $trans = $this->getBarangMasukByNomor($nomor);
        if (!$trans) return false;

        try {
            $this->db->beginTransaction();

            // 1. Decrement stock from barang table
            $this->db->query("UPDATE barang SET stok = stok - :jumlah WHERE kode_barang = :kode_barang");
            $this->db->bind(':jumlah', $trans['jumlah']);
            $this->db->bind(':kode_barang', $trans['kode_barang']);
            $this->db->execute();

            // 2. Delete transaction record
            $this->db->query("DELETE FROM " . $this->table . " WHERE nomor_transaksi = :nomor");
            $this->db->bind(':nomor', $nomor);
            $this->db->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Get incoming transactions within a date range for reports
     */
    public function getBarangMasukByRange($start, $end) {
        $this->db->query("SELECT bm.*, b.nama_barang, b.satuan, k.nama_kategori 
                          FROM " . $this->table . " bm
                          LEFT JOIN barang b ON bm.kode_barang = b.kode_barang
                          LEFT JOIN kategori_barang k ON b.id_kategori = k.id_kategori
                          WHERE bm.tanggal BETWEEN :start AND :end
                          ORDER BY bm.tanggal ASC");
        $this->db->bind(':start', $start);
        $this->db->bind(':end', $end);
        return $this->db->resultSet();
    }
}
