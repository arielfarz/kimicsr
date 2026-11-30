<?php
$role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
$fullname = isset($_SESSION['user_fullname']) ? $_SESSION['user_fullname'] : 'Pengguna';
$active_menu = isset($active_menu) ? $active_menu : '';
?>

<div id="sidebar">
    <div class="sidebar-brand py-3 px-3 border-bottom border-secondary border-opacity-25">
        <a href="<?= BASEURL; ?>/dashboard" class="d-flex align-items-center text-decoration-none">
            <div class="bg-white rounded-circle p-1 d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px; margin-right: 12px;">
                <img src="<?= BASEURL; ?>/img/logo_icon.png" alt="Logo BIIP" style="max-height: 100%; max-width: 100%; object-fit: contain;">
            </div>
            <div class="brand-text">
                <span class="logo-text-main fw-bold text-white" style="font-size: 1.1rem; display: block; line-height: 1.2; letter-spacing: 0.5px;">PT BIIP</span>
                <span class="logo-text-sub text-white-50" style="font-size: 0.72rem; letter-spacing: 1px; font-weight: 500;">CSR INVENTORY</span>
            </div>
        </a>
    </div>
    
    <div class="sidebar-menu">
        <span class="menu-label">Menu Utama</span>
        
        <a href="<?= BASEURL; ?>/dashboard" class="nav-link <?= ($active_menu === 'dashboard') ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <?php if ($role === 'admin'): ?>
        <a href="<?= BASEURL; ?>/user" class="nav-link <?= ($active_menu === 'user') ? 'active' : ''; ?>">
            <i class="fa-solid fa-users-gear"></i>
            <span>Kelola User</span>
        </a>
        
        <a href="<?= BASEURL; ?>/kategori" class="nav-link <?= ($active_menu === 'kategori') ? 'active' : ''; ?>">
            <i class="fa-solid fa-tags"></i>
            <span>Kategori Barang</span>
        </a>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'petugas'): ?>
        <a href="<?= BASEURL; ?>/barang" class="nav-link <?= ($active_menu === 'barang') ? 'active' : ''; ?>">
            <i class="fa-solid fa-box"></i>
            <span>Data Barang</span>
        </a>
        
        <span class="menu-label mt-4">Transaksi Stok</span>
        
        <a href="<?= BASEURL; ?>/barangmasuk" class="nav-link <?= ($active_menu === 'barang_masuk') ? 'active' : ''; ?>">
            <i class="fa-solid fa-circle-arrow-down"></i>
            <span>Barang Masuk</span>
        </a>
        
        <a href="<?= BASEURL; ?>/barangkeluar" class="nav-link <?= ($active_menu === 'barang_keluar') ? 'active' : ''; ?>">
            <i class="fa-solid fa-circle-arrow-up"></i>
            <span>Barang Keluar</span>
        </a>

        <span class="menu-label mt-4">Monitoring</span>
        
        <a href="<?= BASEURL; ?>/stok" class="nav-link <?= ($active_menu === 'stok') ? 'active' : ''; ?>">
            <i class="fa-solid fa-warehouse"></i>
            <span>Stok Barang</span>
        </a>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'pimpinan'): ?>
        <span class="menu-label mt-4">Laporan</span>
        
        <a href="<?= BASEURL; ?>/laporan" class="nav-link <?= ($active_menu === 'laporan') ? 'active' : ''; ?>">
            <i class="fa-solid fa-file-invoice"></i>
            <span>Laporan Inventaris CSR</span>
        </a>
        <?php endif; ?>
    </div>
    
    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <small class="d-block text-muted">Masuk sebagai:</small>
                <span class="badge bg-light text-body border mt-1" style="font-size: 0.75rem; font-weight: 600;"><?= ucfirst($role); ?></span>
            </div>
            <a href="<?= BASEURL; ?>/auth/logout" class="text-danger" title="Keluar dari Aplikasi" style="transition: var(--transition);">
                <i class="fa-solid fa-power-off fs-5"></i>
            </a>
        </div>
    </div>
</div>

<!-- Main Content Wrapper -->
<div id="content-wrapper">
    <!-- Top Loading Bar -->
    <div id="top-loading-bar" class="no-print"></div>
    <!-- Top Navbar -->
    <div class="top-navbar no-print">
        <button class="btn btn-link text-body p-0 me-3" id="sidebarCollapse">
            <i class="fa-solid fa-bars fs-4"></i>
        </button>
        
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-link text-body p-0 border-0" id="theme-toggle" title="Ubah Tema" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background-color: var(--light); transition: var(--transition);">
                <i class="fa-solid fa-moon fs-5"></i>
            </button>
            
            <div class="dropdown">
                <div class="navbar-user dropdown-toggle" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar">
                        <?= strtoupper(substr($fullname, 0, 1)); ?>
                    </div>
                    <div class="d-none d-md-block">
                        <span class="fw-semibold d-block lh-1 text-body"><?= $fullname; ?></span>
                        <small class="text-muted fs-7"><?= ucfirst($role); ?></small>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border mt-2" aria-labelledby="userMenu">
                    <li><h6 class="dropdown-header">Profil Anda</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger d-flex align-items-center" href="<?= BASEURL; ?>/auth/logout">
                            <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Page Content Container -->
    <div class="main-content">
