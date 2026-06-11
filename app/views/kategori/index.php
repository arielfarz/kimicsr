<div class="d-flex align-items-center justify-content-between mb-4 no-print">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kategori Barang</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Kategori Barang</h3>
    </div>
    <button type="button" class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addKategoriModal">
        <i class="fa-solid fa-folder-plus me-2"></i> Tambah Kategori
    </button>
</div>

<!-- Search box (Fallback/Server-side search) -->
<?php if (!empty($search_keyword)): ?>
    <div class="alert alert-info alert-dismissible fade show mb-4 no-print" role="alert">
        Menampilkan hasil pencarian untuk: <strong>"<?= $search_keyword; ?>"</strong>
        <a href="<?= BASEURL; ?>/kategori" class="btn-close"></a>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <!-- Client-side Search and Filter provided by DataTables automatically -->
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100 datatable">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Ditambahkan</th>
                        <th style="width: 120px;" class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($kategori as $cat): 
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <span class="fw-semibold text-dark"><?= $cat['nama_kategori']; ?></span>
                            </td>
                            <td><?= !empty($cat['deskripsi']) ? $cat['deskripsi'] : '<span class="text-muted italic">Tidak ada deskripsi</span>'; ?></td>
                            <td><?= date('d M Y - H:i', strtotime($cat['created_at'])); ?></td>
                            <td class="text-center no-print">
                                <div class="btn-group">
                                    <!-- Edit Trigger -->
                                    <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="editKategori(<?= $cat['id_kategori']; ?>)" title="Edit Kategori">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <!-- Delete Trigger -->
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('<?= BASEURL; ?>/kategori/delete/<?= $cat['id_kategori']; ?>')" title="Hapus Kategori">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Tambah Kategori -->
<div class="modal fade" id="addKategoriModal" tabindex="-1" aria-labelledby="addKategoriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border">
            <div class="modal-header">
                <h6 class="modal-title fw-bold text-dark" id="addKategoriModalLabel">
                    <i class="fa-solid fa-folder-plus text-primary me-2"></i> Tambah Kategori Baru
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/kategori/create" method="POST" autocomplete="off" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" placeholder="Masukkan nama kategori baru" required>
                        <div class="invalid-feedback">Nama kategori wajib diisi.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan deskripsi penjelas kategori (opsional)"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Kategori -->
<div class="modal fade" id="editKategoriModal" tabindex="-1" aria-labelledby="editKategoriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border">
            <div class="modal-header">
                <h6 class="modal-title fw-bold text-dark" id="editKategoriModalLabel">
                    <i class="fa-solid fa-folder-open text-primary me-2"></i> Edit Kategori
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/kategori/edit" method="POST" autocomplete="off" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
                <input type="hidden" id="edit_id_kategori" name="id_kategori">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required>
                        <div class="invalid-feedback">Nama kategori wajib diisi.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal editing JavaScript trigger script -->
<script>
function editKategori(id) {
    fetch('<?= BASEURL; ?>/kategori/getJson/' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data kategori');
            }
            return response.json();
        })
        .then(data => {
            document.getElementById('edit_id_kategori').value = data.id_kategori;
            document.getElementById('edit_nama_kategori').value = data.nama_kategori;
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            
            const editModal = new bootstrap.Modal(document.getElementById('editKategoriModal'));
            editModal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: 'Gagal memuat data kategori untuk diedit.',
                confirmButtonColor: '#2563EB'
            });
        });
}

// Client-side forms validation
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
