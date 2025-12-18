<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('page_title', '') - GAPURA Undiksha</title>

    <!-- Favicon & Meta -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-undiksha.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- CSS Lokal -->
    <link rel="stylesheet" href="{{ asset('adminlte4/dist/css/adminlte.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Select2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">


    <!-- DataTables (Bootstrap 5 + Responsive) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    @stack('styles')

    <!-- jQuery (dibutuhkan untuk DataTables & Select2) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables Core -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Bootstrap 5 Adapter -->
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <!-- DataTables Responsive -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

    <div class="app-wrapper">

        {{-- HEADER --}}
        @include('layouts.header')

        {{-- SIDEBAR --}}
        @include('layouts.sidebar')

        @include('partials._toasts')

        {{-- MAIN CONTENT --}}
        <main class="app-main">
            <div class="app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </main>

        {{-- FOOTER --}}
        @include('layouts.footer')
    </div>

    @stack('styles')
    <style>
        /* --- styling seragam --- */
        .select2-container--bootstrap-5 .select2-selection--single {
            min-height: calc(2.5rem + 2px);
            padding: .375rem .75rem;
        }

        .select2-container--bootstrap-5 .select2-selection__rendered {
            line-height: 1.5;
        }

        /* === SIDEBAR FIX: label panjang tidak tembus keluar === */
        .app-sidebar {
            width: 260px;
        }

        /* bisa sesuaikan 240–280px */

        .sidebar-menu .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* span.label akan memotong teks panjang dengan ellipsis (...) */
        .sidebar-menu .nav-link .label {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // optional: gaya konsisten
        window.Toast = Swal?.mixin?.({
            toast: true,
            position: 'top-end',
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false,
        });
    </script>

</body>

@stack('scripts')
<!-- ✅ Tambahkan ini sekali saja -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 🔁 Inisialisasi global semua select dengan class js-select2
        $('.js-select2').each(function() {
            const $el = $(this);
            const $closestModal = $el.closest('.modal');

            const options = {
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $el.data('placeholder') || 'Pilih…',
                allowClear: true,
                minimumResultsForSearch: 0 // selalu tampilkan searchbox
            };

            if ($closestModal.length) options.dropdownParent = $closestModal;

            $el.select2(options);
        });

        // pastikan select2 di modal resize dengan benar
        $('.modal').on('shown.bs.modal', function() {
            $(this).find('.js-select2').each(function() {
                $(this).trigger('change.select2');
            });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.forEach(function(el) {
            new bootstrap.Tooltip(el)
        })
    })

    $(document).ready(function() {

        // Listener untuk form ganti role di header
        $(document).on('submit', '.form-switch-role', function(e) {
            e.preventDefault(); // Hentikan submit standar

            var form = $(this);
            var button = form.find('button[type="submit"]');
            var spinner = button.find('.spinner-border');

            // Nonaktifkan semua tombol & tampilkan spinner
            $('.form-switch-role button').prop('disabled', true);
            spinner.show();

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',

                success: function(response) {
                    // ================== PERUBAHAN DI SINI ==================
                    // Panggil fungsi toast global (dari _toasts.blade.php)
                    if (window.showGlobalToast) {
                        window.showGlobalToast(response.success || 'Role berhasil diganti!',
                            'success');
                    }
                    // ================== AKHIR PERUBAHAN ==================

                    // Reload halaman agar session baru (role/unit)
                    // dan menu sidebar ter-update
                    setTimeout(function() {
                        window.location.reload();
                    }, 800); // Beri jeda sedikit agar toast terbaca
                },

                error: function(xhr) {
                    var errorMsg = 'Gagal mengganti role.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    // ================== PERUBAHAN DI SINI ==================
                    // Panggil fungsi toast global (dari _toasts.blade.php)
                    if (window.showGlobalToast) {
                        window.showGlobalToast(errorMsg, 'danger');
                    }
                    // ================== AKHIR PERUBAHAN ==================

                    // Aktifkan lagi tombol-tombol
                    $('.form-switch-role button').prop('disabled', false);
                    // Kecuali tombol yang memang sudah 'active'
                    $('.form-switch-role .js-role-item.active').prop('disabled', true);
                    spinner.hide();
                }
            });
        });

    });
</script>

</html>
