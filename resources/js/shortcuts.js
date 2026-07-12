export function initShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Prevent shortcuts from triggering if user is typing in an input/textarea
        // unless it's a specific modifier key combo (like Ctrl+S)
        const activeElement = document.activeElement;
        const isInput = activeElement.tagName === 'INPUT' || 
                        activeElement.tagName === 'TEXTAREA' || 
                        activeElement.isContentEditable;

        // --- CTRL + B : Toggle Sidebar ---
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
            e.preventDefault();
            const desktopSidebarBtn = document.getElementById("sidebar-toggle-btn");
            if (desktopSidebarBtn && window.getComputedStyle(desktopSidebarBtn).display !== 'none') {
                desktopSidebarBtn.click();
            } else {
                const mobileToggler = document.getElementById("sidebar-toggler");
                if (mobileToggler) mobileToggler.click();
            }
            return;
        }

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

        // --- ESC : Remove focus from input ---
        if (e.key === 'Escape' && isInput) {
            e.preventDefault();
            e.stopPropagation();
            activeElement.blur();
            // Fallback for some browsers that might re-focus immediately
            setTimeout(() => activeElement.blur(), 10);
            return;
        }

        // If user is typing in an input field, do not trigger single-key or Alt shortcuts
        if (isInput) return;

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
            switch (e.key) {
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
}
