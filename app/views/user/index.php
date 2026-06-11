<div class="d-flex align-items-center justify-content-between mb-4 no-print">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kelola User</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Kelola Pengguna</h3>
    </div>
    <button type="button" class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fa-solid fa-user-plus me-2"></i> Tambah User
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100 datatable">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Tanggal Terdaftar</th>
                        <th style="width: 120px;" class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($users as $u): 
                        $isSelf = ($u['id_user'] == $_SESSION['user_id']);
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2" style="width: 32px; height: 32px; font-size: 0.8rem; box-shadow: none;">
                                        <?= strtoupper(substr($u['nama_lengkap'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-dark"><?= $u['nama_lengkap']; ?></span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-primary ms-1">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>@<?= $u['username']; ?></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge bg-primary">Admin</span>
                                <?php elseif ($u['role'] === 'petugas'): ?>
                                    <span class="badge bg-success">Petugas</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border">Pimpinan</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d F Y - H:i', strtotime($u['created_at'])); ?></td>
                            <td class="text-center no-print">
                                <div class="btn-group">
                                    <!-- Edit Trigger -->
                                    <button type="button" class="btn btn-outline-primary btn-sm me-1" onclick="editUser(<?= $u['id_user']; ?>)" title="Edit User">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <!-- Delete Trigger -->
                                    <?php if (!$isSelf): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('<?= BASEURL; ?>/user/delete/<?= $u['id_user']; ?>')" title="Hapus User">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-outline-info btn-sm disabled" title="Anda tidak dapat menghapus akun Anda sendiri" disabled>
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border">
            <div class="modal-header">
                <h6 class="modal-title fw-bold text-dark" id="addUserModalLabel">
                    <i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah User Baru
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/user/create" method="POST" autocomplete="off" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                        <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username unik" required>
                        <div class="invalid-feedback">Username wajib diisi.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password minimal 6 karakter" required minlength="6">
                        <div class="invalid-feedback">Password wajib diisi (min 6 karakter).</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="role" class="form-label">Role Akses</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="" disabled selected>-- Pilih Role --</option>
                            <option value="admin">Admin (Akses Penuh)</option>
                            <option value="petugas">Petugas Inventaris (Mengelola Stok)</option>
                            <option value="pimpinan">Pimpinan (Melihat Laporan & Grafik)</option>
                        </select>
                        <div class="invalid-feedback">Silakan pilih role pengguna.</div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border">
            <div class="modal-header">
                <h6 class="modal-title fw-bold text-dark" id="editUserModalLabel">
                    <i class="fa-solid fa-user-pen text-primary me-2"></i> Edit Data User
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/user/edit" method="POST" autocomplete="off" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
                <input type="hidden" id="edit_id_user" name="id_user">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required>
                        <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="edit_username" name="username" required>
                        <div class="invalid-feedback">Username wajib diisi.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">Password Baru <span class="text-muted fw-normal fs-8">(Kosongkan jika tidak ingin diubah)</span></label>
                        <input type="password" class="form-control" id="edit_password" name="password" placeholder="Masukkan password baru jika ingin diganti" minlength="6">
                        <div class="invalid-feedback">Password minimal 6 karakter.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_role" class="form-label">Role Akses</label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="pimpinan">Pimpinan</option>
                        </select>
                        <div class="invalid-feedback">Silakan pilih role pengguna.</div>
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
function editUser(id) {
    // Perform AJAX request to fetch user info
    fetch('<?= BASEURL; ?>/user/getJson/' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data user');
            }
            return response.json();
        })
        .then(data => {
            // Populate form controls
            document.getElementById('edit_id_user').value = data.id_user;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap;
            document.getElementById('edit_username').value = data.username;
            document.getElementById('edit_role').value = data.role;
            document.getElementById('edit_password').value = ''; // Reset password field
            
            // Show Bootstrap Modal
            const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            editModal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: 'Gagal memuat data user untuk diedit.',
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
