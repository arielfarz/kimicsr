<?php

class Dashboard extends Controller {
    public function __construct() {
        // Enforce login for all dashboard activities
        Helper::requireLogin();
    }

    public function index() {
        $db = new Database();
        
        // 1. Fetch KPI metrics counts
        // Total Barang
        $db->query("SELECT COUNT(*) as count FROM barang");
        $totalBarang = $db->single()['count'];
        
        // Total Kategori
        $db->query("SELECT COUNT(*) as count FROM kategori_barang");
        $totalKategori = $db->single()['count'];
        
        // Total Barang Masuk (Sum of Quantity)
        $db->query("SELECT SUM(jumlah) as total FROM barang_masuk");
        $totalMasuk = $db->single()['total'] ?? 0;
        
        // Total Barang Keluar (Sum of Quantity)
        $db->query("SELECT SUM(jumlah) as total FROM barang_keluar");
        $totalKeluar = $db->single()['total'] ?? 0;
        
        // Total Users
        $db->query("SELECT COUNT(*) as count FROM users");
        $totalUsers = $db->single()['count'];
        
        // Items with Low Stock (stok <= stok_minimum AND stok > 0)
        $db->query("SELECT COUNT(*) as count FROM barang WHERE stok <= stok_minimum AND stok > 0");
        $stokMenipis = $db->single()['count'];

        // Items Out of Stock (stok = 0)
        $db->query("SELECT COUNT(*) as count FROM barang WHERE stok = 0");
        $stokHabis = $db->single()['count'];

        // 2. Fetch Chart Data (Monthly movements of current year)
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $chartMasuk = array_fill(0, 12, 0);
        $chartKeluar = array_fill(0, 12, 0);
        
        $currentYear = date('Y');
        
        // Incoming stock per month
        $db->query("SELECT MONTH(tanggal) as bulan, SUM(jumlah) as total 
                    FROM barang_masuk 
                    WHERE YEAR(tanggal) = :year 
                    GROUP BY MONTH(tanggal)");
        $db->bind(':year', $currentYear);
        $resMasuk = $db->resultSet();
        foreach ($resMasuk as $row) {
            $idx = intval($row['bulan']) - 1;
            if ($idx >= 0 && $idx < 12) {
                $chartMasuk[$idx] = intval($row['total']);
            }
        }
        
        // Outgoing stock per month
        $db->query("SELECT MONTH(tanggal) as bulan, SUM(jumlah) as total 
                    FROM barang_keluar 
                    WHERE YEAR(tanggal) = :year 
                    GROUP BY MONTH(tanggal)");
        $db->bind(':year', $currentYear);
        $resKeluar = $db->resultSet();
        foreach ($resKeluar as $row) {
            $idx = intval($row['bulan']) - 1;
            if ($idx >= 0 && $idx < 12) {
                $chartKeluar[$idx] = intval($row['total']);
            }
        }

        // 3. Fetch recent transactions for dashboard table
        $db->query("SELECT 'masuk' as tipe, nomor_transaksi, tanggal, kode_barang, jumlah 
                    FROM barang_masuk 
                    UNION ALL 
                    SELECT 'keluar' as tipe, nomor_transaksi, tanggal, kode_barang, jumlah 
                    FROM barang_keluar 
                    ORDER BY tanggal DESC, nomor_transaksi DESC 
                    LIMIT 5");
        $recentTransactions = $db->resultSet();
        // Fetch item names for recent transactions
        foreach ($recentTransactions as &$tx) {
            $db->query("SELECT nama_barang FROM barang WHERE kode_barang = :kode");
            $db->bind(':kode', $tx['kode_barang']);
            $tx['nama_barang'] = $db->single()['nama_barang'] ?? 'Barang Dihapus';
        }

        // Pack data
        $data = [
            'title' => 'Dashboard Utama',
            'active_menu' => 'dashboard',
            'stats' => [
                'total_barang' => $totalBarang,
                'total_kategori' => $totalKategori,
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'total_users' => $totalUsers,
                'stok_menipis' => $stokMenipis,
                'stok_habis' => $stokHabis
            ],
            'chart_labels' => $months,
            'chart_masuk' => $chartMasuk,
            'chart_keluar' => $chartKeluar,
            'recent_tx' => $recentTransactions
        ];

        $this->view('dashboard/index', $data);
    }

    /**
     * Fallback method for Page Not Found (404)
     */
    public function notFound() {
        $data = [
            'title' => 'Halaman Tidak Ditemukan',
            'active_menu' => ''
        ];
        $this->view('dashboard/404', $data);
    }
}
