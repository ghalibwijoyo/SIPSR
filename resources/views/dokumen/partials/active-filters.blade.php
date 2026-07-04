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
