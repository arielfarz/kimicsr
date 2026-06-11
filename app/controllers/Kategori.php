<?php

class Kategori extends Controller {
    public function __construct() {
        // Only Admins can manage categories
        Helper::requireRole(['admin']);
    }

    /**
     * Display categories list
     */
    public function index() {
        $kategoriModel = $this->model('Kategori_model');
        
        // Handle search keyword if provided
        if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
            $keyword = Helper::sanitize($_GET['search']);
            $kategori = $kategoriModel->searchKategori($keyword);
        } else {
            $kategori = $kategoriModel->getAllKategori();
        }

        $data = [
            'title' => 'Kelola Kategori Barang',
            'active_menu' => 'kategori',
            'kategori' => $kategori,
            'search_keyword' => isset($_GET['search']) ? Helper::sanitize($_GET['search']) : ''
        ];

        $this->view('kategori/index', $data);
    }

    /**
     * Create new category (POST only)
     */
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            $data = [
                'nama_kategori' => Helper::sanitize($_POST['nama_kategori']),
                'deskripsi' => Helper::sanitize($_POST['deskripsi'])
            ];

            if (empty($data['nama_kategori'])) {
                Helper::setFlash('error', 'Gagal', 'Nama kategori wajib diisi.');
                Helper::redirect('kategori');
            }

            $kategoriModel = $this->model('Kategori_model');
            if ($kategoriModel->addKategori($data)) {
                Helper::setFlash('success', 'Berhasil', 'Kategori baru berhasil ditambahkan.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal menambahkan kategori.');
            }
            Helper::redirect('kategori');
        } else {
            Helper::redirect('kategori');
        }
    }

    /**
     * Retrieve category detail as JSON for editing forms
     */
    public function getJson($id) {
        $kategoriModel = $this->model('Kategori_model');
        $cat = $kategoriModel->getKategoriById($id);
        
        if ($cat) {
            header('Content-Type: application/json');
            echo json_encode($cat);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Kategori tidak ditemukan']);
        }
        exit;
    }

    /**
     * Update category record (POST only)
     */
    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            $data = [
                'id_kategori' => intval($_POST['id_kategori']),
                'nama_kategori' => Helper::sanitize($_POST['nama_kategori']),
                'deskripsi' => Helper::sanitize($_POST['deskripsi'])
            ];

            if (empty($data['id_kategori']) || empty($data['nama_kategori'])) {
                Helper::setFlash('error', 'Gagal', 'Nama kategori dan ID wajib diisi.');
                Helper::redirect('kategori');
            }

            $kategoriModel = $this->model('Kategori_model');
            if ($kategoriModel->editKategori($data)) {
                Helper::setFlash('success', 'Berhasil', 'Kategori berhasil diperbarui.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal memperbarui kategori.');
            }
            Helper::redirect('kategori');
        } else {
            Helper::redirect('kategori');
        }
    }

    /**
     * Delete category record
     * Handles foreign key constraint exceptions (PDO Exception 23000)
     */
    public function delete($id) {
        $kategoriModel = $this->model('Kategori_model');
        
        try {
            if ($kategoriModel->deleteKategori($id)) {
                Helper::setFlash('success', 'Berhasil', 'Kategori berhasil dihapus.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal menghapus kategori.');
            }
        } catch (PDOException $e) {
            // Check for integrity constraint violation (e.g. category contains active items)
            if ($e->getCode() == '23000') {
                Helper::setFlash('error', 'Gagal Menghapus', 'Kategori tidak dapat dihapus karena masih digunakan oleh beberapa barang.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Kesalahan Database: ' . $e->getMessage());
            }
        }
        
        Helper::redirect('kategori');
    }
}
