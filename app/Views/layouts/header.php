<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?= csrf_hash() ?>">

    <title>
        <?= esc($title ?? 'Aplikasi Pencatatan Keuangan') ?>
        - Keuangan App
    </title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">

    <!-- DataTables Bootstrap 5 CSS -->
    <link
        href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css"
        rel="stylesheet">

    <!-- CSS Aplikasi -->
    <link
        href="<?= base_url('assets/css/app.css') ?>"
        rel="stylesheet">

    <link
        href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap5.min.css"
        rel="stylesheet">

</head>

<body>

    <!-- Navbar Utama -->
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar">

        <div class="container-fluid">

            <!-- Tombol Sidebar -->
            <button
                class="btn btn-outline-light me-3"
                type="button"
                id="sidebarToggle"
                aria-label="Buka atau tutup sidebar">

                <i class="fa-solid fa-bars"></i>

            </button>


            <!-- Logo dan Nama Aplikasi -->
            <a class="navbar-brand fw-bold"
               href="<?= site_url('dashboard') ?>">

                <i class="fa-solid fa-wallet me-2"></i>

                KEUANGAN APP

            </a>


            <!-- Informasi Navbar -->
            <div class="ms-auto d-flex align-items-center">

                <span class="navbar-text text-white">

                    <i class="fa-regular fa-calendar-days me-2"></i>

                    <?= date('d-m-Y') ?>

                </span>

            </div>

        </div>

    </nav>
</body>
</html>
