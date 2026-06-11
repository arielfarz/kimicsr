<?php
$role = $_SESSION['user_role'];
?>

<div class="d-flex align-items-center justify-content-between mb-4 no-print">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Barang Keluar</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Riwayat Barang Keluar</h3>
    </div>
    
    <a href="<?= BASEURL; ?>/barangkeluar/create" class="btn btn-primary d-flex align-items-center">
        <i class="fa-solid fa-circle-minus me-2"></i> Catat Barang Keluar
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100 datatable">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tujuan Penggunaan</th>
                        <th>Penanggung Jawab</th>
                        <th>Keterangan</th>
                        <?php if ($role === 'admin'): ?>
                            <th style="width: 100px;" class="text-center no-print">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($transactions as $t): 
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="font-monospace fw-semibold text-primary fs-7"><?= $t['nomor_transaksi']; ?></span></td>
                            <td><?= date('d M Y', strtotime($t['tanggal'])); ?></td>
                            <td>
                                <span class="fw-semibold text-dark"><?= $t['nama_barang']; ?></span>
                                <span class="fs-8 text-secondary d-block">Kode: <?= $t['kode_barang']; ?></span>
                            </td>
                            <td class="text-center fw-bold text-danger">-<?= number_format($t['jumlah']); ?> <span class="fw-normal text-muted fs-8"><?= $t['satuan']; ?></span></td>
                            <td><span class="badge bg-light text-dark border"><?= $t['tujuan_penggunaan']; ?></span></td>
                            <td><?= $t['penanggung_jawab']; ?></td>
                            <td><?= !empty($t['keterangan']) ? $t['keterangan'] : '<span class="text-muted italic">-</span>'; ?></td>
                            <?php if ($role === 'admin'): ?>
                                <td class="text-center no-print">
                                    <!-- Delete Trigger -->
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('<?= BASEURL; ?>/barangkeluar/delete/<?= $t['nomor_transaksi']; ?>', 'Hapus Transaksi?', 'Menghapus transaksi keluar akan mengembalikan stok barang terkait!')" title="Hapus Transaksi">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
