<!-- Footer -->
<footer class="app-footer">

    <div class="footer-left">
        <span>&copy; <?= date('Y') ?> Keuangan App.</span>
        <span>All Rights Reserved.</span>
    </div>

    <div class="footer-right">
        <span>Sistem Pencatatan Keuangan</span>
    </div>

</footer>

<!-- Menutup main dan app-wrapper -->
</main>
</div>


<!-- Tempat notifikasi flashdata -->
<div
    id="flashMessages"
    hidden
    data-success="<?= esc(session()->getFlashdata('success') ?? '', 'attr') ?>"
    data-error="<?= esc(session()->getFlashdata('error') ?? '', 'attr') ?>"
    data-warning="<?= esc(session()->getFlashdata('warning') ?? '', 'attr') ?>">
</div>


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.all.min.js"></script>

<!-- JavaScript Aplikasi -->
<script src="<?= base_url('assets/js/app.js') ?>"></script>

<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.bootstrap5.min.js"></script>
</body>
</html>