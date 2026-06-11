<?php

class BarangKeluar extends Controller {
    public function __construct() {
        // Both Admin and Petugas can access transactions
        Helper::requireRole(['admin', 'petugas']);
    }

    /**
     * Display all outgoing transactions
     */
    public function index() {
        $keluarModel = $this->model('BarangKeluar_model');
        $transactions = $keluarModel->getAllBarangKeluar();

        $data = [
            'title' => 'Riwayat Barang Keluar',
            'active_menu' => 'barang_keluar',
            'transactions' => $transactions
        ];

        $this->view('barang_keluar/index', $data);
    }

    /**
     * Log new outgoing item transaction
     */
    public function create() {
        $keluarModel = $this->model('BarangKeluar_model');
        $barangModel = $this->model('Barang_model');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            // Auto-generate transaction ID
            $nomor_transaksi = $keluarModel->generateNomorTransaksi();

            $data = [
                'nomor_transaksi' => $nomor_transaksi,
                'tanggal' => Helper::sanitize($_POST['tanggal']),
                'kode_barang' => Helper::sanitize($_POST['kode_barang']),
                'jumlah' => intval($_POST['jumlah']),
                'tujuan_penggunaan' => Helper::sanitize($_POST['tujuan_penggunaan']),
                'penanggung_jawab' => Helper::sanitize($_POST['penanggung_jawab']),
                'keterangan' => Helper::sanitize($_POST['keterangan'])
            ];

            // Validations
            if (empty($data['tanggal']) || empty($data['kode_barang']) || empty($data['jumlah']) || empty($data['tujuan_penggunaan']) || empty($data['penanggung_jawab'])) {
                Helper::setFlash('error', 'Gagal', 'Semua kolom form bertanda bintang (*) wajib diisi.');
                Helper::redirect('barangkeluar/create');
            }

            if ($data['jumlah'] <= 0) {
                Helper::setFlash('error', 'Gagal', 'Jumlah barang keluar harus lebih besar dari 0.');
                Helper::redirect('barangkeluar/create');
            }

            // Save record and decrement stock (with validation check inside model transaction)
            $result = $keluarModel->addBarangKeluar($data);
            
            if ($result['status'] === true) {
                Helper::setFlash('success', 'Berhasil', 'Transaksi keluar ' . $nomor_transaksi . ' berhasil dicatat. Stok berkurang.');
                Helper::redirect('barangkeluar');
            } else {
                Helper::setFlash('error', 'Transaksi Ditolak', $result['message']);
                Helper::redirect('barangkeluar/create');
            }
        } else {
            // GET request: show transaction form
            $barang = $barangModel->getAllBarang();
            $next_tx = $keluarModel->generateNomorTransaksi();

            $data = [
                'title' => 'Catat Barang Keluar',
                'active_menu' => 'barang_keluar',
                'barang' => $barang,
                'next_tx' => $next_tx
            ];

            $this->view('barang_keluar/create', $data);
        }
    }

    /**
     * Delete transaction record and revert stock reduction (Admin only)
     */
    public function delete($nomor) {
        // Restrict transaction deletion to Admin only
        Helper::requireRole(['admin']);

        $keluarModel = $this->model('BarangKeluar_model');
        
        if ($keluarModel->deleteBarangKeluar($nomor)) {
            Helper::setFlash('success', 'Berhasil', 'Transaksi keluar ' . $nomor . ' berhasil dihapus. Stok disesuaikan kembali.');
        } else {
            Helper::setFlash('error', 'Gagal', 'Gagal menghapus transaksi keluar atau menyesuaikan stok.');
        }
        
        Helper::redirect('barangkeluar');
    }
}
