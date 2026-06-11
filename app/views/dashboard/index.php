<?php
$role = $_SESSION['user_role'];
$fullname = $_SESSION['user_fullname'];
?>

<!-- Header Section: Personalized welcome message based on role -->
<div class="row mb-4 no-print">
    <div class="col-md-12 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Sistem Inventaris CSR</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">Dashboard</h3>
            <p class="text-muted fs-7 mb-0">
                Selamat datang kembali, <strong><?= $fullname; ?></strong>. Anda masuk sebagai 
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 ms-1 text-uppercase" style="font-size: 0.7rem; font-weight: 700;">
                    <?php 
                        if ($role === 'admin') echo 'Administrator';
                        elseif ($role === 'petugas') echo 'Petugas Gudang / Inventaris';
                        elseif ($role === 'pimpinan') echo 'Pimpinan / Owner';
                    ?>
                </span>.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Active indicator -->
            <span class="status-dot status-dot-success"><span class="status-dot-pulse"></span></span>
            <small class="text-muted fw-semibold">Sistem Aktif & Terkoneksi</small>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 1. QUICK ACTION PANELS (Tailored per role) -->
<!-- ========================================================================= -->
<div class="row g-4 mb-4 no-print animate__animated animate__fadeIn">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="p-2 rounded bg-primary-subtle text-primary" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-0">Aksi Cepat Menu Pintasan</h6>
                </div>
                
                <div class="d-flex flex-wrap gap-3">
                    <?php if ($role === 'admin'): ?>
                        <!-- Admin Aksi Cepat -->
                        <a href="<?= BASEURL; ?>/user" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-user-plus"></i> Kelola & Tambah User
                        </a>
                        <a href="<?= BASEURL; ?>/barang/create" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-box-open"></i> Tambah Barang CSR Baru
                        </a>
                        <a href="<?= BASEURL; ?>/kategori" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-folder-plus"></i> Kelola Kategori
                        </a>
                        <a href="<?= BASEURL; ?>/stok" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-warehouse"></i> Monitor Kesehatan Stok
                        </a>
                    <?php elseif ($role === 'petugas'): ?>
                        <!-- Petugas Aksi Cepat -->
                        <a href="<?= BASEURL; ?>/barangmasuk" class="btn btn-outline-success btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-arrow-down-long"></i> Catat Transaksi Barang Masuk
                        </a>
                        <a href="<?= BASEURL; ?>/barangkeluar" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-arrow-up-long"></i> Catat Transaksi Barang Keluar
                        </a>
                        <a href="<?= BASEURL; ?>/barang" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-boxes-stacked"></i> Katalog Barang CSR
                        </a>
                        <a href="<?= BASEURL; ?>/stok" class="btn btn-outline-warning btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-circle-exclamation"></i> Cek Stok Menipis & Habis
                        </a>
                    <?php elseif ($role === 'pimpinan'): ?>
                        <!-- Pimpinan Aksi Cepat -->
                        <a href="<?= BASEURL; ?>/laporan?type=barang" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-file-pdf"></i> Laporan Stok Persediaan
                        </a>
                        <a href="<?= BASEURL; ?>/laporan?type=masuk" class="btn btn-outline-success btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-file-invoice"></i> Laporan Barang Masuk
                        </a>
                        <a href="<?= BASEURL; ?>/laporan?type=keluar" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2 px-3 py-2 border rounded-3" style="transition: var(--transition);">
                            <i class="fa-solid fa-file-invoice-dollar"></i> Laporan Barang Keluar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 2. KPI CARDS GRID (Contextual sizes and visibility) -->
<!-- ========================================================================= -->
<div class="row g-4 mb-4">
    <!-- Admin & Pimpinan view Total Barang, Petugas view Barang Monitor -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat card-stat-primary h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">TOTAL BARANG CSR</span>
                    <div class="card-stat-icon">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1 counter-value" data-target="<?= $stats['total_barang']; ?>">0</h3>
                <small class="text-secondary fs-8">Item terdaftar aktif</small>
            </div>
        </div>
    </div>
    
    <!-- Kategori Barang -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat card-stat-info h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">TOTAL KATEGORI</span>
                    <div class="card-stat-icon">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1 counter-value" data-target="<?= $stats['total_kategori']; ?>">0</h3>
                <small class="text-secondary fs-8">Klasifikasi CSR</small>
            </div>
        </div>
    </div>

    <!-- Barang Masuk -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat card-stat-success h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">TOTAL UNIT MASUK</span>
                    <div class="card-stat-icon text-success bg-success-subtle">
                        <i class="fa-solid fa-circle-arrow-down"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1 counter-value" data-target="<?= $stats['total_masuk']; ?>">0</h3>
                <small class="text-secondary fs-8">Unit terdaftar masuk</small>
            </div>
        </div>
    </div>

    <!-- Barang Keluar -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat card-stat-danger h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">TOTAL UNIT KELUAR</span>
                    <div class="card-stat-icon text-danger bg-danger-subtle">
                        <i class="fa-solid fa-circle-arrow-up"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1 counter-value" data-target="<?= $stats['total_keluar']; ?>">0</h3>
                <small class="text-secondary fs-8">Unit CSR tersalurkan</small>
            </div>
        </div>
    </div>
</div>

<!-- Extra Status Cards (Warning Alerting Area) -->
<div class="row g-4 mb-4">
    <!-- Stok Menipis Warning Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card card-stat card-stat-warning h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">STOK MENIPIS</span>
                    <div class="card-stat-icon text-warning bg-warning-subtle">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-warning mb-1 counter-value" data-target="<?= $stats['stok_menipis']; ?>">0</h3>
                <small class="text-secondary fs-8">Mencapai batas minimum</small>
            </div>
        </div>
    </div>

    <!-- Stok Habis Danger Card -->
    <div class="col-md-6 col-xl-4">
        <div class="card card-stat card-stat-danger h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">STOK HABIS (0)</span>
                    <div class="card-stat-icon text-danger bg-danger-subtle">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-danger mb-1 counter-value" data-target="<?= $stats['stok_habis']; ?>">0</h3>
                <small class="text-secondary fs-8">Barang bernilai 0 unit</small>
            </div>
        </div>
    </div>

    <!-- Total User (Visible to Admin only) / Health Score (Visible to Officer & Owner) -->
    <?php if ($role === 'admin'): ?>
    <div class="col-md-12 col-xl-4">
        <div class="card card-stat card-stat-primary h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">TOTAL AKUN USER</span>
                    <div class="card-stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1 counter-value" data-target="<?= $stats['total_users']; ?>">0</h3>
                <small class="text-secondary fs-8">Pengguna terdaftar sistem</small>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="col-md-12 col-xl-4">
        <div class="card card-stat card-stat-success h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary fs-8 fw-semibold text-uppercase tracking-wider">KESEHATAN STOK GUDANG</span>
                    <div class="card-stat-icon text-success bg-success-subtle">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1">
                    <?php 
                    $totalItems = $stats['total_barang'];
                    $unhealthy = $stats['stok_menipis'] + $stats['stok_habis'];
                    if ($totalItems > 0) {
                        $healthScore = round((($totalItems - $unhealthy) / $totalItems) * 100);
                        echo $healthScore . '%';
                    } else {
                        echo '100%';
                    }
                    ?>
                </h3>
                <small class="text-secondary fs-8">Item berstatus aman terhadap limit</small>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- 3. DETAILED VIEW: GRAPH AND RECENT LOGS -->
<!-- ========================================================================= -->
<div class="row g-4 mb-4">
    <!-- Chart Section (All roles benefit from graphical reports) -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-chart-area text-primary me-2"></i>
                    Grafik Arus Barang Masuk & Keluar per Bulan (Tahun <?= date('Y'); ?>)
                </h6>
                <div class="btn-group btn-group-sm no-print" role="group" aria-label="Tipe Grafik">
                    <button type="button" class="btn btn-primary px-3 py-1 btn-chart-type active" data-type="line" id="btn-chart-line">
                        <i class="fa-solid fa-chart-line me-1"></i> Line
                    </button>
                    <button type="button" class="btn btn-outline-primary px-3 py-1 btn-chart-type" data-type="bar" id="btn-chart-bar">
                        <i class="fa-solid fa-chart-bar me-1"></i> Bar
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 330px; position: relative;">
                    <canvas id="stockMovementChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity Section -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-list-check text-primary me-2"></i>
                    Transaksi Terbaru
                </h6>
                <?php if ($role === 'admin' || $role === 'petugas'): ?>
                <span class="badge bg-light text-dark border no-print">Terakhir</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($recent_tx)): ?>
                        <div class="text-center py-5 px-3">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-3 mx-auto d-block" style="opacity: 0.5;">
                                <rect x="3" y="3" width="18" height="18" rx="3" stroke="#64748b" stroke-width="1.5" stroke-linejoin="round"/>
                                <path d="M7 7H17" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M7 12H13" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M7 17H11" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <p class="mb-1 fs-8 fw-semibold text-dark">Belum Ada Transaksi</p>
                            <span class="text-secondary fs-8 d-block">Log barang masuk/keluar terbaru akan muncul di sini.</span>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_tx as $tx): ?>
                            <div class="list-group-item p-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center" style="max-width: 75%;">
                                    <div class="me-3">
                                        <?php if ($tx['tipe'] === 'masuk'): ?>
                                            <span class="badge bg-success bg-success-subtle p-2 rounded-circle" title="Masuk">
                                                <i class="fa-solid fa-arrow-down-long"></i>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-danger-subtle p-2 rounded-circle" title="Keluar">
                                                <i class="fa-solid fa-arrow-up-long"></i>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-truncate">
                                        <h6 class="fw-semibold text-dark mb-0 fs-8 text-truncate" title="<?= $tx['nama_barang']; ?>"><?= $tx['nama_barang']; ?></h6>
                                        <small class="text-secondary fs-8 d-block text-truncate"><?= $tx['nomor_transaksi']; ?> | <?= date('d M', strtotime($tx['tanggal'])); ?></small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold fs-7 <?= $tx['tipe'] === 'masuk' ? 'text-success' : 'text-danger'; ?>">
                                        <?= $tx['tipe'] === 'masuk' ? '+' : '-'; ?><?= $tx['jumlah']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($recent_tx) && ($role === 'admin' || $role === 'pimpinan')): ?>
            <div class="card-footer bg-white border-top-0 text-center py-3 no-print">
                <a href="<?= BASEURL; ?>/laporan" class="fs-8 text-primary fw-semibold text-decoration-none">
                    Lihat Laporan Transaksi Lengkap <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Output Data sets to HTML for public/js/main.js to grab -->
<script>
    const chartLabels = <?= json_encode($chart_labels); ?>;
    const chartMasuk = <?= json_encode($chart_masuk); ?>;
    const chartKeluar = <?= json_encode($chart_keluar); ?>;
</script>
