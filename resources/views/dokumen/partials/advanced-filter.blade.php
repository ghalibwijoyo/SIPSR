<div
    class="offcanvas offcanvas-end"
    tabindex="-1"
    id="advancedFilter"
    aria-labelledby="advancedFilterLabel"
>
    <div class="offcanvas-header bg-light border-bottom">
        <h5 class="offcanvas-title fw-bold" id="advancedFilterLabel">
            <i class="bi bi-sliders me-2 text-sipsr-primary"></i>Filter
            Lanjutan
        </h5>
        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Tutup filter lanjutan"
        ></button>
    </div>
    <form
        method="GET"
        action="{{ route('dokumen.index') }}"
        id="advancedFilterForm"
        class="d-flex flex-column flex-grow-1 overflow-hidden"
    >
        <input type="hidden" name="_filter" value="1">
        <div class="offcanvas-body overflow-y-auto">
            <!-- Preserve search if any -->
            <input
                type="hidden"
                name="search"
                value="{{ request('search') }}"
            />

            <!-- Category -->
            <div class="card bg-success-subtle border-0 mb-3">
                <div class="card-body p-3">
                    <label
                        for="category_filter"
                        class="form-label small fw-bold"
                        >Kategori Dokumen</label
                    >
                    <select
                        name="category_id[]"
                        id="category_filter"
                        class="form-select tom-select"
                        aria-label="Filter berdasarkan kategori dokumen"
                        data-placeholder="Pilih Kategori"
                        multiple
                    >
                        @foreach ($categories as $cat)
                            <option
                                value="{{ $cat->id }}"
                                {{ in_array($cat->id, (array)request('category_id', [])) ? 'selected' : '' }}
                            >
                                {{ $cat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Bank -->
            <div class="card bg-info-subtle border-0 mb-3">
                <div class="card-body p-3">
                    <label for="bank_filter" class="form-label small fw-bold"
                        >Bank</label
                    >
                    <select
                        name="bank_id[]"
                        id="bank_filter"
                        class="form-select tom-select"
                        aria-label="Filter berdasarkan bank"
                        data-placeholder="Pilih Bank"
                        multiple
                    >
                        @foreach ($banks as $bank)
                            <option
                                value="{{ $bank->id }}"
                                {{ in_array($bank->id, (array)request('bank_id', [])) ? 'selected' : '' }}
                            >
                                {{ $bank->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Uploader -->
            <div class="card bg-warning-subtle border-0 mb-3">
                <div class="card-body p-3">
                    <label
                        for="uploader_filter"
                        class="form-label small fw-bold"
                        >Pengunggah (Uploader)</label
                    >
                    <select
                        name="uploader_id[]"
                        id="uploader_filter"
                        class="form-select tom-select"
                        aria-label="Filter berdasarkan pengunggah dokumen"
                        data-placeholder="Pilih Pengguna"
                        multiple
                    >
                        @foreach ($users as $user)
                            <option
                                value="{{ $user->id }}"
                                {{ in_array($user->id, (array)request('uploader_id', [])) ? 'selected' : '' }}
                            >
                                {{ $user->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Format File -->
            <div class="card bg-danger-subtle border-0 mb-3">
                <div class="card-body p-3">
                    <label class="form-label small fw-bold mb-2">Format File</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="format[]" value="pdf" id="format_pdf" {{ in_array('pdf', (array)request('format', [])) ? 'checked' : '' }} />
                                <label class="form-check-label small" for="format_pdf">PDF</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="format[]" value="doc" id="format_doc" {{ in_array('doc', (array)request('format', [])) ? 'checked' : '' }} />
                                <label class="form-check-label small" for="format_doc">DOC / DOCX</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="format[]" value="xls" id="format_xls" {{ in_array('xls', (array)request('format', [])) ? 'checked' : '' }} />
                                <label class="form-check-label small" for="format_xls">XLS / XLSX</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="format[]" value="ppt" id="format_ppt" {{ in_array('ppt', (array)request('format', [])) ? 'checked' : '' }} />
                                <label class="form-check-label small" for="format_ppt">PPT / PPTX</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="format[]" value="img" id="format_img" {{ in_array('img', (array)request('format', [])) ? 'checked' : '' }} />
                                <label class="form-check-label small" for="format_img">JPG / PNG</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="format[]" value="zip" id="format_zip" {{ in_array('zip', (array)request('format', [])) ? 'checked' : '' }} />
                                <label class="form-check-label small" for="format_zip">ZIP / RAR</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Date Range -->
            <div class="card bg-secondary-subtle border-0 mb-3">
                <div class="card-body p-3">
                    <label class="form-label small fw-bold mb-3"
                        >Rentang Waktu</label
                    >
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label
                                for="tanggal_dari"
                                class="form-label small text-muted mb-1"
                                >Dari Tanggal</label
                            >
                            <input
                                type="date"
                                name="tanggal_dari"
                                id="tanggal_dari"
                                class="form-control form-control-sm"
                                value="{{ request('tanggal_dari') }}"
                                aria-label="Filter dokumen dari tanggal"
                            />
                        </div>
                        <div class="col-6">
                            <label
                                for="tanggal_sampai"
                                class="form-label small text-muted mb-1"
                                >Sampai Tanggal</label
                            >
                            <input
                                type="date"
                                name="tanggal_sampai"
                                id="tanggal_sampai"
                                class="form-control form-control-sm"
                                value="{{ request('tanggal_sampai') }}"
                                aria-label="Filter dokumen sampai tanggal"
                            />
                        </div>
                    </div>

                    <small class="text-muted d-block mb-2">Quick preset:</small>
                    <div class="d-flex flex-wrap gap-2">
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                            data-days="0"
                            onclick="setDateRange(0, 0); return false;"
                            aria-label="Filter dokumen hari ini"
                        >
                            Hari Ini
                        </button>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                            data-days="7"
                            onclick="setDateRange(7, 0); return false;"
                            aria-label="Filter dokumen 1 minggu terakhir"
                        >
                            1 Minggu
                        </button>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                            data-days="30"
                            onclick="setDateRange(30, 0); return false;"
                            aria-label="Filter dokumen 1 bulan terakhir"
                        >
                            1 Bulan
                        </button>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                            data-days="365"
                            onclick="setDateRange(365, 0); return false;"
                            aria-label="Filter dokumen 1 tahun terakhir"
                        >
                            1 Tahun
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer p-3 border-top bg-light d-flex gap-2 mt-auto">
            <a
                href="{{ route('dokumen.index', ['reset' => 1]) }}"
                class="btn btn-light flex-grow-1 border"
            >
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
            </a>
            <button
                type="submit"
                class="btn btn-success flex-grow-1"
            >
                <i class="bi bi-check2 me-1"></i>Terapkan
            </button>
        </div>
    </form>
</div>
