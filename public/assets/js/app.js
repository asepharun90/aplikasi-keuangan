'use strict';

/* =====================================================
   APLIKASI PENCATATAN KEUANGAN
   MAIN JAVASCRIPT
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* =================================================
       1. SIDEBAR TOGGLE
    ================================================= */

    const sidebarToggle = document.getElementById('sidebarToggle');

    const sidebarBackdrop = document.getElementById(
        'sidebarBackdrop'
    );

    const mobileScreen = window.matchMedia(
        '(max-width: 991.98px)'
    );


    function closeMobileSidebar() {
        document.body.classList.remove('sidebar-open');
    }


    if (sidebarToggle) {

        sidebarToggle.addEventListener('click', function () {

            if (mobileScreen.matches) {

                document.body.classList.toggle('sidebar-open');

            } else {

                document.body.classList.toggle(
                    'sidebar-collapsed'
                );

            }

        });

    }


    if (sidebarBackdrop) {

        sidebarBackdrop.addEventListener('click', function () {

            closeMobileSidebar();

        });

    }


    // Tutup sidebar mobile jika ukuran layar berubah.
    mobileScreen.addEventListener('change', function () {

        closeMobileSidebar();

    });


    // Tutup sidebar setelah memilih menu pada perangkat mobile.
    document.querySelectorAll('.sidebar-link').forEach(
        function (link) {

            link.addEventListener('click', function () {

                if (mobileScreen.matches) {
                    closeMobileSidebar();
                }

            });

        }
    );


    /* =================================================
       2. DATATABLES
    ================================================= */

    if (
        typeof jQuery !== 'undefined' &&
        jQuery.fn.DataTable
    ) {

        jQuery('.datatable').each(function () {

            if (!jQuery.fn.DataTable.isDataTable(this)) {

                jQuery(this).DataTable({

                    pageLength: 10,

                    lengthMenu: [
                        [10, 25, 50, 100],
                        [10, 25, 50, 100]
                    ],

                    ordering: true,

                    searching: true,

                    responsive: true,

                    language: {

                        search: 'Cari:',

                        lengthMenu: 'Tampilkan _MENU_ data',

                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',

                        infoEmpty: 'Tidak ada data tersedia',

                        zeroRecords: 'Data tidak ditemukan',

                        emptyTable: 'Belum ada data',

                        paginate: {

                            first: 'Pertama',

                            last: 'Terakhir',

                            next: 'Berikutnya',

                            previous: 'Sebelumnya'

                        }

                    }

                });

            }

        });

    }


    /* =================================================
       3. NOTIFIKASI FLASHDATA
    ================================================= */

    const flashMessages = document.getElementById(
        'flashMessages'
    );


    if (
        flashMessages &&
        typeof Swal !== 'undefined'
    ) {

        const success = flashMessages.dataset.success;

        const error = flashMessages.dataset.error;

        const warning = flashMessages.dataset.warning;


        if (success) {

            Swal.fire({

                icon: 'success',

                title: 'Berhasil',

                text: success,

                confirmButtonColor: '#2563eb',

                timer: 2500,

                timerProgressBar: true

            });

        } else if (error) {

            Swal.fire({

                icon: 'error',

                title: 'Gagal',

                text: error,

                confirmButtonColor: '#dc3545'

            });

        } else if (warning) {

            Swal.fire({

                icon: 'warning',

                title: 'Perhatian',

                text: warning,

                confirmButtonColor: '#2563eb'

            });

        }

    }


    /* =================================================
       4. KONFIRMASI PENGHAPUSAN
    ================================================= */

    document.querySelectorAll(
        'form[data-confirm]'
    ).forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            const message = form.dataset.confirm ||
                'Apakah Anda yakin ingin menghapus data ini?';


            if (typeof Swal === 'undefined') {

                if (window.confirm(message)) {
                    form.submit();
                }

                return;

            }


            Swal.fire({

                title: 'Konfirmasi Penghapusan',

                text: message,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Ya, Hapus',

                cancelButtonText: 'Batal'

            }).then(function (result) {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });

    });


});
