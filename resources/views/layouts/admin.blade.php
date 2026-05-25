<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SI-RT') }} - @yield('title', 'Dashboard')</title>

        <!-- Favicon -->
        @if(!empty($app_settings['app_favicon']))
            <link rel="icon" type="image/png" href="{{ asset($app_settings['app_favicon']) }}">
        @endif

        <!-- PWA -->
        @include('layouts.partials.pwa-meta')

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Select2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <!-- Cropper.js CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" rel="stylesheet" />

        <!-- DataTables CSS -->
        <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet" />
        <style>
            /* DataTables Tailwind Override */
            .dataTables_wrapper {
                font-family: inherit;
            }
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                padding: 0.75rem 0;
                font-size: 0.875rem;
                color: #6b7280;
            }
            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
                padding: 0.5rem 0.75rem;
                margin-left: 0.5rem;
            }
            .dataTables_wrapper .dataTables_length select {
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
                padding: 0.25rem 2rem 0.25rem 0.5rem;
            }
            table.dataTable thead th {
                background: #f9fafb;
                border-bottom: 2px solid #e5e7eb !important;
                font-weight: 600;
                font-size: 0.75rem;
                text-transform: uppercase;
                color: #6b7280;
                padding: 0.75rem 1rem !important;
            }
            table.dataTable tbody td {
                padding: 0.75rem 1rem !important;
                border-bottom: 1px solid #f3f4f6 !important;
            }
            table.dataTable tbody tr:hover {
                background: #f9fafb !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                border: 1px solid #e5e7eb !important;
                border-radius: 0.375rem !important;
                padding: 0.375rem 0.75rem !important;
                margin: 0 0.125rem !important;
                background: white !important;
                color: #374151 !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #f3f4f6 !important;
                border-color: #d1d5db !important;
                color: #111827 !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: #3b82f6 !important;
                border-color: #3b82f6 !important;
                color: white !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }
            table.dataTable thead .sorting:before,
            table.dataTable thead .sorting:after,
            table.dataTable thead .sorting_asc:before,
            table.dataTable thead .sorting_asc:after,
            table.dataTable thead .sorting_desc:before,
            table.dataTable thead .sorting_desc:after {
                opacity: 0.5;
            }
            table.dataTable thead .sorting_asc:before,
            table.dataTable thead .sorting_desc:after {
                opacity: 1;
                color: #3b82f6;
            }
            /* Hide default Laravel pagination when using DataTables */
            .datatable-wrapper + .pagination-wrapper,
            .datatable ~ .px-4.py-3 {
                display: none;
            }

            /* Modern Theme Overrides */
            body {
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
                min-height: 100vh;
            }

            /* Glassmorphism & Cards */
            .glass-card, .bg-white {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.5);
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
                border-radius: 1rem; /* rounded-2xl */
            }

            /* Sidebar Modernization */
            aside {
                background: rgba(255, 255, 255, 0.95) !important;
                border-right: 1px solid rgba(226, 232, 240, 0.8) !important;
            }

            /* Select2 Modernization */
            .select2-container {
                width: 100% !important;
            }
            .select2-container .select2-selection--single {
                height: 46px !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 0.75rem !important;
                background-color: #f8fafc !important;
                display: flex !important;
                align-items: center !important;
                padding-left: 1rem !important;
                transition: all 0.2s;
            }
            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 44px !important;
                font-size: 1rem !important;
                color: #374151 !important;
                padding-left: 0 !important;
            }
            .select2-container--default .select2-selection--single .select2-selection__placeholder {
                color: #9ca3af !important;
            }
            .select2-container--default .select2-selection--single:focus,
            .select2-container--default.select2-container--focus .select2-selection--single {
                border-color: #3b82f6 !important;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
                outline: none !important;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 44px !important;
                right: 12px !important;
            }
            .select2-dropdown {
                border-radius: 0.75rem !important;
                border-color: #e2e8f0 !important;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
                margin-top: 4px !important;
            }
            .select2-results__option {
                padding: 10px 16px !important;
                font-size: 0.95rem !important;
            }
            .select2-container--default .select2-results__option--highlighted[aria-selected] {
                background-color: #3b82f6 !important;
            }
            .select2-search--dropdown .select2-search__field {
                border-radius: 0.5rem !important;
                border-color: #e2e8f0 !important;
                padding: 10px 12px !important;
                font-size: 0.95rem !important;
            }
            /* Mobile select2 */
            @media (max-width: 768px) {
                .select2-container .select2-selection--single {
                    height: 50px !important;
                }
                .select2-container--default .select2-selection--single .select2-selection__rendered {
                    line-height: 48px !important;
                    font-size: 1rem !important;
                }
                .select2-container--default .select2-selection--single .select2-selection__arrow {
                    height: 48px !important;
                }
            }

            /* Form Inputs */
            input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="date"], select, textarea {
                border-radius: 0.75rem !important;
                border-color: #e2e8f0 !important;
                background-color: #f8fafc !important;
                padding-top: 0.75rem !important;
                padding-bottom: 0.75rem !important;
            }
            input:focus, select:focus, textarea:focus {
                border-color: #6366f1 !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
            }
        </style>

        <!-- Flatpickr CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            // Global Delete Confirmation
            document.addEventListener('DOMContentLoaded', function() {
                const deleteForms = document.querySelectorAll('form[data-confirm-delete="true"]');
                deleteForms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const title = this.getAttribute('data-title') || 'Apakah Anda yakin?';
                        const text = this.getAttribute('data-text') || 'Data yang dihapus tidak dapat dikembalikan!';

                        Swal.fire({
                            title: title,
                            text: text,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                this.submit();
                            }
                        });
                    });
                });
            });
        </script>

        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-50" x-data="{ sidebarOpen: false }">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            @include('layouts.partials.sidebar')

            <!-- Main Content -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                <!-- Top Navbar -->
                @include('layouts.partials.navbar')

                <!-- Page Content -->
                <main class="flex-1 p-4 md:p-6 lg:p-8">
                    <!-- Breadcrumb -->
                    @hasSection('breadcrumb')
                        <nav class="mb-4 text-sm text-gray-500">
                            @yield('breadcrumb')
                        </nav>
                    @endif

                    <!-- Flash Messages (Handled by SweetAlert) -->
                    @if(session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: "{{ session('success') }}",
                                    timer: 3000,
                                    showConfirmButton: false,
                                    toast: true,
                                    position: 'top-end'
                                });
                            });
                        </script>
                    @endif

                    @if(session('error'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: "{{ session('error') }}",
                                    showConfirmButton: true,
                                    position: 'center'
                                });
                            });
                        </script>
                    @endif

                    <!-- Page Header -->
                    @hasSection('header')
                        <div class="mb-6">
                            <h1 class="text-2xl font-bold text-gray-900">@yield('header')</h1>
                            @hasSection('subheader')
                                <p class="mt-1 text-sm text-gray-500">@yield('subheader')</p>
                            @endif
                        </div>
                    @endif

                    <!-- Main Content Slot -->
                    @yield('content')
                </main>

                <!-- Footer -->
                <footer class="py-4 px-6 border-t border-gray-200 bg-white">
                    <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                        <span>© {{ date('Y') }} SI-RT - Sistem Informasi RT</span>
                        <span>v1.0.0</span>
                    </div>
                </footer>
            </div>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden">
        </div>

        <!-- Loading Overlay -->
        <x-loading-overlay />

        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Flatpickr JS -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
        <!-- Cropper.js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
        @endif

        @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
            });
        </script>
        @endif

        @if($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Error!',
                html: `<ul class="text-left text-sm">@foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach</ul>`,
            });
        </script>
        @endif

        <script>
            $(document).ready(function() {
                // Initialize Select2 (Exclude SweetAlert2 inputs)
                $('select:not(.swal2-select):not([data-no-select2])').select2({
                    width: '100%',
                    placeholder: "Pilih..."
                });

                const formatRupiah = (value) => {
                    const digits = value.replace(/[^0-9]/g, '');
                    if (!digits) return '';
                    return 'Rp ' + digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                };

                const applyCurrencyFormat = (input) => {
                    input.value = formatRupiah(input.value);
                };

                $('.currency-input').each(function() {
                    applyCurrencyFormat(this);
                });

                $(document).on('input', '.currency-input', function() {
                    applyCurrencyFormat(this);
                });

                // Initialize Flatpickr
                flatpickr(".datepicker", {
                    locale: "id",
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "j F Y",
                });

                // Initialize DataTables for all tables with class 'datatable'
                if ($.fn.DataTable) {
                    $('.datatable').each(function() {
                        var $table = $(this);
                        var $tbody = $table.find('tbody');
                        var $headerCols = $table.find('thead tr:first th').length;
                        var $dataRows = $tbody.find('tr').filter(function() {
                            // Exclude rows with colspan (empty state rows)
                            return $(this).find('td[colspan]').length === 0;
                        });

                        // Only initialize if table has proper structure and data rows
                        if (!$.fn.DataTable.isDataTable(this) && $headerCols > 0 && $dataRows.length > 0) {
                            try {
                                $table.DataTable({
                                    language: {
                                        search: "Cari:",
                                        lengthMenu: "Tampilkan _MENU_ data",
                                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                                        infoEmpty: "Tidak ada data",
                                        infoFiltered: "(disaring dari _MAX_ total data)",
                                        zeroRecords: "Tidak ada data yang cocok",
                                        paginate: {
                                            first: "Awal",
                                            last: "Akhir",
                                            next: "›",
                                            previous: "‹"
                                        }
                                    },
                                    pageLength: 25,
                                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                                    order: [],
                                    columnDefs: [
                                        { orderable: false, targets: 'no-sort' }
                                    ]
                                });
                            } catch (e) {
                                console.warn('DataTable initialization skipped for table:', e.message);
                            }
                        }
                    });
                }
            });
        </script>

        @stack('scripts')
    </body>
</html>
