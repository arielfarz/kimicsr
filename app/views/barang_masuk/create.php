<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/barangmasuk">Barang Masuk</a></li>
            <li class="breadcrumb-item active" aria-current="page">Catat Barang Masuk</li>
        </ol>
    </nav>
    <h3 class="fw-bold text-dark mb-0">Catat Barang Masuk</h3>
</div>

<div class="card" style="max-width: 800px;">
    <div class="card-body">
        <form action="<?= BASEURL; ?>/barangmasuk/create" method="POST" class="needs-validation" novalidate>
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
            
            <div class="row g-3">
                <!-- Nomor Transaksi (Read-Only) -->
                <div class="col-md-6">
                    <label for="nomor_transaksi" class="form-label">Nomor Transaksi</label>
                    <input type="text" class="form-control bg-light fw-bold text-primary" id="nomor_transaksi" name="nomor_transaksi" value="<?= $next_tx; ?>" readonly tabindex="-1">
                </div>
                
                <!-- Tanggal Masuk -->
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal Masuk *</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                    <div class="invalid-feedback">Silakan pilih tanggal masuk.</div>
                </div>

                <!-- Select Barang -->
                <div class="col-md-12">
                    <label for="kode_barang" class="form-label">Pilih Barang *</label>
                    <select class="form-select" id="kode_barang" name="kode_barang" onchange="updateSatuanLabel(this)" required>
                        <option value="" disabled selected>-- Pilih Barang --</option>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= $b['kode_barang']; ?>" data-satuan="<?= $b['satuan']; ?>">
                                <?= $b['kode_barang']; ?> - <?= $b['nama_barang']; ?> (Stok saat ini: <?= $b['stok']; ?> <?= $b['satuan']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Silakan pilih barang yang masuk.</div>
                </div>

                <!-- Jumlah Masuk -->
                <div class="col-md-6">
                    <label for="jumlah" class="form-label">Jumlah Masuk *</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" placeholder="Masukkan jumlah unit" required>
                        <span class="input-group-text bg-light text-muted" id="satuan_label">Satuan</span>
                        <div class="invalid-feedback">Jumlah barang masuk wajib diisi dan minimal bernilai 1.</div>
                    </div>
                </div>

                <!-- Penerima (Pre-filled with logged-in user name) -->
                <div class="col-md-6">
                    <label for="penerima" class="form-label">Nama Penerima / Pemeriksa *</label>
                    <input type="text" class="form-control" id="penerima" name="penerima" value="<?= $_SESSION['user_fullname']; ?>" placeholder="Masukkan nama penerima" required>
                    <div class="invalid-feedback">Nama penerima wajib diisi.</div>
                </div>

                <!-- Keterangan -->
                <div class="col-md-12">
                    <label for="keterangan" class="form-label">Keterangan Transaksi</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan (contoh: Nama Vendor, Nomor Purchase Order, dll) (opsional)"></textarea>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <a href="<?= BASEURL; ?>/barangmasuk" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 d-flex align-items-center">
                    <i class="fa-solid fa-file-circle-plus me-2"></i> Catat Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Dynamically update quantity label to match item unit
function updateSatuanLabel(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const satuan = selectedOption.getAttribute('data-satuan');
    const label = document.getElementById('satuan_label');
    if (satuan) {
        label.innerText = satuan;
    } else {
        label.innerText = 'Satuan';
    }
}

// Client-side form validation
(() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>
