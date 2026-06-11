<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/barang">Data Barang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Barang</li>
        </ol>
    </nav>
    <h3 class="fw-bold text-dark mb-0">Tambah Barang Baru</h3>
</div>

<div class="card" style="max-width: 800px;">
    <div class="card-body">
        <form action="<?= BASEURL; ?>/barang/create" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
            
            <div class="row g-3">
                <!-- Kode Barang (Auto Generated & Read-Only) -->
                <div class="col-md-4">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control bg-light fw-bold text-primary" id="kode_barang" name="kode_barang" value="<?= $next_code; ?>" readonly tabindex="-1">
                    <span class="fs-8 text-muted mt-1 d-block"><i class="fa-solid fa-magic me-1"></i>Digenerate otomatis oleh sistem.</span>
                </div>
                
                <!-- Nama Barang -->
                <div class="col-md-8">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang lengkap" required>
                    <div class="invalid-feedback">Nama barang wajib diisi.</div>
                </div>

                <!-- Kategori Barang -->
                <div class="col-md-6">
                    <label for="id_kategori" class="form-label">Kategori</label>
                    <select class="form-select" id="id_kategori" name="id_kategori" required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $cat): ?>
                            <option value="<?= $cat['id_kategori']; ?>"><?= $cat['nama_kategori']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Silakan pilih kategori barang.</div>
                </div>

                <!-- Satuan -->
                <div class="col-md-6">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" list="satuan_list" placeholder="Pcs / Unit / Box / Rim" required>
                    <datalist id="satuan_list">
                        <option value="Pcs">
                        <option value="Unit">
                        <option value="Box">
                        <option value="Rim">
                        <option value="Meter">
                        <option value="Lusin">
                        <option value="Kilogram">
                    </datalist>
                    <div class="invalid-feedback">Satuan barang wajib diisi.</div>
                </div>

                <!-- Stok Awal -->
                <div class="col-md-6">
                    <label for="stok" class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" id="stok" name="stok" value="0" min="0" required>
                    <div class="invalid-feedback">Stok awal minimal bernilai 0.</div>
                </div>

                <!-- Stok Minimum -->
                <div class="col-md-6">
                    <label for="stok_minimum" class="form-label">Stok Minimum <span class="text-muted fw-normal fs-8">(Peringatan menipis)</span></label>
                    <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" value="5" min="0" required>
                    <div class="invalid-feedback">Stok minimum minimal bernilai 0.</div>
                </div>

                <!-- Lokasi Simpan -->
                <div class="col-md-6">
                    <label for="lokasi" class="form-label">Lokasi Simpan</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Contoh: Rak A-1 / Lemari B" required>
                    <div class="invalid-feedback">Lokasi simpan wajib diisi.</div>
                </div>

                <!-- Keterangan -->
                <div class="col-md-6">
                    <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="1" placeholder="Spesifikasi / info pelengkap (opsional)"></textarea>
                </div>

                <!-- Upload Foto dengan Preview -->
                <div class="col-md-12">
                    <label for="foto" class="form-label">Foto Barang <span class="text-muted fw-normal fs-8">(Maksimal 2MB, format JPG/PNG)</span></label>
                    <div class="row align-items-center">
                        <div class="col-sm-3 col-md-2 text-center mb-2 mb-sm-0">
                            <!-- Image Preview Container -->
                            <div id="preview_box" class="mx-auto rounded-3 border bg-light d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; overflow: hidden;">
                                <i class="fa-solid fa-image text-muted fs-2" id="preview_placeholder"></i>
                                <img src="" alt="Preview" id="preview_img" class="w-100 h-100" style="object-fit: cover; display: none;">
                            </div>
                        </div>
                        <div class="col-sm-9 col-md-10">
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(this)">
                            <small class="text-muted mt-1 d-block">Silakan pilih foto berformat JPG, JPEG, atau PNG dengan resolusi persegi/proporsional.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <a href="<?= BASEURL; ?>/barang" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 d-flex align-items-center">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Barang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Image Live Preview Script -->
<script>
function previewImage(input) {
    const placeholder = document.getElementById('preview_placeholder');
    const img = document.getElementById('preview_img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function (e) {
            img.src = e.target.result;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        img.src = '';
        img.style.display = 'none';
        placeholder.style.display = 'block';
    }
}

// Client-side validation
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
