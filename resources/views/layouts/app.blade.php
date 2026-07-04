<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"
    />
    <meta
        name="description"
        content="ArsiPSR - Sistem Informasi Pengarsipan PSR Tanaman PTPN IV Regional IV"
    />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield ('title', 'ArsiPSR')</title>
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png" />
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet" />
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Restrict dropdown wrapper width in tables to prevent accidental hover */
        td .dropdown {
            display: inline-block;
        }
        /* Fix z-index stacking for offcanvas filter cards */
        .offcanvas-body .card:nth-child(1) { z-index: 10; }
        .offcanvas-body .card:nth-child(2) { z-index: 9; }
        .offcanvas-body .card:nth-child(3) { z-index: 8; }
        .offcanvas-body .card:nth-child(4) { z-index: 7; }
        .offcanvas-body .card:nth-child(5) { z-index: 6; }
        .offcanvas-body .card:nth-child(6) { z-index: 5; }
        .offcanvas-body .card:nth-child(7) { z-index: 4; }
        /* Hide TomSelect placeholder when focused/opened */
        .ts-wrapper.focus .ts-control input::placeholder {
            color: transparent !important;
        }
    </style>
</head>
<body>
    <div class="d-flex vh-100 overflow-hidden">
        {{-- Sidebar --}}
        @include ('components.sidebar')

        {{-- Main Content Area --}}
        <div class="d-flex flex-column flex-grow-1 overflow-hidden">
            {{-- Navbar --}}
            @include ('components.navbar')

            {{-- Page Content --}}
            <main class="flex-grow-1 overflow-auto bg-body-secondary">
                <div class="container-fluid p-4">
                    @yield ('content')
                </div>
            </main>
        </div>
    </div>

    {{-- Toast Container --}}
    @include ('components.toast')

    {{-- Modals and Offcanvas --}}
    @yield ('modals')

    @stack ('scripts')

    {{-- Tom Select --}}
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.tom-select').forEach(function (el) {
                if (el.tomselect) return;
                let ts = new TomSelect(el, {
                    create: false,
                    placeholder: el.getAttribute('data-placeholder') || 'Pilih...',
                });
                
                // Buka otomatis saat hover (hanya perangkat mouse)
                if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
                    let tsTimeout;
                    ts.wrapper.addEventListener('mouseenter', () => {
                        clearTimeout(tsTimeout);
                        if (!ts.isOpen) ts.open();
                    });
                    ts.wrapper.addEventListener('mouseleave', () => {
                        // Tutup jika mouse keluar, kecuali pengguna sedang mengetik (input text terisi)
                        tsTimeout = setTimeout(() => {
                            if (ts.isOpen && ts.control_input.value === '') {
                                ts.blur();
                            }
                        }, 300);
                    });
                }
            });

            // Bootstrap Dropdown Hover Logic (with Popper.js)
            if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
                document.querySelectorAll('.dropdown').forEach(function (dropdownWrapper) {
                    let toggleBtn = dropdownWrapper.querySelector('[data-bs-toggle="dropdown"]');
                    if (toggleBtn) {
                        let bsDropdown = bootstrap.Dropdown.getOrCreateInstance(toggleBtn);
                        let bsTimeout;
                        dropdownWrapper.addEventListener('mouseenter', function () {
                            clearTimeout(bsTimeout);
                            bsDropdown.show();
                        });
                        dropdownWrapper.addEventListener('mouseleave', function () {
                            bsTimeout = setTimeout(() => {
                                bsDropdown.hide();
                                toggleBtn.blur();
                            }, 150);
                        });
                    }
                });
            }

            // Advanced Filter Offcanvas Hover Logic
            if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
                let offcanvasTimeout;
                document.querySelectorAll('[data-bs-toggle="offcanvas"][data-bs-target="#advancedFilter"], [data-bs-toggle="offcanvas"][data-bs-target="#laporanAdvancedFilter"]').forEach(function (btn) {
                    let targetSelector = btn.getAttribute('data-bs-target');
                    let offcanvasElement = document.querySelector(targetSelector);
                    if (offcanvasElement) {
                        let bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement) || new bootstrap.Offcanvas(offcanvasElement);
                        
                        btn.addEventListener('mouseenter', function () {
                            clearTimeout(offcanvasTimeout);
                            offcanvasTimeout = setTimeout(() => {
                                bsOffcanvas.show();
                            }, 500);
                        });

                        btn.addEventListener('mouseleave', function () {
                            clearTimeout(offcanvasTimeout);
                            offcanvasTimeout = setTimeout(() => {
                                bsOffcanvas.hide();
                            }, 500);
                        });

                        offcanvasElement.addEventListener('mouseenter', function () {
                            clearTimeout(offcanvasTimeout);
                        });

                        offcanvasElement.addEventListener('mouseleave', function () {
                            clearTimeout(offcanvasTimeout);
                            offcanvasTimeout = setTimeout(() => {
                                bsOffcanvas.hide();
                            }, 500);
                        });

                        btn.addEventListener('click', function () {
                            clearTimeout(offcanvasTimeout);
                        });
                    }
                });
            }

            // Global Form Submit Loading State
            document.addEventListener("submit", function (e) {
                const form = e.target;
                if (form.tagName === "FORM" && !form.target) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    // Prevent applying to forms that handle their own loading or should not be disabled
                    if (submitBtn && !submitBtn.classList.contains('no-loading')) {
                        // Disable after a slight delay to ensure form submits successfully
                        submitBtn.classList.add("is-loading");
                        setTimeout(() => {
                            submitBtn.disabled = true;
                        }, 50);
                    }
                }
            });
        });
    </script>
</body>
</html>
