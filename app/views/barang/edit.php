<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/barang">Data Barang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Barang</li>
        </ol>
    </nav>
    <h3 class="fw-bold text-dark mb-0">Edit Data Barang</h3>
</div>

<div class="card" style="max-width: 800px;">
    <div class="card-body">
        <form action="<?= BASEURL; ?>/barang/edit/<?= $barang['kode_barang']; ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
            
            <div class="row g-3">
                <!-- Kode Barang (Read-Only) -->
                <div class="col-md-4">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control bg-light fw-bold text-primary" id="kode_barang" name="kode_barang" value="<?= $barang['kode_barang']; ?>" readonly tabindex="-1">
                </div>
                
                <!-- Nama Barang -->
                <div class="col-md-8">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="<?= $barang['nama_barang']; ?>" required>
                    <div class="invalid-feedback">Nama barang wajib diisi.</div>
                </div>

                <!-- Kategori Barang -->
                <div class="col-md-6">
                    <label for="id_kategori" class="form-label">Kategori</label>
                    <select class="form-select" id="id_kategori" name="id_kategori" required>
                        <?php foreach ($kategori as $cat): ?>
                            <option value="<?= $cat['id_kategori']; ?>" <?= ($cat['id_kategori'] == $barang['id_kategori']) ? 'selected' : ''; ?>>
                                <?= $cat['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Silakan pilih kategori barang.</div>
                </div>

                <!-- Satuan -->
                <div class="col-md-6">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" list="satuan_list" value="<?= $barang['satuan']; ?>" required>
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

                <!-- Stok (Editable on Edit, though usually managed by entry/exit, Admin can adjust it directly) -->
                <div class="col-md-6">
                    <label for="stok" class="form-label">Stok Barang</label>
                    <input type="number" class="form-control" id="stok" name="stok" value="<?= $barang['stok']; ?>" min="0" required>
                    <div class="invalid-feedback">Stok minimal bernilai 0.</div>
                </div>

                <!-- Stok Minimum -->
                <div class="col-md-6">
                    <label for="stok_minimum" class="form-label">Stok Minimum <span class="text-muted fw-normal fs-8">(Peringatan menipis)</span></label>
                    <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" value="<?= $barang['stok_minimum']; ?>" min="0" required>
                    <div class="invalid-feedback">Stok minimum minimal bernilai 0.</div>
                </div>

                <!-- Lokasi Simpan -->
                <div class="col-md-6">
                    <label for="lokasi" class="form-label">Lokasi Simpan</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?= $barang['lokasi']; ?>" required>
                    <div class="invalid-feedback">Lokasi simpan wajib diisi.</div>
                </div>

                <!-- Keterangan -->
                <div class="col-md-6">
                    <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="1"><?= $barang['keterangan']; ?></textarea>
                </div>

                <!-- Upload Foto Baru / Ganti Foto dengan Preview -->
                <div class="col-md-12">
                    <label class="form-label">Foto Barang</label>
                    <div class="row align-items-center">
                        <div class="col-sm-3 col-md-2 text-center mb-2 mb-sm-0">
                            <!-- Live Image Preview Box -->
                            <div id="preview_box" class="mx-auto rounded-3 border bg-light d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; overflow: hidden;">
                                <?php if (!empty($barang['foto']) && file_exists(dirname(__DIR__, 3) . '/public/uploads/' . $barang['foto'])): ?>
                                    <i class="fa-solid fa-image text-muted fs-2" id="preview_placeholder" style="display: none;"></i>
                                    <img src="<?= BASEURL; ?>/uploads/<?= $barang['foto']; ?>" alt="Preview" id="preview_img" class="w-100 h-100" style="object-fit: cover; display: block;">
                                <?php else: ?>
                                    <i class="fa-solid fa-image text-muted fs-2" id="preview_placeholder" style="display: block;"></i>
                                    <img src="" alt="Preview" id="preview_img" class="w-100 h-100" style="object-fit: cover; display: none;">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-sm-9 col-md-10">
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(this)">
                            <small class="text-muted mt-1 d-block">Pilih file foto baru jika ingin mengganti foto saat ini. (Maksimal 2MB, format JPG/PNG)</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <a href="<?= BASEURL; ?>/barang" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 d-flex align-items-center">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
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
        // If file input cleared, revert to initial state if it had photo
        <?php if (!empty($barang['foto'])): ?>
            img.src = '<?= BASEURL; ?>/uploads/<?= $barang['foto']; ?>';
            img.style.display = 'block';
            placeholder.style.display = 'none';
        <?php else: ?>
            img.src = '';
            img.style.display = 'none';
            placeholder.style.display = 'block';
        <?php endif; ?>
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
