export function initShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Prevent shortcuts from triggering if user is typing in an input/textarea
        // unless it's a specific modifier key combo (like Ctrl+S)
        const activeElement = document.activeElement;
        const isInput = activeElement.tagName === 'INPUT' || 
                        activeElement.tagName === 'TEXTAREA' || 
                        activeElement.isContentEditable;

        // --- CTRL + S : Save Form ---
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
            e.preventDefault(); // Prevent browser save dialog
            const uploadForm = document.getElementById('upload-form');
            if (uploadForm) {
                // Trigger form submission
                const submitBtn = uploadForm.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.click();
                } else {
                    uploadForm.submit();
                }
            }
            return;
        }

        // --- CTRL + SHIFT + A : Add Document ---
        if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key.toLowerCase() === 'a') {
            e.preventDefault();
            window.location.href = '/dokumen/create';
            return;
        }

        // --- ESC : Batal Mengetik / Tutup Dropdown ---
        if (e.key === 'Escape') {
            // Cancel typing (blur input)
            if (isInput) {
                activeElement.blur();
            }
            
            // Close any open Tom Select dropdowns manually just in case
            document.querySelectorAll('.tomselected').forEach(el => {
                if(el.tomselect) el.tomselect.blur();
            });

            return;
        }

        // If user is typing in an input field, block single-key shortcuts like '/' or '?'
        // but ALLOW modifier-based shortcuts (like Alt+F)
        if (isInput && !e.altKey && !e.ctrlKey && !e.metaKey) return;

        // --- ? or Shift + / : Cheat Sheet Modal ---
        if (e.key === '?') {
            e.preventDefault();
            const modalEl = document.getElementById('shortcutsModal');
            if (modalEl && window.bootstrap) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            }
            return;
        }

        // --- / : Global Search ---
        if (e.key === '/') {
            e.preventDefault();
            focusSearch();
            return;
        }

        // --- ALT + 1-4 : Navigation ---
        if (e.altKey && !e.ctrlKey && !e.shiftKey) {
            switch (e.key.toLowerCase()) {
                case '1':
                    e.preventDefault();
                    window.location.href = '/dashboard';
                    break;
                case '2':
                    e.preventDefault();
                    window.location.href = '/dokumen';
                    break;
                case '3':
                    e.preventDefault();
                    window.location.href = '/laporan';
                    break;
                case '4':
                    e.preventDefault();
                    window.location.href = '/aktivitas';
                    break;
                case '5':
                    e.preventDefault();
                    window.location.href = '/recycle-bin';
                    break;
                case 'f':
                    e.preventDefault();
                    const filterBtn = document.querySelector('[data-bs-target="#advancedFilter"], [data-bs-target="#laporanAdvancedFilter"]');
                    if (filterBtn) filterBtn.click();
                    break;
                case 'm':
                    e.preventDefault();
                    const sidebarToggler = document.getElementById('sidebar-toggler');
                    if (sidebarToggler) sidebarToggler.click();
                    break;
            }
        }
    });

    function focusSearch() {
        const searchInput = document.getElementById('search_input') || document.getElementById('laporan_search_input');
        if (searchInput) {
            searchInput.focus();
            // Optional: select the text in the input
            searchInput.select();
        }
    }

    // Auto-focus the first input or tom-select when an offcanvas is opened (e.g. via Alt+F)
    document.addEventListener('shown.bs.offcanvas', function (event) {
        const offcanvas = event.target;
        
        // Try to find a Tom Select input first
        const firstTomSelect = offcanvas.querySelector('.ts-wrapper .ts-control input');
        if (firstTomSelect) {
            firstTomSelect.focus();
            return;
        }

        // Fallback to normal input
        const firstInput = offcanvas.querySelector('input:not([type="hidden"]), select, textarea');
        if (firstInput) {
            firstInput.focus();
        }
    });
}

