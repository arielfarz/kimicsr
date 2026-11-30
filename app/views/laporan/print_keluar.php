<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Keluar CSR - PT Budi Indah Inti Perkasa</title>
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
        <h4 class="fw-bold text-uppercase m-0" style="font-size: 13pt; text-decoration: underline;">LAPORAN TRANSAKSI BARANG KELUAR CSR</h4>
        <p class="text-muted m-0" style="font-size: 10pt;"><?= $periode_str; ?></p>
    </div>

    <!-- Data Table -->
    <table class="table-print table-sm">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 130px;">Nomor Transaksi</th>
                <th style="width: 100px;">Tanggal</th>
                <th style="width: 90px;">Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th style="width: 90px;" class="text-center">Jumlah Keluar</th>
                <th style="width: 120px;">Penanggung Jawab</th>
                <th>Tujuan Penggunaan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $totalQty = 0;
            foreach ($results as $t): 
                $totalQty += $t['jumlah'];
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-center"><strong><?= $t['nomor_transaksi']; ?></strong></td>
                    <td class="text-center"><?= date('d-m-Y', strtotime($t['tanggal'])); ?></td>
                    <td class="text-center"><?= $t['kode_barang']; ?></td>
                    <td><?= $t['nama_barang']; ?></td>
                    <td><?= $t['nama_kategori']; ?></td>
                    <td class="text-center fw-bold text-danger">-<?= number_format($t['jumlah']); ?> <?= $t['satuan']; ?></td>
                    <td><?= $t['penanggung_jawab']; ?></td>
                    <td><?= $t['tujuan_penggunaan']; ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="fw-bold bg-light">
                <td colspan="6" class="text-end">TOTAL BARANG KELUAR:</td>
                <td class="text-center"><?= number_format($totalQty); ?> Unit</td>
                <td colspan="2"></td>
            </tr>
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
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
</body>
</html>
