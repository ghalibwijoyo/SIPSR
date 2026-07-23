@extends ('layouts.app')

@section ('title', 'Log Aktivitas — ArsiPSR')

@section ('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Log Aktivitas Sistem</h1>
        @if(auth()->user()->role === 'ADMIN')
        <form action="{{ route('admin.aktivitas.empty') }}" method="POST" onsubmit="event.preventDefault(); showGlobalConfirm('Apakah Anda yakin ingin mengosongkan seluruh log aktivitas? Tindakan ini tidak dapat dibatalkan.', () => this.submit());">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger shadow-sm">
                <i class="bi bi-trash3-fill me-1"></i> Kosongkan Log
            </button>
        </form>
        @endif
    </div>

    {{-- Smart Search Bar & Quick Filters --}}
    <div class="card mb-3 border-0 shadow-sm" id="filter-card">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('aktivitas.index') }}"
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
                        >Cari Aktivitas</label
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
                            placeholder="Cari aktivitas, pengguna, IP address, atau browser..."
                            value="{{ request('search') }}"
                            aria-label="Cari aktivitas"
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
                                    :remove-url="route('aktivitas.index', array_merge(request()->except(['search', 'page']), ['_filter' => 1]))"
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
                                    :remove-url="route('aktivitas.index', array_merge(request()->except(['tanggal_dari', 'tanggal_sampai', 'page']), ['_filter' => 1]))"
                                />
                            @endif
                            @if(request('jenis_aktivitas'))
                                @foreach((array)request('jenis_aktivitas') as $jId)
                                    <x-filter-tag 
                                        theme="success"
                                        :label="str_replace('_', ' ', $jId)"
                                        :remove-url="route('aktivitas.index', array_merge(request()->except(['jenis_aktivitas', 'page']), ['jenis_aktivitas' => array_diff((array)request('jenis_aktivitas'), [$jId]), '_filter' => 1]))"
                                    />
                                @endforeach
                            @endif
                            @if(request('user_id'))
                                @foreach((array)request('user_id') as $uId)
                                    @php $uName = collect($users)->firstWhere('id', $uId)->nama_lengkap ?? 'Unknown'; @endphp
                                    <x-filter-tag 
                                        theme="warning"
                                        :label="$uName"
                                        :remove-url="route('aktivitas.index', array_merge(request()->except(['user_id', 'page']), ['user_id' => array_diff((array)request('user_id'), [$uId]), '_filter' => 1]))"
                                    />
                                @endforeach
                            @endif
                            @if(request('ip_address'))
                                <x-filter-tag 
                                    theme="info"
                                    :label="request('ip_address')"
                                    :remove-url="route('aktivitas.index', array_merge(request()->except(['ip_address', 'page']), ['_filter' => 1]))"
                                />
                            @endif
                            @if(request('user_agent'))
                                <x-filter-tag 
                                    theme="danger"
                                    label="Browser Difilter"
                                    :remove-url="route('aktivitas.index', array_merge(request()->except(['user_agent', 'page']), ['_filter' => 1]))"
                                />
                            @endif
                            
                            @if(!empty(array_filter([request('search'), request('jenis_aktivitas'), request('user_id'), request('ip_address'), request('user_agent'), request('tanggal_dari'), request('tanggal_sampai')])))
                                <a href="{{ route('aktivitas.index', ['reset' => 1]) }}" class="btn btn-sm btn-link text-danger text-decoration-none">Reset Semua</a>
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
            action="{{ route('aktivitas.index') }}"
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

                <!-- Jenis Aktivitas -->
                <div class="card bg-success-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label
                            for="jenis_aktivitas"
                            class="form-label small fw-bold"
                            >Jenis Aktivitas</label
                        >
                        <select
                            name="jenis_aktivitas[]"
                            id="jenis_aktivitas"
                            class="form-select tom-select"
                            data-placeholder="Pilih Aktivitas"
                            multiple
                        >
                            @foreach ($jenisAktivitasList as $jenis)
                                <option
                                    value="{{ $jenis }}"
                                    {{ in_array($jenis, (array)request('jenis_aktivitas', [])) ? 'selected' : '' }}
                                >
                                    {{ str_replace('_', ' ', $jenis) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Pengguna -->
                <div class="card bg-warning-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label for="user_id" class="form-label small fw-bold"
                            >Pengguna</label
                        >
                        <select name="user_id[]" id="user_id" class="form-select tom-select" data-placeholder="Pilih Pengguna" multiple>
                            @foreach ($users as $user)
                                <option
                                    value="{{ $user->id }}"
                                    {{ in_array($user->id, (array)request('user_id', [])) ? 'selected' : '' }}
                                >
                                    {{ $user->nama_lengkap }} ({{ $user->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- IP Address -->
                <div class="card bg-info-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label for="ip_address" class="form-label small fw-bold"
                            >IP Address</label
                        >
                        <input
                            type="text"
                            class="form-control"
                            id="ip_address"
                            name="ip_address"
                            value="{{ request('ip_address') }}"
                            placeholder="Contoh: 192.168.1.1"
                        />
                    </div>
                </div>

                <!-- User Agent -->
                <div class="card bg-danger-subtle border-0 mb-3">
                    <div class="card-body p-3">
                        <label for="user_agent" class="form-label small fw-bold"
                            >Browser / Device</label
                        >
                        <input
                            type="text"
                            class="form-control"
                            id="user_agent"
                            name="user_agent"
                            value="{{ request('user_agent') }}"
                            placeholder="Contoh: Chrome atau Windows"
                        />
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
                                    aria-label="Filter aktivitas dari tanggal"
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
                                    aria-label="Filter aktivitas sampai tanggal"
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
                                aria-label="Filter aktivitas hari ini"
                            >
                                Hari Ini
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="7"
                                onclick="setDateRange(7, 0); return false;"
                                aria-label="Filter aktivitas 1 minggu terakhir"
                            >
                                1 Minggu
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 quick-preset-btn"
                                data-days="30"
                                onclick="setDateRange(30, 0); return false;"
                                aria-label="Filter aktivitas 1 bulan terakhir"
                            >
                                1 Bulan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer p-3 border-top bg-light d-flex gap-2 mt-auto">
                <a
                    href="{{ route('aktivitas.index', ['reset' => 1]) }}"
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

    <!-- Data Table Section -->
    <div class="card shadow-sm border-0">
        <div
            class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center"
        >
            <h5 class="card-title mb-0 fw-semibold">
                <i class="bi bi-activity me-2 text-sipsr-primary"></i>
                Log Aktivitas
                <span
                    class="badge bg-secondary ms-1"
                    >{{ $logs->total() }}</span
                >
            </h5>

            <div class="d-flex align-items-center gap-3">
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
        <div class="card-body p-0">
            <div class="table-responsive">
                <table
                    class="table table-fixed table-hover table-striped align-middle mb-0"
                    id="aktivitas-table"
                 style="min-width: 1000px;">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th class="ps-4" style="width: 15%">Waktu</th>
                            <th style="width: 15%">User</th>
                            <th style="width: 10%">Role</th>
                            <th style="width: 15%">Aktivitas</th>
                            <th style="width: 20%">Detail</th>
                            <th style="width: 10%">IP Address</th>
                            <th class="pe-4" style="width: 15%">Browser/Device</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td class="ps-4 small text-muted text-nowrap">
                                    {{ $log->created_at?->format('d M Y') ?? '-' }}<br />
                                    <span
                                        class="fw-semibold text-dark"
                                        >{{ $log->created_at?->format('H:i:s') ?? '' }}</span
                                    >
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        {{ $log->user->nama_lengkap ?? '-' }}
                                    </div>
                                    <div class="small text-muted">
                                        {{ $log->user->nik ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    @if ($log->role_saat_itu === 'ADMIN')
                                        <span class="badge bg-danger"
                                            >ADMIN</span
                                        >
                                    @else
                                        <span class="badge bg-primary"
                                            >STAFF</span
                                        >
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle"
                                    >
                                        {{ $log->jenis_aktivitas }}
                                    </span>
                                </td>
                                <td class="small">{{ $log->detail }}</td>
                                <td class="small font-monospace text-muted">
                                    {{ $log->ip_address ?: '-' }}
                                </td>
                                <td
                                    class="pe-4 small text-muted"
                                    title="{{ $log->user_agent }}"
                                >
                                    @if ($log->user_agent)
                                        <span class="js-dynamic-truncate" data-fulltext="{{ $log->user_agent }}" data-max-limit="30">{{ Str::limit($log->user_agent, 30) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4">
                                    <div
                                        class="alert alert-warning text-start mb-0"
                                    >
                                        <h5 class="alert-heading">
                                            <i class="bi bi-search me-2"></i>
                                            Tidak ada hasil
                                        </h5>
                                        <p>Log aktivitas dengan filter Anda tidak ditemukan.</p>
                                        <ul class="mb-0">
                                            <li>
                                                Coba filter jenis aktivitas atau
                                                rentang waktu yang lebih umum
                                            </li>
                                            <li>
                                                <a
                                                    href="{{ route('aktivitas.index') }}"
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

        <div
            class="card-footer bg-white border-top-0 py-4 d-flex justify-content-center align-items-center w-100 position-relative"
            style="min-height: 80px"
        >
            @if ($logs->hasPages())
                {{ $logs->links('vendor.pagination.bootstrap-5') }}
            @endif
        </div>

        <x-scroll-to-top />
    </div>
@endsection

@push ('scripts')
    <script>
@endpush
