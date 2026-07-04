@extends ('layouts.app')

@section ('title', 'Daftar Dokumen — ArsiPSR')

@section ('content')
    {{-- Page Header --}}
    <div
        class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2"
    >
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Daftar Dokumen</h1>
            <p class="text-muted mb-0">Kelola semua dokumen arsip yang tersedia</p>
        </div>
        <a
            href="{{ route('dokumen.create') }}"
            class="btn btn-success"
            id="btn-upload-dokumen"
        >
            <i class="bi bi-cloud-arrow-up me-1"></i>Upload Dokumen
        </a>
    </div>

    {{-- Smart Search Bar & Quick Filters --}}
    <div class="card mb-3 border-0 shadow-sm" id="filter-card">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('dokumen.index') }}"
                class="row g-3"
                id="mainFilterForm"
            >
                <input type="hidden" name="_filter" value="1">
                <!-- Smart Search Bar -->
                <div class="col-12">
                    <label for="search_input" class="form-label visually-hidden"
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
                            id="search_input"
                            name="search"
                            class="form-control form-control-lg border-0 bg-white shadow-none"
                            placeholder="Cari nomor, nama dokumen, kategori, bank, atau uploader..."
                            value="{{ request('search') }}"
                            aria-label="Cari dokumen"
                            aria-describedby="search_hint"
                        />
                        <button
                            type="button"
                            class="btn btn-light border-0 px-4"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#advancedFilter"
                            aria-controls="advancedFilter"
                            aria-label="Buka panel filter lanjutan"
                            title="Filter Lanjutan"
                        >
                            <i class="bi bi-sliders text-sipsr-primary"></i>
                        </button>
                    </div>
                </div>

                <!-- Active Filter Tags -->
                <div class="col-12 mt-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        

                        {{-- Active Filter Tags --}}
                        <div class="d-flex flex-wrap gap-2 ms-2">
                            @if(request('search'))
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-3 py-2 d-flex align-items-center gap-2">
                                    <span class="fw-normal"><strong>{{ request('search') }}</strong></span>
                                    <a href="{{ route('dokumen.index', array_merge(request()->except(['search', 'page']), ['_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </a>
                                </span>
                            @endif
                            @if(request('tanggal_dari') || request('tanggal_sampai'))
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-3 py-2 d-flex align-items-center gap-2">
                                    <span class="fw-normal"><strong>
                                        @if(request('tanggal_dari') && request('tanggal_sampai'))
                                            {{ request('tanggal_dari') }} s/d {{ request('tanggal_sampai') }}
                                        @elseif(request('tanggal_dari'))
                                            Sejak {{ request('tanggal_dari') }}
                                        @else
                                            Hingga {{ request('tanggal_sampai') }}
                                        @endif
                                    </strong></span>
                                    <a href="{{ route('dokumen.index', array_merge(request()->except(['tanggal_dari', 'tanggal_sampai', 'page']), ['_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </a>
                                </span>
                            @endif
                            @if(request('category_id'))
                                @foreach((array)request('category_id') as $cId)
                                    @php $cName = collect($categories)->firstWhere('id', $cId)->nama ?? 'Unknown'; @endphp
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2 d-flex align-items-center gap-2">
                                        <span class="fw-normal"><strong>{{ $cName }}</strong></span>
                                        <a href="{{ route('dokumen.index', array_merge(request()->except(['category_id', 'page']), ['category_id' => array_diff((array)request('category_id'), [$cId]), '_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </a>
                                    </span>
                                @endforeach
                            @endif
                            @if(request('uploader_id'))
                                @foreach((array)request('uploader_id') as $uId)
                                    @php $uName = collect($users)->firstWhere('id', $uId)->nama_lengkap ?? 'Unknown'; @endphp
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 d-flex align-items-center gap-2">
                                        <span class="fw-normal"><strong>{{ $uName }}</strong></span>
                                        <a href="{{ route('dokumen.index', array_merge(request()->except(['uploader_id', 'page']), ['uploader_id' => array_diff((array)request('uploader_id'), [$uId]), '_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </a>
                                    </span>
                                @endforeach
                            @endif
                            @if(request('bank_id'))
                                @foreach((array)request('bank_id') as $bId)
                                    @php $bName = collect($banks)->firstWhere('id', $bId)->nama ?? 'Unknown'; @endphp
                                    <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2 d-flex align-items-center gap-2">
                                        <span class="fw-normal"><strong>{{ $bName }}</strong></span>
                                        <a href="{{ route('dokumen.index', array_merge(request()->except(['bank_id', 'page']), ['bank_id' => array_diff((array)request('bank_id'), [$bId]), '_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </a>
                                    </span>
                                @endforeach
                            @endif
                            @if(request('format'))
                                @foreach((array)request('format') as $fmt)
                                    <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis border border-danger-subtle px-3 py-2 d-flex align-items-center gap-2">
                                        <span class="fw-normal"><strong>{{ strtoupper($fmt) }}</strong></span>
                                        <a href="{{ route('dokumen.index', array_merge(request()->except(['format', 'page']), ['format' => array_diff((array)request('format'), [$fmt]), '_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </a>
                                    </span>
                                @endforeach
                            @endif
                            
                            @if(!empty(array_filter([request('search'), request('category_id'), request('uploader_id'), request('tanggal_dari'), request('tanggal_sampai'), request('format'), request('bank_id')])))
                                <a href="{{ route('dokumen.index', ['reset' => 1]) }}" class="btn btn-sm btn-link text-danger text-decoration-none">Reset Semua</a>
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
    @endsection

    {{-- Documents Table --}}
    <div class="card border-0 shadow-sm">
        <div
            class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center"
        >
            <h5 class="card-title mb-0 fw-semibold">
                <i class="bi bi-file-earmark-text me-2 text-sipsr-primary"></i>
                Dokumen
                <span
                    class="badge bg-secondary ms-1"
                    >{{ $documents->total() }}</span
                >
            </h5>

            {{-- Per page selector & Bulk Actions --}}
            <div class="d-flex align-items-center gap-3">
                {{-- Bulk Actions (Hidden by default) --}}
                <div id="bulk-actions" class="d-none align-items-center gap-2">
                    <span class="small text-muted me-2"
                        ><span id="selected-count">0</span> terpilih</span
                    >
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        onclick="submitBulkDelete()"
                        title="Hapus Terpilih"
                    >
                        <i class="bi bi-trash"></i>
                    </button>
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-success"
                        onclick="submitBulkDownload()"
                        title="Download Terpilih"
                    >
                        <i class="bi bi-download"></i>
                    </button>
                </div>

                {{-- Per page selector --}}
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
            </div>
        </div>

        <div class="card-body p-0 border-bottom">
            <div class="table-responsive" style="min-height: 400px">
                <table
                    class="table table-hover table-striped align-middle mb-0"
                    id="dokumen-table"
                >
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 40px">
                                <div class="form-check m-0">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="selectAllCheckbox"
                                    />
                                </div>
                            </th>
                            <th class="d-mobile-none" style="width: 50px">
                                No
                            </th>
                            <th class="d-mobile-none">
                                <a
                                    href="{{ route('dokumen.index', array_merge(request()->all(), ['sort' => 'nomor_dokumen', 'dir' => request('sort') == 'nomor_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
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
                            <th>
                                <a
                                    href="{{ route('dokumen.index', array_merge(request()->all(), ['sort' => 'nama_dokumen', 'dir' => request('sort') == 'nama_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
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
                            <th>Nama Bank</th>
                            <th>Kategori</th>
                            <th>
                                <a
                                    href="{{ route('dokumen.index', array_merge(request()->all(), ['sort' => 'tanggal_dokumen', 'dir' => request('sort') == 'tanggal_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-muted"
                                >
                                    Tanggal
                                    @if (request('sort') == 'tanggal_dokumen')
                                        <i
                                            class="bi bi-caret-{{ request('dir') == 'asc' ? 'up' : 'down' }}-fill ms-1"
                                        ></i>
                                    @endif
                                </a>
                            </th>
                            <th class="d-mobile-none">Uploader</th>
                            <th
                                class="text-end text-nowrap pe-4"
                                style="width: 140px"
                            >
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $i => $doc)
                            <tr>
                                <td class="ps-3">
                                    <div class="form-check m-0">
                                        <input
                                            class="form-check-input row-checkbox"
                                            type="checkbox"
                                            value="{{ $doc->id }}"
                                        />
                                    </div>
                                </td>
                                <td class="text-muted d-mobile-none">
                                    {{ $documents->firstItem() + $i }}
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
                                    >
                                        {{ Str::limit($doc->nama_dokumen, 45) }}
                                    </a>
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
                                <td class="small d-mobile-none">
                                    {{ $doc->uploader->nama_lengkap ?? '-' }}
                                </td>
                                <td class="text-end text-nowrap pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
                                            <li>
                                                <a class="dropdown-item py-2" href="{{ route('dokumen.show', $doc) }}">
                                                    <i class="bi bi-eye text-secondary me-2"></i>Lihat Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item py-2" href="{{ route('dokumen.download', $doc) }}">
                                                    <i class="bi bi-download text-success me-2"></i>Download
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form method="POST" action="{{ route('dokumen.destroy', $doc) }}" onsubmit="return confirm('Hapus dokumen ini ke Recycle Bin?');">
                                                    @csrf
                                                    @method ('DELETE')
                                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                                        <i class="bi bi-trash3 me-2"></i>Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-4">
                                    <div
                                        class="alert alert-warning text-start mb-0"
                                    >
                                        <h5 class="alert-heading">
                                            <i class="bi bi-search me-2"></i>
                                            Tidak ada hasil pencarian
                                        </h5>
                                        <p>Dokumen dengan filter atau pencarian Anda tidak ditemukan. Coba:</p>
                                        <ul class="mb-0">
                                            <li>
                                                Periksa kembali ejaan kata kunci
                                                pencarian
                                            </li>
                                            <li>
                                                Coba filter kategori atau
                                                rentang waktu yang lebih umum
                                            </li>
                                            <li>
                                                <a
                                                    href="{{ route('dokumen.index') }}"
                                                    class="alert-link"
                                                    >Reset semua filter</a
                                                >
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Footer Actions / Pagination --}}
        <div
            class="card-footer bg-white border-top-0 py-4 d-flex justify-content-center align-items-center w-100 position-relative"
            style="min-height: 80px"
        >
            @if ($documents->hasPages())
                {{ $documents->links('vendor.pagination.bootstrap-5') }}
            @endif
        </div>

        <x-scroll-to-top />
    </div>

@endsection

@push ('scripts')
    <script>
        // Bulk Actions Logic with Event Delegation
        const bulkActions = document.getElementById("bulk-actions");
        const selectedCount = document.getElementById("selected-count");

        function updateBulkActions() {
            const checkedCount = document.querySelectorAll(
                ".row-checkbox:checked",
            ).length;
            if (selectedCount) selectedCount.textContent = checkedCount;
            if (bulkActions) {
                if (checkedCount > 0) {
                    bulkActions.classList.remove("d-none");
                    bulkActions.classList.add("d-flex");
                } else {
                    bulkActions.classList.remove("d-flex");
                    bulkActions.classList.add("d-none");
                }
            }
        }

        document.addEventListener("change", function (e) {
            if (e.target.id === "selectAllCheckbox") {
                const checkboxes = document.querySelectorAll(".row-checkbox");
                checkboxes.forEach((cb) => (cb.checked = e.target.checked));
                updateBulkActions();
            } else if (e.target.classList.contains("row-checkbox")) {
                const selectAll = document.getElementById("selectAllCheckbox");
                if (!e.target.checked && selectAll) {
                    selectAll.checked = false;
                }
                const checkboxes = document.querySelectorAll(".row-checkbox");
                const allChecked =
                    document.querySelectorAll(".row-checkbox:checked").length ===
                    checkboxes.length;
                if (allChecked && checkboxes.length > 0 && selectAll) {
                    selectAll.checked = true;
                }
                updateBulkActions();
            }
        });

        function getSelectedIds() {
            return Array.from(document.querySelectorAll(".row-checkbox:checked")).map(
                (cb) => cb.value,
            );
        }

        function submitBulkDelete() {
            const ids = getSelectedIds();
            if (ids.length === 0) return;

            if (
                confirm(
                    `Apakah Anda yakin ingin menghapus ${ids.length} dokumen yang dipilih ke Recycle Bin?`,
                )
            ) {
                const form = document.createElement("form");
                form.method = "POST";
                form.action = "{{ route("dokumen.bulk-delete") }}";

                const csrfToken = document.createElement("input");
                csrfToken.type = "hidden";
                csrfToken.name = "_token";
                csrfToken.value = "{{ csrf_token() }}";
                form.appendChild(csrfToken);

                const methodField = document.createElement("input");
                methodField.type = "hidden";
                methodField.name = "_method";
                methodField.value = "DELETE";
                form.appendChild(methodField);

                ids.forEach((id) => {
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = "ids[]";
                    input.value = id;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
            }
        }

        function submitBulkDownload() {
            const ids = getSelectedIds();
            if (ids.length === 0) return;

            const form = document.createElement("form");
            form.method = "POST";
            form.action = "{{ route("dokumen.bulk-download") }}";

            const csrfToken = document.createElement("input");
            csrfToken.type = "hidden";
            csrfToken.name = "_token";
            csrfToken.value = "{{ csrf_token() }}";
            form.appendChild(csrfToken);

            ids.forEach((id) => {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "ids[]";
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        document.addEventListener("DOMContentLoaded", function () {
            window.updatePerPage = function (val) {
                const url = new URL(window.location.href);
                url.searchParams.set("per_page", val);
                url.searchParams.delete("page");
                window.location.href = url.toString();
            };

            // Real-Time Search with AJAX
            let searchTimeout;
            const searchInput = document.querySelector('input[name="search"]');
            const searchForm = document.getElementById("mainFilterForm");

            if (searchInput && searchForm) {
                searchInput.addEventListener("input", function () {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        const url = new URL(searchForm.action);
                        const formData = new FormData(searchForm);
                        const searchParams = new URLSearchParams();
                        for (const pair of formData) {
                            if (pair[1]) searchParams.append(pair[0], pair[1]);
                        }
                        url.search = searchParams.toString();

                        const tableContainer =
                            document.querySelector(".table-responsive");
                        if (tableContainer) tableContainer.style.opacity = "0.5";

                        const searchSubmitBtn = searchForm.querySelector('button[type="submit"]');
                        if (searchSubmitBtn) searchSubmitBtn.classList.add("is-loading");

                        fetch(url, {
                            headers: { "X-Requested-With": "XMLHttpRequest" },
                        })
                            .then((response) => response.text())
                            .then((html) => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, "text/html");

                                const newTable = doc.querySelector("#dokumen-table");
                                if (newTable) {
                                    document.querySelector("#dokumen-table").innerHTML =
                                        newTable.innerHTML;
                                }

                                const newPagination = doc.querySelector(".card-footer");
                                const currentPagination =
                                    document.querySelector(".card-footer");
                                if (newPagination && currentPagination) {
                                    currentPagination.innerHTML =
                                        newPagination.innerHTML;
                                }

                                window.history.pushState({}, "", url);
                                if (tableContainer) tableContainer.style.opacity = "1";
                                if (searchSubmitBtn) searchSubmitBtn.classList.remove("is-loading");

                                // Reset checkboxes
                                updateBulkActions();
                                const selectAll =
                                    document.getElementById("selectAllCheckbox");
                                if (selectAll) selectAll.checked = false;
                            })
                            .catch(() => {
                                searchForm.submit(); // Fallback
                            });
                    }, 400); // Delay 400ms is smooth
                });

                // Auto-focus search on initial load
                if (searchInput.value) {
                    searchInput.focus();
                    const length = searchInput.value.length;
                    searchInput.setSelectionRange(length, length);
                }
            }

            // Date Preset Logic
            window.setDateRange = function (daysBack, daysForward) {
                const today = new Date();
                const fromDate = new Date(today);
                fromDate.setDate(fromDate.getDate() - daysBack);

                const toDate = new Date(today);
                toDate.setDate(toDate.getDate() + daysForward);

                document.getElementById("tanggal_dari").value = fromDate
                    .toISOString()
                    .split("T")[0];
                document.getElementById("tanggal_sampai").value = toDate
                    .toISOString()
                    .split("T")[0];
                
                updatePresetActiveState();
            };

            function updatePresetActiveState() {
                const dateFrom = document.getElementById("tanggal_dari")?.value;
                const dateTo = document.getElementById("tanggal_sampai")?.value;
                const buttons = document.querySelectorAll(".quick-preset-btn");
                
                const today = new Date();
                const todayStr = today.toISOString().split("T")[0];
                
                buttons.forEach(btn => {
                    btn.classList.remove("btn-secondary", "text-white");
                    btn.classList.add("btn-outline-secondary");
                    
                    const daysBack = parseInt(btn.getAttribute("data-days"));
                    const checkDate = new Date(today);
                    checkDate.setDate(checkDate.getDate() - daysBack);
                    const checkDateStr = checkDate.toISOString().split("T")[0];
                    
                    if (dateFrom === checkDateStr && dateTo === todayStr) {
                        btn.classList.remove("btn-outline-secondary");
                        btn.classList.add("btn-secondary", "text-white");
                    }
                });
            }

            document.getElementById("tanggal_dari")?.addEventListener("change", updatePresetActiveState);
            document.getElementById("tanggal_sampai")?.addEventListener("change", updatePresetActiveState);
            updatePresetActiveState();

            // Filter form loading state
            const filterForms = document.querySelectorAll(
                "form[action='{{ route('dokumen.index') }}']",
            );
            filterForms.forEach(form => {
                form.addEventListener("submit", function () {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.classList.add("is-loading");
                        setTimeout(() => {
                            submitBtn.disabled = true;
                        }, 50);
                    }
                });
            });

            // Date range validation
            const dateFrom = document.getElementById("tanggal_dari");
            const dateTo = document.getElementById("tanggal_sampai");

            if (dateFrom && dateTo) {
                const validateDateRange = () => {
                    if (
                        dateFrom.value &&
                        dateTo.value &&
                        dateFrom.value > dateTo.value
                    ) {
                        dateTo.setCustomValidity(
                            "Tanggal akhir tidak boleh sebelum tanggal awal",
                        );
                        dateTo.classList.add("is-invalid");
                    } else {
                        dateTo.setCustomValidity("");
                        dateTo.classList.remove("is-invalid");
                    }
                };
                dateFrom.addEventListener("change", validateDateRange);
                dateTo.addEventListener("change", validateDateRange);
            }
        });
    </script>
@endpush
