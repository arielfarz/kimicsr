<?php

class BarangKeluar_model {
    private $table = 'barang_keluar';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Fetch all outgoing transactions with item details
     */
    public function getAllBarangKeluar() {
        $this->db->query("SELECT bk.*, b.nama_barang, b.satuan 
                          FROM " . $this->table . " bk
                          LEFT JOIN barang b ON bk.kode_barang = b.kode_barang
                          ORDER BY bk.created_at DESC");
        return $this->db->resultSet();
    }

    /**
     * Fetch transaction details by transaction number
     */
    public function getBarangKeluarByNomor($nomor) {
        $this->db->query("SELECT bk.*, b.nama_barang, b.satuan 
                          FROM " . $this->table . " bk
                          LEFT JOIN barang b ON bk.kode_barang = b.kode_barang
                          WHERE bk.nomor_transaksi = :nomor");
        $this->db->bind(':nomor', $nomor);
        return $this->db->single();
    }

    /**
     * Generate sequential Transaction ID (e.g. BK-20260603-0001)
     */
    public function generateNomorTransaksi() {
        $today = date('Ymd');
        $prefix = 'BK-' . $today . '-';
        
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
     * Save transaction record and decrease item stock level
     * Validates that stock is not negative
     * Uses atomic transactions
     * @return array Status and optional error message
     */
    public function addBarangKeluar($data) {
        try {
            $this->db->beginTransaction();
            
            // 1. Lock and check stock of target item
            $this->db->query("SELECT stok, nama_barang FROM barang WHERE kode_barang = :kode_barang FOR UPDATE");
            $this->db->bind(':kode_barang', $data['kode_barang']);
            $barang = $this->db->single();
            
            if (!$barang) {
                throw new Exception("Barang tidak ditemukan.");
            }
            
            if ($barang['stok'] < $data['jumlah']) {
                throw new Exception("Stok untuk " . $barang['nama_barang'] . " tidak mencukupi. Stok saat ini: " . $barang['stok'] . ".");
            }
            
            // 2. Insert transaction
            $this->db->query("INSERT INTO " . $this->table . " 
                              (nomor_transaksi, tanggal, kode_barang, jumlah, tujuan_penggunaan, penanggung_jawab, keterangan) 
                              VALUES (:nomor_transaksi, :tanggal, :kode_barang, :jumlah, :tujuan_penggunaan, :penanggung_jawab, :keterangan)");
            $this->db->bind(':nomor_transaksi', $data['nomor_transaksi']);
            $this->db->bind(':tanggal', $data['tanggal']);
            $this->db->bind(':kode_barang', $data['kode_barang']);
            $this->db->bind(':jumlah', $data['jumlah']);
            $this->db->bind(':tujuan_penggunaan', $data['tujuan_penggunaan']);
            $this->db->bind(':penanggung_jawab', $data['penanggung_jawab']);
            $this->db->bind(':keterangan', $data['keterangan']);
            $this->db->execute();
            
            // 3. Decrement stock in barang table
            $this->db->query("UPDATE barang SET stok = stok - :jumlah WHERE kode_barang = :kode_barang");
            $this->db->bind(':jumlah', $data['jumlah']);
            $this->db->bind(':kode_barang', $data['kode_barang']);
            $this->db->execute();
            
            $this->db->commit();
            return ['status' => true];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Remove transaction record and increment item stock level
     * Uses atomic transactions
     */
    public function deleteBarangKeluar($nomor) {
        $trans = $this->getBarangKeluarByNomor($nomor);
        if (!$trans) return false;

        try {
            $this->db->beginTransaction();

            // 1. Increment stock back to barang table
            $this->db->query("UPDATE barang SET stok = stok + :jumlah WHERE kode_barang = :kode_barang");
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
     * Get outgoing transactions within a date range for reports
     */
    public function getBarangKeluarByRange($start, $end) {
        $this->db->query("SELECT bk.*, b.nama_barang, b.satuan, k.nama_kategori 
                          FROM " . $this->table . " bk
                          LEFT JOIN barang b ON bk.kode_barang = b.kode_barang
                          LEFT JOIN kategori_barang k ON b.id_kategori = k.id_kategori
                          WHERE bk.tanggal BETWEEN :start AND :end
                          ORDER BY bk.tanggal ASC");
        $this->db->bind(':start', $start);
        $this->db->bind(':end', $end);
        return $this->db->resultSet();
    }
}
