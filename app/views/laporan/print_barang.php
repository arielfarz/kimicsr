<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Barang CSR - PT Budi Indah Inti Perkasa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            background-color: #fff;
            color: #000;
        }
        .header-print {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .table-print {
            width: 100%;
            border-collapse: collapse;
        }
        .table-print th, .table-print td {
            border: 1px solid #000 !important;
            padding: 6px 8px !important;
            vertical-align: middle;
        }
        .table-print th {
            background-color: #f2f2f2 !important;
            font-weight: bold;
            text-align: center;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 200px;
            text-align: center;
        }
        .signature-space {
            height: 70px;
        }
    </style>
</head>
<body>

    <!-- Corporate Header -->
    <div class="header-print d-flex align-items-center justify-content-center position-relative pb-3 mb-4">
        <img src="<?= BASEURL; ?>/img/logo_icon.png" alt="Logo PT BIIP" style="position: absolute; left: 15px; top: 0; height: 65px; object-fit: contain;">
        <div class="text-center w-100">
            <h3 class="fw-bold m-0" style="font-size: 15pt; letter-spacing: 0.5px;">PT BUDI INDAH INTI PERKASA</h3>
            <p class="m-0 fw-semibold" style="font-size: 9.5pt; color: #333;">General Contractor & Supplier - Program Corporate Social Responsibility (CSR)</p>
            <p class="m-0" style="font-size: 9pt;">Perawang KM 1, Kec. Tualang, Kab. Siak, Provinsi Riau | Email: info@budiindah.co.id</p>
        </div>
    </div>

    <!-- Document Title -->
    <div class="text-center mb-4">
        <h4 class="fw-bold text-uppercase m-0" style="font-size: 13pt; text-decoration: underline;">LAPORAN STOK INVENTARIS BARANG CSR</h4>
        <p class="text-muted m-0" style="font-size: 10pt;">Periode: <?= $periode_str; ?></p>
    </div>

    <!-- Data Table -->
    <table class="table-print table-sm">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 100px;">Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th style="width: 80px;" class="text-center">Stok</th>
                <th style="width: 90px;" class="text-center">Stok Min</th>
                <th>Lokasi</th>
                <th style="width: 100px;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($results as $b): 
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-center"><strong><?= $b['kode_barang']; ?></strong></td>
                    <td><?= $b['nama_barang']; ?></td>
                    <td><?= $b['nama_kategori']; ?></td>
                    <td><?= $b['satuan']; ?></td>
                    <td class="text-center fw-bold"><?= $b['stok']; ?></td>
                    <td class="text-center text-muted"><?= $b['stok_minimum']; ?></td>
                    <td><?= $b['lokasi']; ?></td>
                    <td class="text-center text-uppercase">
                        <?php if ($b['status_stok'] === 'habis'): ?>
                            <strong>Habis</strong>
                        <?php elseif ($b['status_stok'] === 'menipis'): ?>
                            Menipis
                        <?php else: ?>
                            Aman
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p class="mb-0">Dibuat Oleh,</p>
            <p class="fw-bold">Petugas Inventaris CSR</p>
            <div class="signature-space"></div>
            <p class="mb-0" style="text-decoration: underline;">(.......................................)</p>
            <small class="text-muted">Tanggal: <?= date('d M Y'); ?></small>
        </div>
        
        <div class="signature-box">
            <p class="mb-0">Mengetahui,</p>
            <p class="fw-bold">Pimpinan Perusahaan</p>
            <div class="signature-space"></div>
            <p class="mb-0" style="text-decoration: underline;">(.......................................)</p>
            <small class="text-muted">PT Budi Indah Inti Perkasa</small>
        </div>
    </div>

    <!-- Auto Print Script -->
    <script>
        window.onload = function() {
            window.print();
            // Automatically close the window/tab after print dialog closes
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
</body>
</html>
