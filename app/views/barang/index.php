<?php
$role = $_SESSION['user_role'];
?>

<div class="d-flex align-items-center justify-content-between mb-4 no-print">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Barang</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Daftar Barang Inventaris CSR</h3>
    </div>
    
    <?php if ($role === 'admin'): ?>
    <a href="<?= BASEURL; ?>/barang/create" class="btn btn-primary d-flex align-items-center">
        <i class="fa-solid fa-box-open me-2"></i> Tambah Barang
    </a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100 datatable">
                <thead>
                    <tr>
                        <th style="width: 50px;">Foto</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Stok Min</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th style="width: 130px;" class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($barang as $b): 
                        // Determine Stock Status Badge with Dot Pulsing indicator
                        if ($b['stok'] == 0) {
                            $statusBadge = '<div class="status-dot-container"><span class="status-dot status-dot-danger"><span class="status-dot-pulse"></span></span><span class="badge bg-danger">Habis</span></div>';
                        } elseif ($b['stok'] <= $b['stok_minimum']) {
                            $statusBadge = '<div class="status-dot-container"><span class="status-dot status-dot-warning"><span class="status-dot-pulse"></span></span><span class="badge bg-warning">Menipis</span></div>';
                        } else {
                            $statusBadge = '<div class="status-dot-container"><span class="status-dot status-dot-success"><span class="status-dot-pulse"></span></span><span class="badge bg-success">Aman</span></div>';
                        }
                    ?>
                        <tr>
                            <td>
                                <?php if (!empty($b['foto']) && file_exists(dirname(__DIR__, 3) . '/public/uploads/' . $b['foto'])): ?>
                                    <img src="<?= BASEURL; ?>/uploads/<?= $b['foto']; ?>" alt="Foto <?= $b['nama_barang']; ?>" class="item-img-preview" onclick="showImageModal('<?= BASEURL; ?>/uploads/<?= $b['foto']; ?>', '<?= $b['nama_barang']; ?>')" style="cursor: pointer;">
                                <?php else: ?>
                                    <div class="item-img-preview bg-light d-flex align-items-center justify-content-center border" onclick="void(0)">
                                        <i class="fa-solid fa-box text-muted fs-5"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><span class="font-monospace fw-semibold text-primary fs-7"><?= $b['kode_barang']; ?></span></td>
                            <td><span class="fw-semibold text-dark"><?= $b['nama_barang']; ?></span></td>
                            <td><?= $b['nama_kategori']; ?></td>
                            <td><?= $b['satuan']; ?></td>
                            <td class="text-center fw-bold"><?= $b['stok']; ?></td>
                            <td class="text-center text-muted fs-7"><?= $b['stok_minimum']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $b['lokasi']; ?></span></td>
                            <td><?= $statusBadge; ?></td>
                            <td class="text-center no-print">
                                <div class="btn-group">
                                    <!-- View details trigger -->
                                    <button type="button" class="btn btn-outline-info btn-sm me-1" onclick='showDetail(<?= json_encode($b); ?>)' title="Detail Barang">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    
                                    <?php if ($role === 'admin'): ?>
                                    <!-- Edit link -->
                                    <a href="<?= BASEURL; ?>/barang/edit/<?= $b['kode_barang']; ?>" class="btn btn-outline-primary btn-sm me-1" title="Edit Barang">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <!-- Delete Trigger -->
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('<?= BASEURL; ?>/barang/delete/<?= $b['kode_barang']; ?>')" title="Hapus Barang">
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

<!-- Modal: Detail Barang -->
<div class="modal fade" id="detailBarangModal" tabindex="-1" aria-labelledby="detailBarangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 py-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="detailBarangModalLabel">
                    <i class="fa-solid fa-circle-info text-primary me-2"></i> Detail Informasi Barang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-0 px-4">
                <div class="text-center mb-4">
                    <img id="detail_foto" src="" alt="Foto Barang" class="rounded-4 border shadow-sm" style="max-height: 180px; max-width: 100%; object-fit: contain; display: none;">
                    <div id="detail_foto_placeholder" class="mx-auto rounded-4 bg-light d-flex align-items-center justify-content-center border" style="width: 120px; height: 120px;">
                        <i class="fa-solid fa-box text-muted fs-1"></i>
                    </div>
                </div>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <td style="width: 120px;" class="text-muted">Kode Barang</td>
                        <td>: <strong class="text-primary" id="detail_kode"></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama Barang</td>
                        <td>: <strong id="detail_nama"></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td>: <span id="detail_kategori"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Satuan</td>
                        <td>: <span id="detail_satuan"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Stok Saat Ini</td>
                        <td>: <strong id="detail_stok"></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Minimum Stok</td>
                        <td>: <span id="detail_stok_min"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi Simpan</td>
                        <td>: <span class="badge bg-light text-dark border" id="detail_lokasi"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>: <span id="detail_keterangan"></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ditambahkan</td>
                        <td>: <span id="detail_created"></span></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer border-top-0 py-4 px-4">
                <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Zoom Foto -->
<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 bg-transparent shadow-none">
            <div class="modal-body text-center p-0">
                <img id="zoom_img" src="" alt="Zoom Foto" class="rounded-4 img-fluid shadow-lg border" style="max-height: 80vh;">
                <button type="button" class="btn btn-light btn-sm rounded-circle mt-3 border shadow" data-bs-dismiss="modal" style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript helpers for details and zoom -->
<script>
function showDetail(item) {
    document.getElementById('detail_kode').innerText = item.kode_barang;
    document.getElementById('detail_nama').innerText = item.nama_barang;
    document.getElementById('detail_kategori').innerText = item.nama_kategori;
    document.getElementById('detail_satuan').innerText = item.satuan;
    document.getElementById('detail_stok').innerText = item.stok + ' ' + item.satuan;
    document.getElementById('detail_stok_min').innerText = item.stok_minimum + ' ' + item.satuan;
    document.getElementById('detail_lokasi').innerText = item.lokasi;
    document.getElementById('detail_keterangan').innerText = item.keterangan ? item.keterangan : '-';
    
    // Format created date
    const dateObj = new Date(item.created_at);
    document.getElementById('detail_created').innerText = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'}) + ' WIB';

    const detailFoto = document.getElementById('detail_foto');
    const placeholder = document.getElementById('detail_foto_placeholder');
    
    if (item.foto) {
        detailFoto.src = '<?= BASEURL; ?>/uploads/' + item.foto;
        detailFoto.style.display = 'inline-block';
        placeholder.style.display = 'none';
    } else {
        detailFoto.style.display = 'none';
        placeholder.style.display = 'flex';
    }

    const modal = new bootstrap.Modal(document.getElementById('detailBarangModal'));
    modal.show();
}

function showImageModal(src, title) {
    const zoomImg = document.getElementById('zoom_img');
    zoomImg.src = src;
    zoomImg.alt = title;
    
    const modal = new bootstrap.Modal(document.getElementById('imageZoomModal'));
    modal.show();
}
</script>
