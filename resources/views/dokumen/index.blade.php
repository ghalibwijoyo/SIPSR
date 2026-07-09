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
                        @include('dokumen.partials.active-filters')
                    </div>
                </div>
            </form>
        </div>
    </div>

    @section('modals')
    {{-- Offcanvas Advanced Filter Panel --}}
    @include('dokumen.partials.advanced-filter')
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
                    class="table table-fixed table-hover table-striped align-middle mb-0"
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
                            <th class="d-mobile-none" style="width: 15%;">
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
                            <th style="width: 25%;">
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
                            <th style="width: 50px">Jenis</th>
                            <th style="width: 12%">Nama Bank</th>
                            <th style="width: 12%">Kategori</th>
                            <th style="width: 10%">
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
                            <th class="d-mobile-none" style="width: 12%">Uploader</th>
                            <th
                                class="text-end text-nowrap pe-4"
                                style="width: 130px"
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
                                        <span class="js-dynamic-truncate" data-fulltext="{{ $doc->nama_dokumen }}" data-max-limit="80">
                                            {{ Str::limit($doc->nama_dokumen, 80) }}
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
                                                <form id="form-delete-{{ $doc->id }}" method="POST" action="{{ route('dokumen.destroy', $doc) }}">
                                                    @csrf
                                                    @method ('DELETE')
                                                    <button type="button" class="dropdown-item py-2 text-danger" onclick="showGlobalConfirm('Hapus dokumen ini ke Recycle Bin?', () => document.getElementById('form-delete-{{ $doc->id }}').submit());">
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
                                <td colspan="10" class="p-5 text-center">
                                    @if (\App\Models\Document::count() === 0)
                                        <div class="empty-state py-4">
                                            <div class="empty-state-icon bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="bi bi-folder-plus display-5"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark">Belum Ada Dokumen</h5>
                                            <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Sistem belum memiliki dokumen apa pun. Silakan mulai dengan mengunggah dokumen pertama Anda.</p>
                                            <a href="{{ route('dokumen.create') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm transition-all hover-lift">
                                                <i class="bi bi-cloud-arrow-up me-2"></i>Unggah Dokumen
                                            </a>
                                        </div>
                                    @else
                                        <div class="empty-state py-4">
                                            <div class="empty-state-icon bg-warning-subtle text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                                <i class="bi bi-search display-5"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark">Dokumen Tidak Ditemukan</h5>
                                            <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Kami tidak dapat menemukan dokumen yang cocok dengan filter atau kata kunci pencarian Anda. Silakan ubah kriteria pencarian.</p>
                                            <a href="{{ route('dokumen.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill transition-all hover-lift">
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

            showGlobalConfirm(
                `Apakah Anda yakin ingin menghapus ${ids.length} dokumen yang dipilih ke Recycle Bin?`,
                () => {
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
            );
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
    </script>
@endpush
