<?php

class Barang extends Controller {
    public function __construct() {
        // Only Admin and Petugas can access items catalog
        Helper::requireRole(['admin', 'petugas']);
    }

    /**
     * Display catalog of items
     */
    public function index() {
        $barangModel = $this->model('Barang_model');
        $barang = $barangModel->getAllBarang();

        $data = [
            'title' => 'Data Barang Inventaris CSR',
            'active_menu' => 'barang',
            'barang' => $barang
        ];

        $this->view('barang/index', $data);
    }

    /**
     * Create product item record (Admin only)
     */
    public function create() {
        // Enforce admin-only access
        Helper::requireRole(['admin']);

        $barangModel = $this->model('Barang_model');
        $kategoriModel = $this->model('Kategori_model');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            // Auto-generate code
            $kode_barang = $barangModel->generateKodeBarang();

            $data = [
                'kode_barang' => $kode_barang,
                'nama_barang' => Helper::sanitize($_POST['nama_barang']),
                'id_kategori' => intval($_POST['id_kategori']),
                'satuan' => Helper::sanitize($_POST['satuan']),
                'stok' => intval($_POST['stok'] ?? 0),
                'stok_minimum' => intval($_POST['stok_minimum'] ?? 0),
                'lokasi' => Helper::sanitize($_POST['lokasi']),
                'keterangan' => Helper::sanitize($_POST['keterangan']),
                'foto' => null
            ];

            // Validations
            if (empty($data['nama_barang']) || empty($data['id_kategori']) || empty($data['satuan']) || empty($data['lokasi'])) {
                Helper::setFlash('error', 'Gagal', 'Kolom Nama, Kategori, Satuan, dan Lokasi wajib diisi.');
                Helper::redirect('barang/create');
            }

            // Handle Image Upload
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['foto'];
                $fileName = $file['name'];
                $fileTmp = $file['tmp_name'];
                $fileSize = $file['size'];
                $fileError = $file['error'];

                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png'];

                if (in_array($fileExt, $allowed)) {
                    if ($fileError === 0) {
                        if ($fileSize <= 2097152) { // 2MB Limit
                            $newFileName = uniqid('IMG-', true) . '.' . $fileExt;
                            $destination = dirname(__DIR__, 2) . '/public/uploads/' . $newFileName;
                            if (move_uploaded_file($fileTmp, $destination)) {
                                $data['foto'] = $newFileName;
                            } else {
                                Helper::setFlash('warning', 'Peringatan', 'Gagal mengunggah foto, tetapi data barang disimpan.');
                            }
                        } else {
                            Helper::setFlash('error', 'Gagal', 'Ukuran foto terlalu besar. Maksimal 2MB.');
                            Helper::redirect('barang/create');
                        }
                    } else {
                        Helper::setFlash('error', 'Gagal', 'Terjadi kesalahan sistem saat mengunggah foto.');
                        Helper::redirect('barang/create');
                    }
                } else {
                    Helper::setFlash('error', 'Gagal', 'Tipe file foto tidak valid. Hanya JPG, JPEG, dan PNG.');
                    Helper::redirect('barang/create');
                }
            }

            if ($barangModel->addBarang($data)) {
                Helper::setFlash('success', 'Berhasil', 'Barang baru ' . $kode_barang . ' berhasil ditambahkan.');
                Helper::redirect('barang');
            } else {
                // Cleanup uploaded image if database insert fails
                if ($data['foto']) {
                    @unlink(dirname(__DIR__, 2) . '/public/uploads/' . $data['foto']);
                }
                Helper::setFlash('error', 'Gagal', 'Gagal menyimpan data barang ke database.');
                Helper::redirect('barang/create');
            }

        } else {
            // GET request: show creation form
            $kategori = $kategoriModel->getAllKategori();
            
            $data = [
                'title' => 'Tambah Barang CSR Baru',
                'active_menu' => 'barang',
                'kategori' => $kategori,
                'next_code' => $barangModel->generateKodeBarang()
            ];

            $this->view('barang/create', $data);
        }
    }

    /**
     * Edit product item record (Admin only)
     */
    public function edit($kode) {
        // Enforce admin-only access
        Helper::requireRole(['admin']);

        $barangModel = $this->model('Barang_model');
        $kategoriModel = $this->model('Kategori_model');
        
        $barang = $barangModel->getBarangByKode($kode);
        if (!$barang) {
            Helper::setFlash('error', 'Gagal', 'Barang tidak ditemukan.');
            Helper::redirect('barang');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Helper::validateCsrf();

            $data = [
                'kode_barang' => $kode,
                'nama_barang' => Helper::sanitize($_POST['nama_barang']),
                'id_kategori' => intval($_POST['id_kategori']),
                'satuan' => Helper::sanitize($_POST['satuan']),
                'stok' => intval($_POST['stok'] ?? 0),
                'stok_minimum' => intval($_POST['stok_minimum'] ?? 0),
                'lokasi' => Helper::sanitize($_POST['lokasi']),
                'keterangan' => Helper::sanitize($_POST['keterangan']),
                'foto' => $barang['foto'] // Keep current foto filename as fallback
            ];

            // Validations
            if (empty($data['nama_barang']) || empty($data['id_kategori']) || empty($data['satuan']) || empty($data['lokasi'])) {
                Helper::setFlash('error', 'Gagal', 'Kolom Nama, Kategori, Satuan, dan Lokasi wajib diisi.');
                Helper::redirect('barang/edit/' . $kode);
            }

            // Handle Image Upload Replacement
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['foto'];
                $fileName = $file['name'];
                $fileTmp = $file['tmp_name'];
                $fileSize = $file['size'];
                $fileError = $file['error'];

                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png'];

                if (in_array($fileExt, $allowed)) {
                    if ($fileError === 0) {
                        if ($fileSize <= 2097152) { // 2MB Limit
                            $newFileName = uniqid('IMG-', true) . '.' . $fileExt;
                            $destination = dirname(__DIR__, 2) . '/public/uploads/' . $newFileName;
                            
                            if (move_uploaded_file($fileTmp, $destination)) {
                                // Delete old image file from disk
                                if (!empty($barang['foto'])) {
                                    @unlink(dirname(__DIR__, 2) . '/public/uploads/' . $barang['foto']);
                                }
                                $data['foto'] = $newFileName;
                            } else {
                                Helper::setFlash('warning', 'Peringatan', 'Gagal mengganti foto.');
                            }
                        } else {
                            Helper::setFlash('error', 'Gagal', 'Ukuran foto terlalu besar. Maksimal 2MB.');
                            Helper::redirect('barang/edit/' . $kode);
                        }
                    } else {
                        Helper::setFlash('error', 'Gagal', 'Terjadi kesalahan sistem saat mengunggah foto.');
                        Helper::redirect('barang/edit/' . $kode);
                    }
                } else {
                    Helper::setFlash('error', 'Gagal', 'Tipe file foto tidak valid. Hanya JPG, JPEG, dan PNG.');
                    Helper::redirect('barang/edit/' . $kode);
                }
            }

            if ($barangModel->editBarang($data)) {
                Helper::setFlash('success', 'Berhasil', 'Data barang ' . $kode . ' berhasil diperbarui.');
                Helper::redirect('barang');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal memperbarui data barang.');
                Helper::redirect('barang/edit/' . $kode);
            }

        } else {
            // GET request: show editing form
            $kategori = $kategoriModel->getAllKategori();
            
            $data = [
                'title' => 'Edit Barang CSR - ' . $kode,
                'active_menu' => 'barang',
                'barang' => $barang,
                'kategori' => $kategori
            ];

            $this->view('barang/edit', $data);
        }
    }

    /**
     * Delete product item record (Admin only)
     */
    public function delete($kode) {
        // Enforce admin-only access
        Helper::requireRole(['admin']);

        $barangModel = $this->model('Barang_model');
        
        try {
            if ($barangModel->deleteBarang($kode)) {
                Helper::setFlash('success', 'Berhasil', 'Barang berhasil dihapus.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Gagal menghapus barang.');
            }
        } catch (PDOException $e) {
            // Catch integrity constraint violations
            if ($e->getCode() == '23000') {
                Helper::setFlash('error', 'Gagal Menghapus', 'Barang tidak dapat dihapus karena telah tercatat dalam riwayat transaksi masuk/keluar.');
            } else {
                Helper::setFlash('error', 'Gagal', 'Kesalahan Database: ' . $e->getMessage());
            }
        }

        Helper::redirect('barang');
    }
}
