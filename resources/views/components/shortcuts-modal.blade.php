<div class="modal fade" id="shortcutsModal" tabindex="-1" aria-labelledby="shortcutsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 pb-3">
                <h5 class="modal-title fw-bold d-flex align-items-center" id="shortcutsModalLabel">
                    <i class="bi bi-keyboard text-sipsr-primary me-2 fs-4"></i>
                    Keyboard Shortcuts
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-0 px-4 pb-4">
                <p class="text-muted mb-4 small">Gunakan jalan pintas keyboard berikut untuk mempercepat navigasi dan aksi di aplikasi.</p>
                
                <div class="row g-4">
                    {{-- Navigasi --}}
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Navigasi Halaman</h6>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Buka/Tutup Sidebar</span>
                                <div><kbd>Ctrl</kbd> + <kbd>B</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Dashboard</span>
                                <div><kbd>Alt</kbd> + <kbd>1</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Daftar Dokumen</span>
                                <div><kbd>Alt</kbd> + <kbd>2</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Laporan</span>
                                <div><kbd>Alt</kbd> + <kbd>3</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Log Aktivitas</span>
                                <div><kbd>Alt</kbd> + <kbd>4</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Recycle Bin</span>
                                <div><kbd>Alt</kbd> + <kbd>5</kbd></div>
                            </li>
                        </ul>
                    </div>

                    {{-- Aksi --}}
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Pencarian & Aksi</h6>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Pencarian Global</span>
                                <div><kbd>/</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Filter Lanjutan</span>
                                <div><kbd>Alt</kbd> + <kbd>F</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Upload Dokumen Baru</span>
                                <div><kbd>Ctrl</kbd> + <kbd>Shift</kbd> + <kbd>A</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Simpan Dokumen</span>
                                <div><kbd>Ctrl</kbd> + <kbd>S</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1">
                                <span class="text-muted">Keluar dari Input/Pencarian</span>
                                <div><kbd>Esc</kbd></div>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-1 mt-2">
                                <span class="text-muted">Tampilkan Bantuan Ini</span>
                                <div><kbd>?</kbd></div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
