<!-- Header dan Navbar -->
<?= $this->include('layouts/header') ?>


<!-- Wrapper Utama -->
<div class="app-wrapper">

    <!-- Sidebar -->
    <?= $this->include('layouts/sidebar') ?>


    <!-- Backdrop untuk Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>


    <!-- Konten Utama -->
    <main class="main-content" id="mainContent">

        <div class="content-wrapper">

            <!-- Judul Halaman -->
            <div class="page-header">

                <div>
                    <h4 class="page-title">
                        <?= esc($title ?? 'Dashboard') ?>
                    </h4>

                    <p class="page-subtitle">
                        Selamat datang di Aplikasi Pencatatan Keuangan.
                    </p>
                </div>

            </div>


            <!-- Konten Dinamis -->
            <?= $this->renderSection('content') ?>


        </div>


        <!-- Footer dan JavaScript -->
        <?= $this->include('layouts/footer') ?>


    </main>

</div>
