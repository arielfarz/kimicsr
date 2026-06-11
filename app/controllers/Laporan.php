<?php

class Laporan extends Controller {
    public function __construct() {
        // Only Admin and Pimpinan can view/print reports
        Helper::requireRole(['admin', 'pimpinan']);
    }

    /**
     * Report main interface with filter controls and data previews
     */
    public function index() {
        $type = isset($_GET['type']) ? Helper::sanitize($_GET['type']) : 'barang'; // barang, masuk, keluar
        $filterType = isset($_GET['filter_type']) ? Helper::sanitize($_GET['filter_type']) : 'bulan'; // hari, bulan, tahun
        
        $tanggal = isset($_GET['tanggal']) ? Helper::sanitize($_GET['tanggal']) : date('Y-m-d');
        $bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : intval(date('m'));
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : intval(date('Y'));
        
        $statusStok = isset($_GET['status_stok']) ? Helper::sanitize($_GET['status_stok']) : ''; // for barang report

        $results = [];
        
        // Execute queries based on filters
        if ($type === 'barang') {
            $barangModel = $this->model('Barang_model');
            $allBarang = $barangModel->getStokStatus();
            
            if (!empty($statusStok)) {
                foreach ($allBarang as $b) {
                    if ($b['status_stok'] === $statusStok) {
                        $results[] = $b;
                    }
                }
            } else {
                $results = $allBarang;
            }
        } else {
            // Determine date range for transactions
            $dateRange = $this->getDateRange($filterType, $tanggal, $bulan, $tahun);
            
            if ($type === 'masuk') {
                $masukModel = $this->model('BarangMasuk_model');
                $results = $masukModel->getBarangMasukByRange($dateRange['start'], $dateRange['end']);
            } elseif ($type === 'keluar') {
                $keluarModel = $this->model('BarangKeluar_model');
                $results = $keluarModel->getBarangKeluarByRange($dateRange['start'], $dateRange['end']);
            }
        }

        $data = [
            'title' => 'Laporan Inventaris CSR',
            'active_menu' => 'laporan',
            'type' => $type,
            'filter_type' => $filterType,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'status_stok' => $statusStok,
            'results' => $results
        ];

        $this->view('laporan/index', $data);
    }

    /**
     * Dedicated action for print views
     */
    public function print() {
        $type = isset($_GET['type']) ? Helper::sanitize($_GET['type']) : 'barang';
        $filterType = isset($_GET['filter_type']) ? Helper::sanitize($_GET['filter_type']) : 'bulan';
        
        $tanggal = isset($_GET['tanggal']) ? Helper::sanitize($_GET['tanggal']) : date('Y-m-d');
        $bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : intval(date('m'));
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : intval(date('Y'));
        
        $statusStok = isset($_GET['status_stok']) ? Helper::sanitize($_GET['status_stok']) : '';

        $results = [];
        $periodeStr = '';

        if ($type === 'barang') {
            $barangModel = $this->model('Barang_model');
            $allBarang = $barangModel->getStokStatus();
            
            if (!empty($statusStok)) {
                foreach ($allBarang as $b) {
                    if ($b['status_stok'] === $statusStok) {
                        $results[] = $b;
                    }
                }
                $periodeStr = 'Status Stok: ' . strtoupper($statusStok);
            } else {
                $results = $allBarang;
                $periodeStr = 'Semua Tingkat Stok';
            }
        } else {
            $dateRange = $this->getDateRange($filterType, $tanggal, $bulan, $tahun);
            
            if ($type === 'masuk') {
                $masukModel = $this->model('BarangMasuk_model');
                $results = $masukModel->getBarangMasukByRange($dateRange['start'], $dateRange['end']);
            } else {
                $keluarModel = $this->model('BarangKeluar_model');
                $results = $keluarModel->getBarangKeluarByRange($dateRange['start'], $dateRange['end']);
            }

            // Create printable date string
            if ($filterType === 'hari') {
                $periodeStr = 'Tanggal: ' . date('d F Y', strtotime($tanggal));
            } elseif ($filterType === 'bulan') {
                $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $periodeStr = 'Bulan: ' . $months[$bulan - 1] . ' ' . $tahun;
            } else {
                $periodeStr = 'Tahun: ' . $tahun;
            }
        }

        $data = [
            'title' => 'Cetak Laporan CSR',
            'no_layout' => true, // Disable sidebar and navbar headers
            'type' => $type,
            'periode_str' => $periodeStr,
            'results' => $results
        ];

        // Load specific print layouts
        if ($type === 'barang') {
            $this->view('laporan/print_barang', $data);
        } elseif ($type === 'masuk') {
            $this->view('laporan/print_masuk', $data);
        } else {
            $this->view('laporan/print_keluar', $data);
        }
    }

    /**
     * Helper to compute start and end dates based on interval filters
     */
    private function getDateRange($filterType, $tanggal, $bulan, $tahun) {
        $start = '';
        $end = '';
        
        if ($filterType === 'hari') {
            $start = $tanggal . ' 00:00:00';
            $end = $tanggal . ' 23:59:59';
        } elseif ($filterType === 'bulan') {
            // Pad month with zero
            $monthPad = str_pad($bulan, 2, '0', STR_PAD_LEFT);
            $start = $tahun . '-' . $monthPad . '-01 00:00:00';
            $end = date("Y-m-t", strtotime($start)) . ' 23:59:59';
        } else {
            // Yearly
            $start = $tahun . '-01-01 00:00:00';
            $end = $tahun . '-12-31 23:59:59';
        }
        
        return [
            'start' => $start,
            'end' => $end
        ];
    }
}
