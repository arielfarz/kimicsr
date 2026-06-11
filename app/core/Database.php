<?php

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;

    private $dbh;
    private $stmt;

    public function __construct() {
        // Set DSN without database name first to verify/create it if not exists
        $dsn = 'mysql:host=' . $this->host;
        $options = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        try {
            // Establish host connection
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
            
            // Create database if not exists
            $this->dbh->exec("CREATE DATABASE IF NOT EXISTS `$this->dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            // Reconnect with database name included
            $dsn_db = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;
            $this->dbh = new PDO($dsn_db, $this->user, $this->pass, $options);
            
            // Verify tables exist, if not run SQL schema and seed data
            $this->autoInstall();
            
        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    private function autoInstall() {
        $shouldSeed = false;
        
        // Check if users table exists
        try {
            $this->dbh->query("SELECT 1 FROM users LIMIT 1");
        } catch (Exception $e) {
            // Table doesn't exist, let's load and run SQL schema
            $sqlFile = dirname(__DIR__, 2) . '/db/db_inventaris_bii.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                $this->dbh->exec($sql);
                $shouldSeed = true;
            } else {
                die("SQL schema file not found at: " . $sqlFile);
            }
        }

        // Check if users table is empty to perform seeding
        if (!$shouldSeed) {
            $checkUsers = $this->dbh->query("SELECT COUNT(*) as count FROM users")->fetch();
            if ($checkUsers['count'] == 0) {
                $shouldSeed = true;
            }
        }

        if ($shouldSeed) {
            // Seed Users
            $users = [
                [
                    'username' => 'admin',
                    'password' => password_hash('admin123', PASSWORD_DEFAULT),
                    'nama_lengkap' => 'Administrator Utama',
                    'role' => 'admin'
                ],
                [
                    'username' => 'petugas',
                    'password' => password_hash('petugas123', PASSWORD_DEFAULT),
                    'nama_lengkap' => 'Petugas Gudang',
                    'role' => 'petugas'
                ],
                [
                    'username' => 'pimpinan',
                    'password' => password_hash('pimpinan123', PASSWORD_DEFAULT),
                    'nama_lengkap' => 'Pimpinan Perusahaan',
                    'role' => 'pimpinan'
                ]
            ];

            $insertStmt = $this->dbh->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (:username, :password, :nama_lengkap, :role)");
            foreach ($users as $u) {
                $insertStmt->execute($u);
            }
            
            // Seed Categories if empty
            $checkKategori = $this->dbh->query("SELECT COUNT(*) as count FROM kategori_barang")->fetch();
            if ($checkKategori['count'] == 0) {
                $categories = [
                    ['Perlengkapan Kegiatan', 'Perlengkapan operasional untuk menunjang pelaksanaan kegiatan di lapangan.'],
                    ['Alat Kerja', 'Peralatan dan perkakas kerja untuk kegiatan konstruksi dan operasional.'],
                    ['Alat Pelindung Diri (APD)', 'Peralatan keselamatan kerja wajib untuk melindungi personel di area kerja.'],
                    ['Material Pembangunan', 'Bahan bangunan dan material fisik untuk kegiatan konstruksi.'],
                    ['Barang Bantuan CSR', 'Barang bantuan sosial dan pemberdayaan masyarakat dalam rangka program CSR.']
                ];
                $catStmt = $this->dbh->prepare("INSERT INTO kategori_barang (nama_kategori, deskripsi) VALUES (?, ?)");
                foreach ($categories as $cat) {
                    $catStmt->execute($cat);
                }
                
                // Get Kategori IDs
                $kegiatanId = $this->dbh->query("SELECT id_kategori FROM kategori_barang WHERE nama_kategori = 'Perlengkapan Kegiatan'")->fetch()['id_kategori'];
                $kerjaId = $this->dbh->query("SELECT id_kategori FROM kategori_barang WHERE nama_kategori = 'Alat Kerja'")->fetch()['id_kategori'];
                $apdId = $this->dbh->query("SELECT id_kategori FROM kategori_barang WHERE nama_kategori = 'Alat Pelindung Diri (APD)'")->fetch()['id_kategori'];
                $materialId = $this->dbh->query("SELECT id_kategori FROM kategori_barang WHERE nama_kategori = 'Material Pembangunan'")->fetch()['id_kategori'];
                $csrId = $this->dbh->query("SELECT id_kategori FROM kategori_barang WHERE nama_kategori = 'Barang Bantuan CSR'")->fetch()['id_kategori'];
                
                // Seed Barang if empty
                $checkBarang = $this->dbh->query("SELECT COUNT(*) as count FROM barang")->fetch();
                if ($checkBarang['count'] == 0) {
                    $items = [
                        // APD
                        ['BRG-0001', 'Helm Keselamatan (Safety Helmet)', $apdId, 'Pcs', 40, 10, 'Rak C-1', 'Helm pelindung untuk pekerja konstruksi di lapangan.'],
                        ['BRG-0002', 'Sepatu Boot Safety', $apdId, 'Pasang', 35, 8, 'Rak C-2', 'Sepatu boot dengan pelindung jari kaki baja untuk proyek konstruksi.'],
                        ['BRG-0003', 'Rompi Reflektif', $apdId, 'Pcs', 50, 12, 'Rak C-3', 'Rompi dengan visibilitas tinggi untuk keselamatan kerja.'],
                        // Alat Kerja
                        ['BRG-0004', 'Mesin Las Listrik', $kerjaId, 'Unit', 5, 2, 'Rak D-1', 'Mesin las portabel untuk pengerjaan struktur besi.'],
                        ['BRG-0005', 'Genset Portabel 3000W', $kerjaId, 'Unit', 3, 1, 'Area D-2', 'Generator listrik cadangan untuk operasional proyek luar ruangan.'],
                        ['BRG-0006', 'Mesin Bor Tangan', $kerjaId, 'Unit', 8, 2, 'Rak D-3', 'Mesin bor beton dan besi dengan daya listrik.'],
                        // Material Pembangunan
                        ['BRG-0007', 'Semen Portland 50kg', $materialId, 'Sak', 120, 20, 'Area E-1', 'Semen berkualitas tinggi untuk cor beton dan plasteran.'],
                        ['BRG-0008', 'Besi Beton Ulir 12mm', $materialId, 'Batang', 80, 15, 'Area E-2', 'Besi beton struktural untuk penulangan kolom dan balok.'],
                        ['BRG-0009', 'Pasir Beton', $materialId, 'M3', 15, 5, 'Area E-3', 'Pasir kasar berkualitas tinggi khusus untuk pengecoran.'],
                        // Perlengkapan Kegiatan
                        ['BRG-0010', 'Tenda Lipat CSR 3x3m', $kegiatanId, 'Unit', 10, 2, 'Gudang F-1', 'Tenda portabel untuk kegiatan penyuluhan dan pasar murah CSR.'],
                        ['BRG-0011', 'Sound System Portable', $kegiatanId, 'Set', 4, 1, 'Gudang F-3', 'Speaker aktif nirkabel dengan mikrofon untuk acara sosial.'],
                        // Barang Bantuan CSR
                        ['BRG-0012', 'Paket Sembako Rakyat', $csrId, 'Paket', 200, 30, 'Area G-1', 'Paket sembako (beras, minyak, gula, sarden) untuk warga pra-sejahtera.'],
                        ['BRG-0013', 'Paket Alat Tulis Sekolah', $csrId, 'Paket', 150, 25, 'Rak G-2', 'Bantuan pendidikan berupa buku tulis, pena, pensil, dan tas sekolah.'],
                        ['BRG-0014', 'Bibit Pohon Mangrove', $csrId, 'Batang', 500, 50, 'Area G-3', 'Bibit tanaman bakau untuk program CSR penghijauan pesisir Siak.']
                    ];
                    $itemStmt = $this->dbh->prepare("INSERT INTO barang (kode_barang, nama_barang, id_kategori, satuan, stok, stok_minimum, lokasi, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    foreach ($items as $item) {
                        $itemStmt->execute($item);
                    }
                }
            }
        }
    }

    public function query($sql) {
        $this->stmt = $this->dbh->prepare($sql);
    }

    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute() {
        return $this->stmt->execute();
    }

    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }

    public function rowCount() {
        return $this->stmt->rowCount();
    }

    public function lastInsertId() {
        return $this->dbh->lastInsertId();
    }

    public function beginTransaction() {
        return $this->dbh->beginTransaction();
    }

    public function commit() {
        return $this->dbh->commit();
    }

    public function rollBack() {
        return $this->dbh->rollBack();
    }
}
