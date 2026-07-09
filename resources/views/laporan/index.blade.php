@extends ('layouts.app')

@section ('title', 'Laporan Dokumen — ArsiPSR')

@section ('content')
    <div
        class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2"
    >
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Laporan Dokumen</h1>
            <p class="text-muted mb-0">Filter dan export laporan arsip dokumen</p>
        </div>
    </div>

    {{-- Smart Search Bar & Quick Filters --}}
    <div class="card mb-3 border-0 shadow-sm" id="filter-card">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('laporan.index') }}"
                class="row g-3"
                id="mainFilterForm"
            >
                <input type="hidden" name="_filter" value="1">
                {{-- Preserve advanced filters when searching from main search bar --}}
                @foreach(request()->except(['search', 'page', '_filter']) as $key => $value)
                    @if(is_array($value))
                        @foreach($value as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                {{-- Smart Search Bar --}}
                <div class="col-12">
                    <label
                        for="laporan_search_input"
                        class="form-label visually-hidden"
                        >Cari Dokumen</label
                    >
                    <div
                        class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border-0 bg-white"
                    >
                        <button
                            type="submit"
                            class="input-group-text bg-white border-0 text-muted px-4 btn btn-link"
                            aria-label="Cari"
                        >
                            <i class="bi bi-search text-dark"></i>
                        </button>
                        <input
                            type="text"
                            id="laporan_search_input"
                            name="search"
                            class="form-control form-control-lg border-0 bg-white shadow-none"
                            placeholder="Cari nomor, nama dokumen, kategori, bank, atau uploader..."
                            value="{{ request('search') }}"
                            aria-label="Cari dokumen untuk laporan"
                        />
                        <button
                            type="button"
                            class="btn btn-light border-0 px-4"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#laporanAdvancedFilter"
                            aria-controls="laporanAdvancedFilter"
                            aria-label="Buka panel filter lanjutan"
                            title="Filter Lanjutan"
                        >
                            <i class="bi bi-sliders text-sipsr-primary"></i>
                        </button>
                    </div>
                </div>

                {{-- Active Filter Tags --}}
                <div class="col-12 mt-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="d-flex flex-wrap gap-2 ms-2">
                            @if(request('search'))
                                <x-filter-tag route="laporan.index" param="search" :value="request('search')" :label="request('search')" color="secondary" />
                            @endif
                            @if(request('tanggal_dari') || request('tanggal_sampai'))
                                @php
                                    $labelDate = '';
                                    if(request('tanggal_dari') && request('tanggal_sampai')) {
                                        $labelDate = request('tanggal_dari') . ' s/d ' . request('tanggal_sampai');
                                    } elseif(request('tanggal_dari')) {
                                        $labelDate = 'Sejak ' . request('tanggal_dari');
                                    } else {
                                        $labelDate = 'Hingga ' . request('tanggal_sampai');
                                    }
                                @endphp
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-3 py-2 d-flex align-items-center gap-2">
                                    <span class="fw-normal"><strong>{{ $labelDate }}</strong></span>
                                    <a href="{{ route('laporan.index', array_merge(request()->except(['tanggal_dari', 'tanggal_sampai', 'page']), ['_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </a>
                                </span>
                            @endif
                            @if(request('category_id'))
                                @foreach((array)request('category_id') as $cId)
                                    @php $cName = collect($categories)->firstWhere('id', $cId)->nama ?? 'Unknown'; @endphp
                                    <x-filter-tag route="laporan.index" param="category_id" :value="$cId" :label="$cName" color="success" />
                                @endforeach
                            @endif
                            @if(request('uploader_id'))
                                @foreach((array)request('uploader_id') as $uId)
                                    @php $uName = collect($users)->firstWhere('id', $uId)->nama_lengkap ?? 'Unknown'; @endphp
                                    <x-filter-tag route="laporan.index" param="uploader_id" :value="$uId" :label="$uName" color="warning" />
                                @endforeach
                            @endif
                            @if(request('bank_id'))
                                @foreach((array)request('bank_id') as $bId)
                                    @php $bName = collect($banks)->firstWhere('id', $bId)->nama ?? 'Unknown'; @endphp
                                    <x-filter-tag route="laporan.index" param="bank_id" :value="$bId" :label="$bName" color="info" />
                                @endforeach
                            @endif
                            @if(request('format'))
                                @foreach((array)request('format') as $fmt)
                                    <x-filter-tag route="laporan.index" param="format" :value="$fmt" :label="strtoupper($fmt)" color="danger" />
                                @endforeach
                            @endif
                            
                            @if(!empty(array_filter([request('search'), request('category_id'), request('uploader_id'), request('tanggal_dari'), request('tanggal_sampai'), request('format'), request('bank_id')])))
                                <a href="{{ route('laporan.index', ['reset' => 1]) }}" class="btn btn-sm btn-link text-danger text-decoration-none">Reset Semua</a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @section('modals')
    {{-- Offcanvas Advanced Filter Panel --}}
    <div
        class="offcanvas offcanvas-end"
        tabindex="-1"
        id="laporanAdvancedFilter"
        aria-labelledby="laporanAdvancedFilterLabel"
    >
        <div class="offcanvas-header bg-light border-bottom">
            <h5 class="offcanvas-title fw-bold" id="laporanAdvancedFilterLabel">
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
            action="{{ route('laporan.index') }}"
            id="advancedFilterForm"
            class="d-flex flex-column flex-grow-1 overflow-hidden"
        >
            <input type="hidden" name="_filter" value="1">
            <div class="offcanvas-body overflow-y-auto">
                {{-- Preserve search if any --}}
                <input
                    type="hidden"
                    name="search"
                    value="{{ request('search') }}"
                />

                {{-- Category --}}
                <div class="card bg-success-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label
                            for="laporan_category_filter"
                            class="form-label small fw-bold"
                            >Kategori Dokumen</label
                        >
                        <select
                            name="category_id[]"
                            id="laporan_category_filter"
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

                {{-- Bank --}}
                <div class="card bg-info-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label
                            for="laporan_bank_filter"
                            class="form-label small fw-bold"
                            >Bank</label
                        >
                        <select
                            name="bank_id[]"
                            id="laporan_bank_filter"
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

                {{-- Uploader --}}
                <div class="card bg-warning-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label
                            for="laporan_uploader_filter"
                            class="form-label small fw-bold"
                            >Pengunggah (Uploader)</label
                        >
                        <select
                            name="uploader_id[]"
                            id="laporan_uploader_filter"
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
                {{-- Format File --}}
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

                {{-- Date Range --}}
                <div class="card bg-secondary-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label class="form-label small fw-bold mb-3"
                            >Rentang Waktu</label
                        >
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label
                                    for="laporan_tanggal_dari"
                                    class="form-label small text-muted mb-1"
                                    >Dari Tanggal</label
                                >
                                <input
                                    type="date"
                                    name="tanggal_dari"
                                    id="laporan_tanggal_dari"
                                    class="form-control form-control-sm"
                                    value="{{ request('tanggal_dari') }}"
                                    aria-label="Filter dokumen dari tanggal"
                                />
                            </div>
                            <div class="col-6">
                                <label
                                    for="laporan_tanggal_sampai"
                                    class="form-label small text-muted mb-1"
                                    >Sampai Tanggal</label
                                >
                                <input
                                    type="date"
                                    name="tanggal_sampai"
                                    id="laporan_tanggal_sampai"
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
                                onclick="setLaporanDateRange(0, 0); return false;"
                                aria-label="Filter dokumen hari ini"
                            >
                                Hari Ini
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="7"
                                onclick="setLaporanDateRange(7, 0); return false;"
                                aria-label="Filter dokumen 1 minggu terakhir"
                            >
                                1 Minggu
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="30"
                                onclick="setLaporanDateRange(30, 0); return false;"
                                aria-label="Filter dokumen 1 bulan terakhir"
                            >
                                1 Bulan
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="365"
                                onclick="setLaporanDateRange(365, 0); return false;"
                                aria-label="Filter dokumen 1 tahun terakhir"
                            >
                                1 Tahun
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="1825"
                                onclick="setLaporanDateRange(1825, 0); return false;"
                                aria-label="Filter dokumen 5 tahun terakhir"
                            >
                                5 Tahun
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer p-3 border-top bg-light d-flex gap-2 mt-auto">
                <a
                    href="{{ route('laporan.index', ['reset' => 1]) }}"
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
    @endsection

    {{-- Data Preview --}}
    <div class="card border-0 shadow-sm">
        <div
            class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2"
        >
            <h5 class="card-title mb-0 fw-semibold">
                <i class="bi bi-table me-2 text-sipsr-primary"></i>
                Pratinjau Data
                <span
                    class="badge bg-secondary ms-1"
                    >{{ $totalDokumen }}</span
                >
            </h5>

            @if ($totalDokumen > 0)
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <label
                            for="per-page"
                            class="form-label mb-0 small text-muted"
                            >Tampilkan:</label
                        >
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="per-page">
                                {{ request('per_page', 50) }}
                            </button>
                            <ul class="dropdown-menu shadow-sm" style="min-width: 80px;">
                                @foreach ([50, 100, 250, 500] as $pp)
                                    <li>
                                        <button class="dropdown-item {{ request('per_page', 50) == $pp ? 'active' : '' }}" onclick="updatePerPage({{ $pp }})">
                                            {{ $pp }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.export.excel', request()->query()) }}" class="btn btn-sm btn-success no-global-loading">
                            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                        </a>

                        <a href="{{ route('laporan.export.pdf', request()->query()) }}" class="btn btn-sm btn-danger no-global-loading">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                        </a>

                        <a href="{{ route('laporan.print.pdf', request()->query()) }}" class="btn btn-sm btn-primary no-global-loading" target="_blank">
                            <i class="bi bi-printer me-1"></i> Cetak PDF
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <div class="card-body p-0">
            @if ($totalDokumen > 0)
                <div class="table-responsive" style="min-height: 400px">
                    <table
                        class="table table-fixed table-hover table-striped align-middle mb-0"
                        id="laporan-table"
                    >
                        <thead class="table-light">
                            <tr>
                                <th
                                    class="d-mobile-none ps-3"
                                    style="width: 50px"
                                >
                                    No
                                </th>
                                <th class="d-mobile-none" style="width: 15%">
                                    <a
                                        href="{{ route('laporan.index', array_merge(request()->all(), ['sort' => 'nomor_dokumen', 'dir' => request('sort') == 'nomor_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-muted"
                                    >
                                        Nomor
                                        @if (request('sort') == 'nomor_dokumen')
                                            <i
                                                class="bi bi-caret-{{ request('dir') == 'asc' ? 'up' : 'down' }}-fill ms-1"
                                            ></i>
                                        @endif
                                    </a>
                                </th>
                                <th style="width: 30%">
                                    <a
                                        href="{{ route('laporan.index', array_merge(request()->all(), ['sort' => 'nama_dokumen', 'dir' => request('sort') == 'nama_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-muted"
                                    >
                                        Nama Dokumen
                                        @if (request('sort') == 'nama_dokumen')
                                            <i
                                                class="bi bi-caret-{{ request('dir') == 'asc' ? 'up' : 'down' }}-fill ms-1"
                                            ></i>
                                        @endif
                                    </a>
                                </th>
                                <th style="width: 50px">Jenis</th>
                                <th style="width: 15%">Nama Bank</th>
                                <th style="width: 15%">Kategori</th>
                                <th style="width: 10%">
                                    <a
                                        href="{{ route('laporan.index', array_merge(request()->all(), ['sort' => 'tanggal_dokumen', 'dir' => request('sort') == 'tanggal_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                        class="text-decoration-none text-muted"
                                    >
                                        Tanggal
                                        @if (request('sort') == 'tanggal_dokumen' || !request()->has('sort'))
                                            <i
                                                class="bi bi-caret-{{ request('dir') == 'asc' ? 'up' : 'down' }}-fill ms-1"
                                            ></i>
                                        @endif
                                    </a>
                                </th>
                                <th class="d-mobile-none pe-3" style="width: 15%">Uploader</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dokumenPreview as $i => $doc)
                                <tr>
                                    <td class="text-muted d-mobile-none ps-3">
                                        {{ $dokumenPreview->firstItem() + $i }}
                                    </td>
                                    <td class="d-mobile-none">
                                        <code
                                            class="text-sipsr-primary fw-semibold"
                                            >{{ $doc->nomor_dokumen }}</code
                                        >
                                    </td>
                                    <td>
                                        <a
                                            href="{{ route('dokumen.show', $doc) }}"
                                            class="text-dark text-decoration-none fw-medium"
                                            target="_blank"
                                        >
                                            <span class="js-dynamic-truncate" data-fulltext="{{ $doc->nama_dokumen }}" data-max-limit="45">
                                                {{ Str::limit($doc->nama_dokumen, 45) }}
                                            </span>
                                        </a>
                                    </td>
                                    <td>
                                        @php
                                            $format = strtolower($doc->format ?? pathinfo($doc->file_path ?? '', PATHINFO_EXTENSION));
                                            $icon = match($format) {
                                                'pdf' => 'bi-file-earmark-pdf-fill text-danger',
                                                'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
                                                'xls', 'xlsx' => 'bi-file-earmark-excel-fill text-success',
                                                'ppt', 'pptx' => 'bi-file-earmark-ppt-fill text-warning',
                                                'jpg', 'jpeg', 'png', 'gif', 'webp' => 'bi-file-earmark-image-fill text-info',
                                                default => 'bi-file-earmark-text-fill text-secondary',
                                            };
                                        @endphp
                                        <i class="bi {{ $icon }} fs-5"></i>
                                    </td>
                                    <td class="small">
                                        {{ $doc->bank->nama ?? '-' }}
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-sipsr-primary bg-opacity-10 text-sipsr-light"
                                        >
                                            {{ $doc->category->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $doc->tanggal_dokumen?->format('d/m/Y') }}
                                    </td>
                                    <td class="small d-mobile-none pe-3">
                                        {{ $doc->uploader->nama_lengkap ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Actions / Pagination --}}
                <div
                    class="card-footer bg-white border-top-0 py-4 d-flex justify-content-center align-items-center w-100 position-relative"
                    style="min-height: 80px"
                >
                    @if ($dokumenPreview->hasPages())
                        {{ $dokumenPreview->appends(request()->all())->links('vendor.pagination.bootstrap-5') }}
                    @endif
                </div>
            @else
                <div class="p-5 text-center">
                    @if (\App\Models\Document::count() === 0)
                        <div class="empty-state py-4">
                            <div class="empty-state-icon bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-folder-plus display-5"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Belum Ada Dokumen</h5>
                            <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Sistem belum memiliki dokumen apa pun, sehingga tidak ada laporan yang bisa ditampilkan. Silakan unggah dokumen terlebih dahulu.</p>
                            <a href="{{ route('dokumen.create') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm transition-all hover-lift">
                                <i class="bi bi-cloud-arrow-up me-2"></i>Unggah Dokumen
                            </a>
                        </div>
                    @else
                        <div class="empty-state py-4">
                            <div class="empty-state-icon bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-search display-5"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Data Laporan Kosong</h5>
                            <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Tidak ada dokumen yang sesuai dengan filter pencarian laporan Anda. Silakan ubah rentang waktu atau parameter lainnya.</p>
                            <a href="{{ route('laporan.index', ['reset' => 1]) }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill transition-all hover-lift">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Semua Filter
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
