<?php

$uri = service('uri');

$segment1 = $uri->getSegment(1);
$segment2 = $uri->getSegment(2);

// Menentukan menu aktif.
$isDashboard = ($segment1 === '' || $segment1 === 'dashboard');
$isJenis = ($segment1 === 'jenis');
$isPemasukan = ($segment1 === 'pemasukan');
$isPengeluaran = ($segment1 === 'pengeluaran');
$isLaporan = ($segment1 === 'laporan');

?>

<!-- Sidebar -->
<aside class="app-sidebar" id="appSidebar">

    <!-- Identitas Sidebar -->
    <div class="sidebar-brand">

        <div class="sidebar-brand-icon">
            <i class="fa-solid fa-wallet"></i>
        </div>

        <div class="sidebar-brand-text">
            <span>KEUANGAN APP</span>
            <small>Financial Management</small>
        </div>

    </div>


    <!-- Menu Navigasi -->
    <div class="sidebar-menu">

        <div class="sidebar-heading">
            MENU UTAMA
        </div>


        <!-- Dashboard -->
        <a href="<?= site_url('dashboard') ?>"
           class="sidebar-link <?= $isDashboard ? 'active' : '' ?>">

            <i class="fa-solid fa-gauge-high"></i>

            <span>Dashboard</span>

        </a>


        <div class="sidebar-heading mt-4">
            MASTER DATA
        </div>


        <!-- Data Jenis -->
        <a href="<?= site_url('jenis') ?>"
           class="sidebar-link <?= $isJenis ? 'active' : '' ?>">

            <i class="fa-solid fa-tags"></i>

            <span>Data Jenis</span>

        </a>


        <div class="sidebar-heading mt-4">
            TRANSAKSI
        </div>


        <!-- Pemasukan -->
        <a href="<?= site_url('pemasukan') ?>"
           class="sidebar-link <?= $isPemasukan ? 'active' : '' ?>">

            <i class="fa-solid fa-circle-arrow-down"></i>

            <span>Data Pemasukan</span>

        </a>


        <!-- Pengeluaran -->
        <a href="<?= site_url('pengeluaran') ?>"
           class="sidebar-link <?= $isPengeluaran ? 'active' : '' ?>">

            <i class="fa-solid fa-circle-arrow-up"></i>

            <span>Data Pengeluaran</span>

        </a>


        <div class="sidebar-heading mt-4">
            LAPORAN
        </div>


        <!-- Laporan Keuangan -->
        <a href="<?= site_url('laporan/keuangan') ?>"
           class="sidebar-link <?= $isLaporan && $segment2 === 'keuangan' ? 'active' : '' ?>">

            <i class="fa-solid fa-chart-pie"></i>

            <span>Laporan Keuangan</span>

        </a>


        <!-- Laporan Pemasukan -->
        <a href="<?= site_url('laporan/pemasukan') ?>"
           class="sidebar-link <?= $isLaporan && $segment2 === 'pemasukan' ? 'active' : '' ?>">

            <i class="fa-solid fa-file-invoice-dollar"></i>

            <span>Laporan Pemasukan</span>

        </a>


        <!-- Laporan Pengeluaran -->
        <a href="<?= site_url('laporan/pengeluaran') ?>"
           class="sidebar-link <?= $isLaporan && $segment2 === 'pengeluaran' ? 'active' : '' ?>">

            <i class="fa-solid fa-file-circle-minus"></i>

            <span>Laporan Pengeluaran</span>

        </a>


    </div>


    <!-- Informasi Sidebar -->
    <div class="sidebar-bottom">

        <div class="sidebar-info">

            <i class="fa-solid fa-shield-halved"></i>

            <div>
                <strong>Keuangan App</strong>
                <small>Sistem Pencatatan Keuangan</small>
            </div>

        </div>

    </div>

</aside>

<?php

$uri = service('uri');

$segment1 = $uri->getSegment(1);
$segment2 = $uri->getSegment(2);

// Menentukan menu aktif.
$isDashboard = ($segment1 === '' || $segment1 === 'dashboard');
$isJenis = ($segment1 === 'jenis');
$isPemasukan = ($segment1 === 'pemasukan');
$isPengeluaran = ($segment1 === 'pengeluaran');
$isLaporan = ($segment1 === 'laporan');

?>

<!-- Sidebar -->
<aside class="app-sidebar" id="appSidebar">

    <!-- Identitas Sidebar -->
    <div class="sidebar-brand">

        <div class="sidebar-brand-icon">
            <i class="fa-solid fa-wallet"></i>
        </div>

        <div class="sidebar-brand-text">
            <span>KEUANGAN APP</span>
            <small>Financial Management</small>
        </div>

    </div>


    <!-- Menu Navigasi -->
    <div class="sidebar-menu">

        <div class="sidebar-heading">
            MENU UTAMA
        </div>


        <!-- Dashboard -->
        <a href="<?= site_url('dashboard') ?>"
           class="sidebar-link <?= $isDashboard ? 'active' : '' ?>">

            <i class="fa-solid fa-gauge-high"></i>

            <span>Dashboard</span>

        </a>


        <div class="sidebar-heading mt-4">
            MASTER DATA
        </div>


        <!-- Data Jenis -->
        <a href="<?= site_url('jenis') ?>"
           class="sidebar-link <?= $isJenis ? 'active' : '' ?>">

            <i class="fa-solid fa-tags"></i>

            <span>Data Jenis</span>

        </a>


        <div class="sidebar-heading mt-4">
            TRANSAKSI
        </div>


        <!-- Pemasukan -->
        <a href="<?= site_url('pemasukan') ?>"
           class="sidebar-link <?= $isPemasukan ? 'active' : '' ?>">

            <i class="fa-solid fa-circle-arrow-down"></i>

            <span>Data Pemasukan</span>

        </a>


        <!-- Pengeluaran -->
        <a href="<?= site_url('pengeluaran') ?>"
           class="sidebar-link <?= $isPengeluaran ? 'active' : '' ?>">

            <i class="fa-solid fa-circle-arrow-up"></i>

            <span>Data Pengeluaran</span>

        </a>


        <div class="sidebar-heading mt-4">
            LAPORAN
        </div>


        <!-- Laporan Keuangan -->
        <a href="<?= site_url('laporan/keuangan') ?>"
           class="sidebar-link <?= $isLaporan && $segment2 === 'keuangan' ? 'active' : '' ?>">

            <i class="fa-solid fa-chart-pie"></i>

            <span>Laporan Keuangan</span>

        </a>


        <!-- Laporan Pemasukan -->
        <a href="<?= site_url('laporan/pemasukan') ?>"
           class="sidebar-link <?= $isLaporan && $segment2 === 'pemasukan' ? 'active' : '' ?>">

            <i class="fa-solid fa-file-invoice-dollar"></i>

            <span>Laporan Pemasukan</span>

        </a>


        <!-- Laporan Pengeluaran -->
        <a href="<?= site_url('laporan/pengeluaran') ?>"
           class="sidebar-link <?= $isLaporan && $segment2 === 'pengeluaran' ? 'active' : '' ?>">

            <i class="fa-solid fa-file-circle-minus"></i>

            <span>Laporan Pengeluaran</span>

        </a>


    </div>


    <!-- Informasi Sidebar -->
    <div class="sidebar-bottom">

        <div class="sidebar-info">

            <i class="fa-solid fa-shield-halved"></i>

            <div>
                <strong>Keuangan App</strong>
                <small>Sistem Pencatatan Keuangan</small>
            </div>

        </div>

    </div>

</aside>
