<div class="mb-4 no-print">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan Inventaris CSR</li>
        </ol>
    </nav>
    <h3 class="fw-bold text-dark mb-0">Laporan Inventaris Barang CSR</h3>
</div>

<!-- Report Type Tab Toggles -->
<div class="card mb-4 no-print">
    <div class="card-header pb-0">
        <ul class="nav nav-tabs card-header-tabs border-bottom-0">
            <li class="nav-item">
                <a class="nav-link <?= ($type === 'barang') ? 'active' : ''; ?>" href="<?= BASEURL; ?>/laporan?type=barang">
                    <i class="fa-solid fa-boxes-stacked me-1"></i> Stok Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($type === 'masuk') ? 'active' : ''; ?>" href="<?= BASEURL; ?>/laporan?type=masuk">
                    <i class="fa-solid fa-circle-arrow-down me-1"></i> Barang Masuk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($type === 'keluar') ? 'active' : ''; ?>" href="<?= BASEURL; ?>/laporan?type=keluar">
                    <i class="fa-solid fa-circle-arrow-up me-1"></i> Barang Keluar
                </a>
            </li>
        </ul>
    </div>
    
    <div class="card-body bg-light">
        <!-- Filter Form -->
        <form action="<?= BASEURL; ?>/laporan" method="GET" autocomplete="off" id="filterForm">
            <input type="hidden" name="type" value="<?= $type; ?>">
            
            <div class="row g-3 align-items-end">
                <?php if ($type === 'barang'): ?>
                    <!-- Status Filter for Goods -->
                    <div class="col-md-4">
                        <label for="status_stok" class="form-label">Status Stok</label>
                        <select class="form-select bg-white" id="status_stok" name="status_stok">
                            <option value="">-- Semua Tingkat Stok --</option>
                            <option value="aman" <?= ($status_stok === 'aman') ? 'selected' : ''; ?>>Stok Aman</option>
                            <option value="menipis" <?= ($status_stok === 'menipis') ? 'selected' : ''; ?>>Stok Menipis</option>
                            <option value="habis" <?= ($status_stok === 'habis') ? 'selected' : ''; ?>>Stok Habis (0)</option>
                        </select>
                    </div>
                <?php else: ?>
                    <!-- Date Filter Type (Daily, Monthly, Yearly) -->
                    <div class="col-md-3">
                        <label for="filter_type" class="form-label">Tipe Filter</label>
                        <select class="form-select bg-white" id="filter_type" name="filter_type" onchange="toggleFilterInputs(this.value)">
                            <option value="hari" <?= ($filter_type === 'hari') ? 'selected' : ''; ?>>Harian</option>
                            <option value="bulan" <?= ($filter_type === 'bulan') ? 'selected' : ''; ?>>Bulanan</option>
                            <option value="tahun" <?= ($filter_type === 'tahun') ? 'selected' : ''; ?>>Tahunan</option>
                        </select>
                    </div>

                    <!-- Daily: Date Input -->
                    <div class="col-md-3 filter-input" id="input_hari">
                        <label for="tanggal" class="form-label">Pilih Tanggal</label>
                        <input type="date" class="form-control bg-white" id="tanggal" name="tanggal" value="<?= $tanggal; ?>">
                    </div>

                    <!-- Monthly: Month Dropdown -->
                    <div class="col-md-3 filter-input" id="input_bulan">
                        <label for="bulan" class="form-label">Pilih Bulan</label>
                        <select class="form-select bg-white" id="bulan" name="bulan">
                            <?php 
                            $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            for ($i = 1; $i <= 12; $i++):
                            ?>
                                <option value="<?= $i; ?>" <?= ($bulan == $i) ? 'selected' : ''; ?>><?= $months[$i-1]; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- Yearly: Year Dropdown -->
                    <div class="col-md-2 filter-input" id="input_tahun">
                        <label for="tahun" class="form-label">Pilih Tahun</label>
                        <select class="form-select bg-white" id="tahun" name="tahun">
                            <?php 
                            $startYear = intval(date('Y')) - 5;
                            $endYear = intval(date('Y')) + 2;
                            for ($y = $startYear; $y <= $endYear; $y++):
                            ?>
                                <option value="<?= $y; ?>" <?= ($tahun == $y) ? 'selected' : ''; ?>><?= $y; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                <?php endif; ?>
                
                <!-- Action Buttons -->
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    
                    <button type="button" onclick="printReport()" class="btn btn-outline-primary btn-sm flex-grow-1">
                        <i class="fa-solid fa-print me-1"></i> Cetak / PDF
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results Preview Container -->
<div class="card">
    <div class="card-header bg-white">
        <h6 class="fw-bold text-dark mb-1">Pratinjau Hasil Laporan</h6>
        <small class="text-muted fs-8">Menampilkan data berdasarkan parameter penyaringan di atas.</small>
    </div>
    
    <div class="card-body">
        <?php if (empty($results)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-folder-open fs-1 mb-2 opacity-50"></i>
                <p class="mb-0 fs-8">Tidak ada data transaksi atau barang yang sesuai dengan filter.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <?php if ($type === 'barang'): ?>
                    <!-- Catalog Table -->
                    <table class="table table-hover align-middle w-100 datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Stok Min</th>
                                <th>Lokasi</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            foreach ($results as $b): 
                                if ($b['status_stok'] === 'habis') {
                                    $badge = '<div class="status-dot-container"><span class="status-dot status-dot-danger"><span class="status-dot-pulse"></span></span><span class="badge bg-danger">Habis</span></div>';
                                } elseif ($b['status_stok'] === 'menipis') {
                                    $badge = '<div class="status-dot-container"><span class="status-dot status-dot-warning"><span class="status-dot-pulse"></span></span><span class="badge bg-warning">Menipis</span></div>';
                                } else {
                                    $badge = '<div class="status-dot-container"><span class="status-dot status-dot-success"><span class="status-dot-pulse"></span></span><span class="badge bg-success">Aman</span></div>';
                                }
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="font-monospace fw-semibold text-primary fs-7"><?= $b['kode_barang']; ?></span></td>
                                    <td><span class="fw-semibold text-dark"><?= $b['nama_barang']; ?></span></td>
                                    <td><?= $b['nama_kategori']; ?></td>
                                    <td><?= $b['satuan']; ?></td>
                                    <td class="text-center fw-bold"><?= $b['stok']; ?></td>
                                    <td class="text-center text-muted"><?= $b['stok_minimum']; ?></td>
                                    <td><?= $b['lokasi']; ?></td>
                                    <td class="text-center"><?= $badge; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php elseif ($type === 'masuk'): ?>
                    <!-- Incoming stock table -->
                    <table class="table table-hover align-middle w-100 datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Jumlah</th>
                                <th>Penerima</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            foreach ($results as $t): 
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="font-monospace fw-semibold text-primary fs-7"><?= $t['nomor_transaksi']; ?></span></td>
                                    <td><?= date('d M Y', strtotime($t['tanggal'])); ?></td>
                                    <td><?= $t['kode_barang']; ?></td>
                                    <td><span class="fw-semibold text-dark"><?= $t['nama_barang']; ?></span></td>
                                    <td><?= $t['nama_kategori']; ?></td>
                                    <td class="text-center fw-bold text-success">+<?= number_format($t['jumlah']); ?> <span class="fw-normal text-muted fs-8"><?= $t['satuan']; ?></span></td>
                                    <td><?= $t['penerima']; ?></td>
                                    <td><?= $t['keterangan'] ?? '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php elseif ($type === 'keluar'): ?>
                    <!-- Outgoing stock table -->
                    <table class="table table-hover align-middle w-100 datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Jumlah</th>
                                <th>Penanggung Jawab</th>
                                <th>Tujuan Penggunaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            foreach ($results as $t): 
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="font-monospace fw-semibold text-primary fs-7"><?= $t['nomor_transaksi']; ?></span></td>
                                    <td><?= date('d M Y', strtotime($t['tanggal'])); ?></td>
                                    <td><?= $t['kode_barang']; ?></td>
                                    <td><span class="fw-semibold text-dark"><?= $t['nama_barang']; ?></span></td>
                                    <td><?= $t['nama_kategori']; ?></td>
                                    <td class="text-center fw-bold text-danger">-<?= number_format($t['jumlah']); ?> <span class="fw-normal text-muted fs-8"><?= $t['satuan']; ?></span></td>
                                    <td><?= $t['penanggung_jawab']; ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= $t['tujuan_penggunaan']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Toggle filter inputs visibility based on selected period
function toggleFilterInputs(type) {
    const inputHari = document.getElementById('input_hari');
    const inputBulan = document.getElementById('input_bulan');
    const inputTahun = document.getElementById('input_tahun');
    
    if (!inputHari || !inputBulan || !inputTahun) return;
    
    if (type === 'hari') {
        inputHari.style.display = 'block';
        inputBulan.style.display = 'none';
        inputTahun.style.display = 'none';
    } else if (type === 'bulan') {
        inputHari.style.display = 'none';
        inputBulan.style.display = 'block';
        inputTahun.style.display = 'block';
    } else if (type === 'tahun') {
        inputHari.style.display = 'none';
        inputBulan.style.display = 'none';
        inputTahun.style.display = 'block';
    }
}

// Open printable report in a new tab
function printReport() {
    const form = document.getElementById('filterForm');
    if (!form) return;
    
    // Construct search query
    const params = new URLSearchParams(new FormData(form)).toString();
    const printUrl = '<?= BASEURL; ?>/laporan/print?' + params;
    
    window.open(printUrl, '_blank');
}

// Trigger initial toggle based on current values
document.addEventListener("DOMContentLoaded", function() {
    const filterSelect = document.getElementById('filter_type');
    if (filterSelect) {
        toggleFilterInputs(filterSelect.value);
    }
});
</script>
