    </div> <!-- End .main-content -->

    <!-- Floating Action Button (FAB) -->
    <div id="quick-action-fab" class="no-print">
        <button class="fab-btn" id="fab-main" title="Aksi Cepat">
            <i class="fa-solid fa-plus fab-icon"></i>
        </button>
        <div class="fab-menu" id="fab-menu">
            <a href="<?= BASEURL; ?>/barang/create" class="fab-item" data-title="Tambah Barang Baru">
                <i class="fa-solid fa-box"></i>
            </a>
            <a href="<?= BASEURL; ?>/barangmasuk" class="fab-item" data-title="Catat Barang Masuk">
                <i class="fa-solid fa-circle-arrow-down"></i>
            </a>
            <a href="<?= BASEURL; ?>/barangkeluar" class="fab-item" data-title="Catat Barang Keluar">
                <i class="fa-solid fa-circle-arrow-up"></i>
            </a>
        </div>
    </div>
</div> <!-- End #content-wrapper -->
</div> <!-- End #wrapper -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= BASEURL; ?>/js/main.js?v=1.0.4"></script>

<script>
$(document).ready(function() {
    if ($('.datatable').length > 0) {
        $('.datatable').DataTable({
            language: {
                "decimal": "",
                "emptyTable": "Tidak ada data tersedia",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "loadingRecords": "Memuat...",
                "processing": "Memproses...",
                "search": "Cari:",
                "zeroRecords": "Tidak ditemukan data yang cocok",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            },
            pageLength: 10,
            responsive: true
        });
    }
});
</script>

<?php
$flash = Helper::flash();
if ($flash):
?>
<script>
    (function() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        Swal.fire({
            icon: '<?= $flash['type']; ?>',
            title: '<?= $flash['title']; ?>',
            text: '<?= $flash['message']; ?>',
            confirmButtonColor: '#2563EB',
            background: isDark ? '#1e293b' : '#ffffff',
            color: isDark ? '#f8fafc' : '#0f172a'
        });
    })();
</script>
<?php endif; ?>

</body>
</html>
