@extends ('layouts.app')

@section ('title', 'Recycle Bin')

@section ('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Recycle Bin</h1>
    </div>

    <!-- Warning untuk dokumen akan auto-prune -->
    @if ($documents->where('deleted_at', '<', \Carbon\Carbon::now()->subDays(20))->count() > 0)
        <div
            class="alert alert-danger shadow-sm border-0 d-flex align-items-center"
        >
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <strong>Perhatian!</strong>
                Terdapat {{ $documents->where('deleted_at', '<', \Carbon\Carbon::now()->subDays(20))->count() }} dokumen
                yang akan dihapus secara permanen secara otomatis dalam waktu
                kurang dari 10 hari.
            </div>
        </div>
    @endif

    {{-- Smart Search Bar & Quick Filters --}}
    <div class="card mb-3 border-0 shadow-sm" id="filter-card">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('recycle-bin.index') }}"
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
                <!-- Smart Search Bar -->
                <div class="col-12">
                    <label for="search_input" class="form-label visually-hidden"
                        >Cari Dokumen Terhapus</label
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
                            placeholder="Cari nomor atau nama dokumen..."
                            value="{{ request('search') }}"
                            aria-label="Cari dokumen di Recycle Bin"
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

                <!-- Quick Filter Dropdown & Removable Tags -->
                <div class="col-12 mt-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        
                        {{-- Active Filter Tags --}}
                        <div class="d-flex flex-wrap gap-2 ms-2">
                            @if(request('search'))
                                <x-filter-tag 
                                    theme="secondary"
                                    :label="request('search')"
                                    :remove-url="route('recycle-bin.index', array_merge(request()->except(['search', 'page']), ['_filter' => 1]))"
                                />
                            @endif
                            @if(request('tanggal_dari') || request('tanggal_sampai'))
                                @php
                                    $dateLabel = '';
                                    if(request('tanggal_dari') && request('tanggal_sampai')) {
                                        $dateLabel = request('tanggal_dari') . ' s/d ' . request('tanggal_sampai');
                                    } elseif(request('tanggal_dari')) {
                                        $dateLabel = 'Sejak ' . request('tanggal_dari');
                                    } else {
                                        $dateLabel = 'Hingga ' . request('tanggal_sampai');
                                    }
                                @endphp
                                <x-filter-tag 
                                    theme="secondary"
                                    :label="$dateLabel"
                                    :remove-url="route('recycle-bin.index', array_merge(request()->except(['tanggal_dari', 'tanggal_sampai', 'page']), ['_filter' => 1]))"
                                />
                            @endif
                            @if(request('category_id'))
                                @foreach((array)request('category_id') as $cId)
                                    @php $cName = collect($categories)->firstWhere('id', $cId)->nama ?? 'Unknown'; @endphp
                                    <x-filter-tag 
                                        theme="success"
                                        :label="$cName"
                                        :remove-url="route('recycle-bin.index', array_merge(request()->except(['category_id', 'page']), ['category_id' => array_diff((array)request('category_id'), [$cId]), '_filter' => 1]))"
                                    />
                                @endforeach
                            @endif
                            @if(request('deleted_by'))
                                @foreach((array)request('deleted_by') as $dId)
                                    @php $dName = collect($users)->firstWhere('id', $dId)->nama_lengkap ?? 'Unknown'; @endphp
                                    <x-filter-tag 
                                        theme="warning"
                                        :label="$dName"
                                        :remove-url="route('recycle-bin.index', array_merge(request()->except(['deleted_by', 'page']), ['deleted_by' => array_diff((array)request('deleted_by'), [$dId]), '_filter' => 1]))"
                                    />
                                @endforeach
                            @endif
                            @if(request('trash_age'))
                                @php
                                    $taLabel = '';
                                    if(request('trash_age') == 'new') $taLabel = '< 7 Hari';
                                    elseif(request('trash_age') == 'medium') $taLabel = '7 - 20 Hari';
                                    elseif(request('trash_age') == 'old') $taLabel = '> 20 Hari (Kritis)';
                                @endphp
                                <x-filter-tag 
                                    theme="danger"
                                    :label="'Usia: ' . $taLabel"
                                    :remove-url="route('recycle-bin.index', array_merge(request()->except(['trash_age', 'page']), ['_filter' => 1]))"
                                />
                            @endif
                            
                            @if(!empty(array_filter([request('search'), request('category_id'), request('deleted_by'), request('tanggal_dari'), request('tanggal_sampai'), request('trash_age')])))
                                <a href="{{ route('recycle-bin.index', ['reset' => 1]) }}" class="btn btn-sm btn-link text-danger text-decoration-none">Reset Semua</a>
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
            action="{{ route('recycle-bin.index') }}"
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
                            for="filter-category"
                            class="form-label small fw-bold"
                            >Kategori</label
                        >
                        <select
                            class="form-select tom-select"
                            id="filter-category"
                            name="category_id[]"
                            data-placeholder="Pilih Kategori"
                            multiple
                        >
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ in_array($category->id, (array)request('category_id', [])) ? 'selected' : '' }}
                                >
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Trash Age -->
                <div class="card bg-danger-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label
                            for="filter-trash-age"
                            class="form-label small fw-bold"
                            >Usia Sampah</label
                        >
                        <select
                            class="form-select tom-select"
                            id="filter-trash-age"
                            name="trash_age"
                            data-placeholder="Semua Waktu"
                        >
                            <option value="">Semua Waktu</option>
                            <option
                                value="new"
                                {{ request('trash_age') == 'new' ? 'selected' : '' }}
                            >
                                < 7 Hari
                            </option>
                            <option
                                value="medium"
                                {{ request('trash_age') == 'medium' ? 'selected' : '' }}
                            >
                                7 - 20 Hari
                            </option>
                            <option
                                value="old"
                                {{ request('trash_age') == 'old' ? 'selected' : '' }}
                            >
                                > 20 Hari (Kritis)
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Deleted By -->
                <div class="card bg-warning-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label
                            for="filter-deleted-by"
                            class="form-label small fw-bold"
                            >Dihapus Oleh</label
                        >
                        <select
                            class="form-select tom-select"
                            id="filter-deleted-by"
                            name="deleted_by[]"
                            data-placeholder="Pilih User"
                            multiple
                        >
                            @foreach ($users as $user)
                                <option
                                    value="{{ $user->id }}"
                                    {{ in_array($user->id, (array)request('deleted_by', [])) ? 'selected' : '' }}
                                >
                                    {{ $user->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Date Range -->
                <div class="card bg-secondary-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label class="form-label small fw-bold mb-3"
                            >Tanggal Dihapus</label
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
                            >
                                Hari Ini
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="7"
                                onclick="setDateRange(7, 0); return false;"
                            >
                                1 Minggu
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="30"
                                onclick="setDateRange(30, 0); return false;"
                            >
                                1 Bulan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer p-3 border-top bg-light d-flex gap-2 mt-auto">
                <a
                    href="{{ route('recycle-bin.index', ['reset' => 1]) }}"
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

    <div class="card shadow-sm border-0">
        <div
            class="card-header bg-white py-3 d-flex justify-content-between align-items-center"
        >
            <h5 class="card-title mb-0 fw-semibold">
                <i class="bi bi-trash3 me-2 text-sipsr-primary"></i>
                Dokumen Terhapus
                <span
                    class="badge bg-secondary ms-1"
                    >{{ $documents->total() }}</span
                >
            </h5>

            <div class="d-flex align-items-center gap-3">
                {{-- Bulk Actions (Hidden by default) --}}
                <div id="bulk-actions" class="d-none align-items-center gap-2">
                    <span class="small text-muted me-2"
                        ><span id="selected-count">0</span> terpilih</span
                    >
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-success"
                        onclick="submitBulkRestore()"
                        title="Restore Terpilih"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                    @if (auth()->user()->role === 'ADMIN')
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            onclick="submitBulkDelete()"
                            title="Hapus Permanen Terpilih"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    @endif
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

                @if (auth()->user()->role === 'ADMIN' && $documents->count() > 0)
                    <button
                        type="button"
                        class="btn btn-sm btn-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#emptyModal"
                    >
                        <i class="bi bi-trash3 me-1"></i> Kosongkan Recycle Bin
                    </button>
                @endif
            </div>
        </div>
        <div class="card-body border-bottom">
            <div class="table-responsive">
                <table
                    class="table table-fixed table-hover table-striped align-middle mb-0"
                    id="recycle-bin-table"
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
                            <th class="d-mobile-none" style="width: 50px">No</th>
                            <th class="d-mobile-none" style="width: 15%">
                                <a
                                    href="{{ route('recycle-bin.index', array_merge(request()->all(), ['sort' => 'nomor_dokumen', 'dir' => request('sort') == 'nomor_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-muted"
                                >
                                    Nomor
                                    @if (request('sort') == 'nomor_dokumen')
                                        <i class="bi bi-caret-{{ request('dir') == 'asc' ? 'up' : 'down' }}-fill ms-1"></i>
                                    @endif
                                </a>
                            </th>
                            <th style="width: 30%">
                                <a
                                    href="{{ route('recycle-bin.index', array_merge(request()->all(), ['sort' => 'nama_dokumen', 'dir' => request('sort') == 'nama_dokumen' && request('dir') == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-muted"
                                >
                                    Nama Dokumen
                                    @if (request('sort') == 'nama_dokumen')
                                        <i class="bi bi-caret-{{ request('dir') == 'asc' ? 'up' : 'down' }}-fill ms-1"></i>
                                    @endif
                                </a>
                            </th>
                            <th style="width: 50px">Jenis</th>
                            <th style="width: 15%">Kategori</th>
                            <th class="d-mobile-none" style="width: 15%">Dihapus Oleh</th>
                            <th style="width: 15%">
                                <a
                                    href="{{ route('recycle-bin.index', array_merge(request()->all(), ['sort' => 'deleted_at', 'dir' => request('sort', 'deleted_at') == 'deleted_at' && request('dir', 'desc') == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-muted"
                                >
                                    Tanggal Dihapus
                                    @if (request('sort', 'deleted_at') == 'deleted_at')
                                        <i class="bi bi-caret-{{ request('dir', 'desc') == 'asc' ? 'up' : 'down' }}-fill ms-1"></i>
                                    @endif
                                </a>
                            </th>
                            <th class="text-end text-nowrap pe-4" style="width: 130px">Aksi</th>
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
                                    <code class="text-sipsr-primary fw-semibold">{{ $doc->nomor_dokumen }}</code>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">
                                        <span class="js-dynamic-truncate" data-fulltext="{{ $doc->nama_dokumen }}" data-max-limit="45">
                                            {{ Str::limit($doc->nama_dokumen, 45) }}
                                        </span>
                                    </div>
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
                                <td>
                                    <span class="badge bg-sipsr-primary bg-opacity-10 text-sipsr-light">
                                        {{ $doc->category->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="small d-mobile-none">
                                    {{ $doc->deletedBy->nama_lengkap ?? 'Sistem' }}
                                </td>
                                <td class="text-muted small">
                                    {{ $doc->deleted_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end text-nowrap pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
                                            <li>
                                                <form action="{{ route('recycle-bin.restore', $doc->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item py-2 text-success">
                                                        <i class="bi bi-arrow-counterclockwise me-2"></i>Restore
                                                    </button>
                                                </form>
                                            </li>
                                            @if (auth()->user()->role === 'ADMIN')
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button type="button" class="dropdown-item py-2 text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $doc->id }}">
                                                        <i class="bi bi-trash me-2"></i>Hapus Permanen
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                    @if (auth()->user()->role === 'ADMIN')

                                        <!-- Delete Modal -->
                                        <div
                                            class="modal fade"
                                            id="deleteModal{{ $doc->id }}"
                                            tabindex="-1"
                                            aria-labelledby="deleteModalLabel{{ $doc->id }}"
                                            aria-hidden="true"
                                        >
                                            <div class="modal-dialog">
                                                <div
                                                    class="modal-content text-start"
                                                >
                                                    <div
                                                        class="modal-header border-0 pb-0"
                                                    >
                                                        <h5
                                                            class="modal-title"
                                                            id="deleteModalLabel{{ $doc->id }}"
                                                        >
                                                            Hapus Permanen
                                                            Dokumen
                                                        </h5>
                                                        <button
                                                            type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"
                                                        ></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin
                                                        menghapus dokumen
                                                        <strong
                                                            >{{ $doc->nama_dokumen }}</strong
                                                        >
                                                        secara permanen?
                                                        <div
                                                            class="alert alert-danger mt-3 mb-0"
                                                        >
                                                            <i
                                                                class="bi bi-exclamation-triangle-fill me-2"
                                                            ></i>
                                                            File fisik akan
                                                            dihapus dan tidak
                                                            dapat dipulihkan.
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="modal-footer border-0 pt-0"
                                                    >
                                                        <button
                                                            type="button"
                                                            class="btn btn-light"
                                                            data-bs-dismiss="modal"
                                                        >
                                                            Batal
                                                        </button>
                                                        <form
                                                            action="{{ route('recycle-bin.destroy', $doc->id) }}"
                                                            method="POST"
                                                        >
                                                            @csrf
                                                            @method ('DELETE')
                                                            <button
                                                                type="submit"
                                                                class="btn btn-danger"
                                                            >
                                                                Hapus Permanen
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-state">
                                <td colspan="9" class="p-5 text-center">
                                    @if (\App\Models\Document::onlyTrashed()->count() === 0)
                                        <div class="empty-state py-4">
                                            <div class="empty-state-icon bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="bi bi-trash display-5"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark">Recycle Bin Kosong</h5>
                                            <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Tidak ada dokumen yang dihapus. Semua dokumen Anda aman di tempatnya.</p>
                                            <a href="{{ route('dokumen.index') }}" class="btn btn-outline-success px-4 py-2 rounded-pill transition-all hover-lift">
                                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Dokumen
                                            </a>
                                        </div>
                                    @else
                                        <div class="empty-state py-4">
                                            <div class="empty-state-icon bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="bi bi-search display-5"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark">Dokumen Tidak Ditemukan</h5>
                                            <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Kami tidak dapat menemukan dokumen di Recycle Bin yang cocok dengan filter atau kata kunci pencarian Anda.</p>
                                            <a href="{{ route('recycle-bin.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill transition-all hover-lift">
                                                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Semua Filter
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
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

    <!-- Empty Modal -->
    @if (auth()->user()->role === 'ADMIN')
        <div
            class="modal fade"
            id="emptyModal"
            tabindex="-1"
            aria-labelledby="emptyModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title" id="emptyModalLabel">
                            Kosongkan Recycle Bin
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin mengosongkan Recycle Bin?
                        <div class="alert alert-danger mt-3 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Semua file fisik dan data dokumen akan dihapus
                            secara permanen dan tidak dapat dipulihkan.
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>
                        <form
                            action="{{ route('recycle-bin.empty') }}"
                            method="POST"
                        >
                            @csrf
                            @method ('DELETE')
                            <button type="submit" class="btn btn-danger">
                                Kosongkan Semua
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@push ('scripts')
    <script>
        // Bulk Actions Logic
        const selectAllCheckbox = document.getElementById("selectAllCheckbox");
        const rowCheckboxes = document.querySelectorAll(".row-checkbox");
        const bulkActions = document.getElementById("bulk-actions");
        const selectedCount = document.getElementById("selected-count");

        function updateBulkActions() {
            const checkedCount = document.querySelectorAll(
                ".row-checkbox:checked",
            ).length;
            selectedCount.textContent = checkedCount;
            if (checkedCount > 0) {
                bulkActions.classList.remove("d-none");
                bulkActions.classList.add("d-flex");
            } else {
                bulkActions.classList.remove("d-flex");
                bulkActions.classList.add("d-none");
            }
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener("change", function () {
                rowCheckboxes.forEach((cb) => (cb.checked = this.checked));
                updateBulkActions();
            });
        }

        rowCheckboxes.forEach((cb) => {
            cb.addEventListener("change", function () {
                if (!this.checked && selectAllCheckbox.checked) {
                    selectAllCheckbox.checked = false;
                }
                const allChecked =
                    document.querySelectorAll(".row-checkbox:checked").length ===
                    rowCheckboxes.length;
                if (allChecked && rowCheckboxes.length > 0) {
                    selectAllCheckbox.checked = true;
                }
                updateBulkActions();
            });
        });

        function getSelectedIds() {
            return Array.from(document.querySelectorAll(".row-checkbox:checked")).map(
                (cb) => cb.value,
            );
        }

        function submitBulkRestore() {
            const ids = getSelectedIds();
            if (ids.length === 0) return;

            showGlobalConfirm(
                `Apakah Anda yakin ingin memulihkan ${ids.length} dokumen yang dipilih?`,
                () => {
                    const form = document.createElement("form");
                    form.method = "POST";
                    form.action = "{{ route("recycle-bin.bulk-restore") }}";

                    const csrfToken = document.createElement("input");
                    csrfToken.type = "hidden";
                    csrfToken.name = "_token";
                    csrfToken.value = "{{ csrf_token() }}";
                    form.appendChild(csrfToken);

                    ids.forEach((id) => {
                        const input = document.createElement("input");
                        input.type = "hidden";
                        input.name = "document_ids[]";
                        input.value = id;
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                },
                'primary'
            );
        }

        function submitBulkDelete() {
            const ids = getSelectedIds();
            if (ids.length === 0) return;

            showGlobalConfirm(
                `Peringatan!<br><br>Apakah Anda yakin ingin MENGHAPUS SECARA PERMANEN ${ids.length} dokumen yang dipilih?<br>File fisik juga akan dihapus dan tidak dapat dipulihkan!`,
                () => {
                    const form = document.createElement("form");
                    form.method = "POST";
                    form.action = "{{ route("recycle-bin.bulk-delete") }}";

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
                        input.name = "document_ids[]";
                        input.value = id;
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                }
            );
        }

    </script>
@endpush
