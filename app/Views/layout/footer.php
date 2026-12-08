    <!-- Footer -->
    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Tugas Pemrograman Web</div>
        <strong>&copy; <?= date('Y') ?> <?= esc($mahasiswa['nama']) ?> (NIM <?= esc($mahasiswa['nim']) ?>).</strong>
        Dibuat dengan CodeIgniter 4 &amp; AdminLTE.
    </footer>
</div><!-- /.app-wrapper -->

<!-- Urutan JS: OverlayScrollbars -> Bootstrap bundle (termasuk Popper) -> AdminLTE -->
<script src="<?= base_url('assets/adminlte/plugins/overlayscrollbars/js/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
<script>
    // Mengaktifkan scrollbar kustom pada sidebar
    document.addEventListener('DOMContentLoaded', function () {
        var sidebarWrapper = document.querySelector('.sidebar-wrapper');
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal !== 'undefined' && OverlayScrollbarsGlobal.OverlayScrollbars) {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
            });
        }
    });
</script>
</body>
</html>
