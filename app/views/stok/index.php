<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Stok Barang</li>
        </ol>
    </nav>
    <h3 class="fw-bold text-dark mb-0">Monitoring Stok Barang</h3>
</div>

<!-- Stock Health Filter Pills -->
<div class="row g-2 mb-4 no-print">
    <div class="col-md-12">
        <div class="d-flex flex-wrap gap-2">
            <!-- All -->
            <a href="<?= BASEURL; ?>/stok" class="btn <?= empty($filter) ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm">
                Semua Barang (<?= $counts['total']; ?>)
            </a>
            <!-- Safe (Aman) -->
            <a href="<?= BASEURL; ?>/stok?status=aman" class="btn <?= ($filter === 'aman') ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm">
                Stok Aman (<?= $counts['aman']; ?>)
            </a>
            <!-- Thin (Menipis) -->
            <a href="<?= BASEURL; ?>/stok?status=menipis" class="btn <?= ($filter === 'menipis') ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm">
                Stok Menipis (<?= $counts['menipis']; ?>)
            </a>
            <!-- Out of Stock (Habis) -->
            <a href="<?= BASEURL; ?>/stok?status=habis" class="btn <?= ($filter === 'habis') ? 'btn-primary' : 'btn-outline-primary'; ?> btn-sm">
                Stok Habis (<?= $counts['habis']; ?>)
            </a>
        </div>
    </div>
</div>

<!-- Stock Grid -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100 datatable">
                <thead>
                    <tr>
                        <th style="width: 80px;">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th class="text-center">Stok Minimum</th>
                        <th>Lokasi</th>
                        <th style="width: 150px;" class="text-center">Status Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($stock_data as $item): 
                        // Set Badge Colors and Dot classes
                        if ($item['status_stok'] === 'habis') {
                            $statusText = 'Habis';
                            $badgeClass = 'bg-danger';
                            $dotClass = 'status-dot-danger';
                        } elseif ($item['status_stok'] === 'menipis') {
                            $statusText = 'Menipis';
                            $badgeClass = 'bg-warning';
                            $dotClass = 'status-dot-warning';
                        } else {
                            $statusText = 'Aman';
                            $badgeClass = 'bg-success';
                            $dotClass = 'status-dot-success';
                        }
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="font-monospace fw-semibold text-primary fs-7"><?= $item['kode_barang']; ?></span></td>
                            <td>
                                <span class="fw-semibold text-dark"><?= $item['nama_barang']; ?></span>
                            </td>
                            <td><?= $item['nama_kategori']; ?></td>
                            <td class="text-center fw-bold <?= ($item['stok'] == 0) ? 'text-danger' : (($item['stok'] <= $item['stok_minimum']) ? 'text-warning' : 'text-dark'); ?>">
                                <?= $item['stok']; ?> <span class="fw-normal text-muted fs-8"><?= $item['satuan']; ?></span>
                            </td>
                            <td class="text-center text-muted"><?= $item['stok_minimum']; ?> <span class="fs-8"><?= $item['satuan']; ?></span></td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= $item['lokasi']; ?></span>
                            </td>
                            <td class="text-center">
                                <div class="status-dot-container">
                                    <span class="status-dot <?= $dotClass; ?>"><span class="status-dot-pulse"></span></span>
                                    <span class="badge <?= $badgeClass; ?>"><?= $statusText; ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
