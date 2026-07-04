export function initSipsrFilters() {
    // 1. Per Page Update
    window.updatePerPage = function(val) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', val);
        url.searchParams.delete('page');
        window.location.href = url.toString();
    };

    // 2. Generic Date Range Setter
    window.setDateRange = function(daysBack, daysForward, startInputId = 'tanggal_dari', endInputId = 'tanggal_sampai') {
        const today = new Date();
        
        const start = new Date(today);
        start.setDate(today.getDate() - daysBack);
        
        const end = new Date(today);
        end.setDate(today.getDate() + daysForward);
        
        // Pad month and day
        const startMonth = String(start.getMonth() + 1).padStart(2, '0');
        const startDay = String(start.getDate()).padStart(2, '0');
        const endMonth = String(end.getMonth() + 1).padStart(2, '0');
        const endDay = String(end.getDate()).padStart(2, '0');

        const startStr = `${start.getFullYear()}-${startMonth}-${startDay}`;
        const endStr = `${end.getFullYear()}-${endMonth}-${endDay}`;
        
        const startInput = document.getElementById(startInputId);
        const endInput = document.getElementById(endInputId);
        
        if (startInput) startInput.value = startStr;
        if (endInput) endInput.value = endStr;
        
        updatePresetActiveState(daysBack);
    };

    // 3. Preset Active State
    window.updatePresetActiveState = function(daysBack) {
        document.querySelectorAll('.preset-btn').forEach(btn => {
            btn.classList.remove('active', 'btn-primary');
            btn.classList.add('btn-outline-primary');
        });
        
        let targetBtn = null;
        if (daysBack === 0) targetBtn = document.getElementById('preset-today');
        else if (daysBack === 7) targetBtn = document.getElementById('preset-7d');
        else if (daysBack === 30) targetBtn = document.getElementById('preset-30d');
        
        if (targetBtn) {
            targetBtn.classList.remove('btn-outline-primary');
            targetBtn.classList.add('active', 'btn-primary');
        }
    };

    // 4. Form Validation for Date Ranges
    const filterForms = document.querySelectorAll('.sipsr-filter-form');
    filterForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const startInput = this.querySelector('input[name="tanggal_dari"]');
            const endInput = this.querySelector('input[name="tanggal_sampai"]');
            
            if (startInput && endInput && startInput.value && endInput.value) {
                if (new Date(startInput.value) > new Date(endInput.value)) {
                    e.preventDefault();
                    e.stopPropagation(); // prevent global loading state
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.classList.remove('is-loading');
                    }
                    alert('Tanggal Akhir tidak boleh lebih kecil dari Tanggal Awal.');
                }
            }
        });
    });

    // 5. Generic Real-Time AJAX Search
    const searchInputs = document.querySelectorAll('.sipsr-ajax-search');
    searchInputs.forEach(searchInput => {
        let searchTimeout = null;
        searchInput.addEventListener('input', function(e) {
            const form = this.closest('form');
            if (!form) return;
            
            const searchIcon = this.parentElement.querySelector('.bi-search, .bi-hourglass-split');
            
            if (searchIcon) {
                searchIcon.classList.remove('bi-search');
                searchIcon.classList.add('bi-hourglass-split', 'text-primary');
            }
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const url = new URL(form.action || window.location.href);
                const formData = new FormData(form);
                
                // Add query params
                for (let [key, value] of formData.entries()) {
                    if (value) {
                        url.searchParams.append(key, value);
                    }
                }
                
                // Add ajax flag
                url.searchParams.append('ajax', '1');
                
                // Keep current per_page if exists in URL
                const currentUrl = new URL(window.location.href);
                if (currentUrl.searchParams.has('per_page')) {
                    url.searchParams.set('per_page', currentUrl.searchParams.get('per_page'));
                }
                
                const tableContainerId = this.dataset.tableContainer || 'table-container';
                const tableContainer = document.getElementById(tableContainerId);
                
                if (tableContainer) {
                    tableContainer.style.opacity = '0.5';
                    tableContainer.style.pointerEvents = 'none';
                }
                
                fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    if (tableContainer) {
                        tableContainer.innerHTML = html;
                        tableContainer.style.opacity = '1';
                        tableContainer.style.pointerEvents = 'auto';
                    }
                })
                .catch(error => {
                    console.error('Error fetching search results:', error);
                })
                .finally(() => {
                    if (tableContainer) {
                        tableContainer.style.opacity = '1';
                        tableContainer.style.pointerEvents = 'auto';
                    }
                    if (searchIcon) {
                        searchIcon.classList.remove('bi-hourglass-split', 'text-primary');
                        searchIcon.classList.add('bi-search');
                    }
                    
                    // Re-bind bulk actions if they exist in the new HTML
                    if (typeof window.updateBulkActions === 'function') {
                        window.updateBulkActions();
                    }
                    const selectAll = document.getElementById("selectAllCheckbox");
                    if (selectAll) selectAll.checked = false;
                });
            }, 500);
        });
    });
}
