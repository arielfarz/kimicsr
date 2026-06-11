<?php

class BarangMasuk extends Controller {
    public function __construct() {
        // Both Admin and Petugas can access transactions
        Helper::requireRole(['admin', 'petugas']);
    }

    /**
     * Display all incoming transactions
     */
    public function index() {
        $masukModel = $this->model('BarangMasuk_model');
        $transactions = $masukModel->getAllBarangMasuk();

        $data = [
            'title' => 'Riwayat Barang Masuk',
            'active_menu' => 'barang_masuk',
            'transactions' => $transactions
        ];

        $this->view('barang_masuk/index', $data);
    }

    /**
     * Log new incoming item transaction
     */
    public function create() {
        $masukModel = $this->model('BarangMasuk_model');
        $barangModel = $this->model('Barang_model');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            // Auto-generate transaction ID
            $nomor_transaksi = $masukModel->generateNomorTransaksi();

            $data = [
                'nomor_transaksi' => $nomor_transaksi,
                'tanggal' => Helper::sanitize($_POST['tanggal']),
                'kode_barang' => Helper::sanitize($_POST['kode_barang']),
                'jumlah' => intval($_POST['jumlah']),
                'penerima' => Helper::sanitize($_POST['penerima']),
                'keterangan' => Helper::sanitize($_POST['keterangan'])
            ];

            // Validations
            if (empty($data['tanggal']) || empty($data['kode_barang']) || empty($data['jumlah']) || empty($data['penerima'])) {
                Helper::setFlash('error', 'Gagal', 'Semua kolom form bertanda bintang (*) wajib diisi.');
                Helper::redirect('barangmasuk/create');
            }

            if ($data['jumlah'] <= 0) {
                Helper::setFlash('error', 'Gagal', 'Jumlah barang masuk harus lebih besar dari 0.');
                Helper::redirect('barangmasuk/create');
            }

            // Save record and increment stock
            if ($masukModel->addBarangMasuk($data)) {
                Helper::setFlash('success', 'Berhasil', 'Transaksi masuk ' . $nomor_transaksi . ' berhasil dicatat. Stok bertambah.');
                Helper::redirect('barangmasuk');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal memproses pencatatan barang masuk.');
                Helper::redirect('barangmasuk/create');
            }
        } else {
            // GET request: show transaction form
            $barang = $barangModel->getAllBarang();
            $next_tx = $masukModel->generateNomorTransaksi();

            $data = [
                'title' => 'Catat Barang Masuk',
                'active_menu' => 'barang_masuk',
                'barang' => $barang,
                'next_tx' => $next_tx
            ];

            $this->view('barang_masuk/create', $data);
        }
    }

    /**
     * Delete transaction record and revert stock increase (Admin only)
     */
    public function delete($nomor) {
        // Restrict transaction deletion to Admin only
        Helper::requireRole(['admin']);

        $masukModel = $this->model('BarangMasuk_model');
        
        if ($masukModel->deleteBarangMasuk($nomor)) {
            Helper::setFlash('success', 'Berhasil', 'Transaksi masuk ' . $nomor . ' berhasil dihapus. Stok disesuaikan kembali.');
        } else {
            Helper::setFlash('error', 'Gagal', 'Gagal menghapus transaksi masuk atau menyesuaikan stok.');
        }
        
        Helper::redirect('barangmasuk');
    }
}
