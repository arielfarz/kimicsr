<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/barangkeluar">Barang Keluar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Catat Barang Keluar</li>
        </ol>
    </nav>
    <h3 class="fw-bold text-dark mb-0">Catat Barang Keluar</h3>
</div>

<div class="card" style="max-width: 800px;">
    <div class="card-body">
        <form action="<?= BASEURL; ?>/barangkeluar/create" method="POST" class="needs-validation" novalidate id="formBarangKeluar">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
            
            <div class="row g-3">
                <!-- Nomor Transaksi (Read-Only) -->
                <div class="col-md-6">
                    <label for="nomor_transaksi" class="form-label">Nomor Transaksi</label>
                    <input type="text" class="form-control bg-light fw-bold text-primary" id="nomor_transaksi" name="nomor_transaksi" value="<?= $next_tx; ?>" readonly tabindex="-1">
                </div>
                
                <!-- Tanggal Keluar -->
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal Keluar *</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                    <div class="invalid-feedback">Silakan pilih tanggal keluar.</div>
                </div>

                <!-- Select Barang -->
                <div class="col-md-12">
                    <label for="kode_barang" class="form-label">Pilih Barang *</label>
                    <select class="form-select" id="kode_barang" name="kode_barang" onchange="updateSatuanAndMax(this)" required>
                        <option value="" disabled selected>-- Pilih Barang --</option>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= $b['kode_barang']; ?>" data-satuan="<?= $b['satuan']; ?>" data-stok="<?= $b['stok']; ?>" <?= ($b['stok'] == 0) ? 'disabled class="text-danger"' : ''; ?>>
                                <?= $b['kode_barang']; ?> - <?= $b['nama_barang']; ?> (Stok saat ini: <?= $b['stok']; ?> <?= $b['satuan']; ?>) <?= ($b['stok'] == 0) ? '[STOK HABIS]' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Silakan pilih barang yang dikeluarkan.</div>
                </div>

                <!-- Jumlah Keluar -->
                <div class="col-md-6">
                    <label for="jumlah" class="form-label">Jumlah Keluar *</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" placeholder="Masukkan jumlah unit" required disabled>
                        <span class="input-group-text bg-light text-muted" id="satuan_label">Satuan</span>
                        <div class="invalid-feedback" id="qty_feedback">Jumlah barang keluar wajib diisi (min 1).</div>
                    </div>
                    <small class="text-muted d-block mt-1" id="stok_help"></small>
                </div>

                <!-- Penanggung Jawab -->
                <div class="col-md-6">
                    <label for="penanggung_jawab" class="form-label">Nama Penanggung Jawab *</label>
                    <input type="text" class="form-control" id="penanggung_jawab" name="penanggung_jawab" placeholder="Nama pengambil barang / penanggung jawab" required>
                    <div class="invalid-feedback">Nama penanggung jawab wajib diisi.</div>
                </div>

                <!-- Tujuan Penggunaan -->
                <div class="col-md-12">
                    <label for="tujuan_penggunaan" class="form-label">Tujuan Penggunaan / Alokasi *</label>
                    <input type="text" class="form-control" id="tujuan_penggunaan" name="tujuan_penggunaan" placeholder="Contoh: Operasional Kantor Staf, Servis AC, dll" required>
                    <div class="invalid-feedback">Tujuan penggunaan barang wajib diisi.</div>
                </div>

                <!-- Keterangan -->
                <div class="col-md-12">
                    <label for="keterangan" class="form-label">Keterangan Transaksi</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan keterangan tambahan jika diperlukan (opsional)"></textarea>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <a href="<?= BASEURL; ?>/barangkeluar" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 d-flex align-items-center" id="submitBtn">
                    <i class="fa-solid fa-file-circle-minus me-2"></i> Catat Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Dynamically update units and set max validation limit based on selected item stock
function updateSatuanAndMax(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const satuan = selectedOption.getAttribute('data-satuan');
    const stok = parseInt(selectedOption.getAttribute('data-stok') || 0);
    
    const label = document.getElementById('satuan_label');
    const qtyInput = document.getElementById('jumlah');
    const helpText = document.getElementById('stok_help');
    const feedback = document.getElementById('qty_feedback');
    
    if (selectElement.value) {
        qtyInput.disabled = false;
        if (satuan) {
            label.innerText = satuan;
        } else {
            label.innerText = 'Satuan';
        }
        
        // Set maximum constraint
        qtyInput.max = stok;
        feedback.innerText = "Jumlah barang keluar wajib diisi (min 1, max " + stok + " " + (satuan || '') + ").";
        helpText.innerHTML = '<span class="text-success fw-semibold"><i class="fa-solid fa-circle-info me-1"></i>Maksimal jumlah barang keluar: ' + stok + ' ' + (satuan || '') + '</span>';
        
        // Reset input quantity if exceeds new max
        if (parseInt(qtyInput.value) > stok) {
            qtyInput.value = '';
        }
    } else {
        qtyInput.disabled = true;
        label.innerText = 'Satuan';
        qtyInput.removeAttribute('max');
        helpText.innerText = '';
    }
}

// Custom submit checks to double guard stock boundaries
document.getElementById('formBarangKeluar').addEventListener('submit', function(event) {
    const select = document.getElementById('kode_barang');
    const qtyInput = document.getElementById('jumlah');
    
    if (select.value && qtyInput.value) {
        const selectedOption = select.options[select.selectedIndex];
        const stok = parseInt(selectedOption.getAttribute('data-stok') || 0);
        const inputQty = parseInt(qtyInput.value || 0);
        
        if (inputQty > stok) {
            event.preventDefault();
            event.stopPropagation();
            
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Cukup',
                text: 'Jumlah barang yang dikeluarkan (' + inputQty + ') melebihi stok tersedia (' + stok + ')!',
                confirmButtonColor: '#2563EB'
            });
        }
    }
});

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
