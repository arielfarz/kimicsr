<?php

class Stok extends Controller {
    public function __construct() {
        // Admins and Petugas have access to monitoring
        Helper::requireRole(['admin', 'petugas']);
    }

    /**
     * Display current stock status list
     * Supports status filters (?status=habis / ?status=menipis / ?status=aman)
     */
    public function index() {
        $barangModel = $this->model('Barang_model');
        $allStock = $barangModel->getStokStatus();
        
        $filter = isset($_GET['status']) ? Helper::sanitize($_GET['status']) : '';
        
        // Filter elements locally if filter parameter is set
        if (in_array($filter, ['habis', 'menipis', 'aman'])) {
            $filtered = [];
            foreach ($allStock as $item) {
                if ($item['status_stok'] === $filter) {
                    $filtered[] = $item;
                }
            }
            $stockData = $filtered;
        } else {
            $stockData = $allStock;
        }

        // Summary counts for filter pill selectors
        $counts = [
            'total' => count($allStock),
            'habis' => 0,
            'menipis' => 0,
            'aman' => 0
        ];
        
        foreach ($allStock as $item) {
            $counts[$item['status_stok']]++;
        }

        $data = [
            'title' => 'Monitoring Stok Barang',
            'active_menu' => 'stok',
            'stock_data' => $stockData,
            'filter' => $filter,
            'counts' => $counts
        ];

        $this->view('stok/index', $data);
    }
}
