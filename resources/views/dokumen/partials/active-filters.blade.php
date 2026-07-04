<div class="d-flex flex-wrap gap-2 ms-2">
    @if(request('search'))
        <x-filter-tag route="dokumen.index" param="search" :value="request('search')" :label="request('search')" color="secondary" />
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
            <a href="{{ route('dokumen.index', array_merge(request()->except(['tanggal_dari', 'tanggal_sampai', 'page']), ['_filter' => 1])) }}" class="text-muted hover-danger text-decoration-none">
                <i class="bi bi-x-circle-fill"></i>
            </a>
        </span>
    @endif
    @if(request('category_id'))
        @foreach((array)request('category_id') as $cId)
            @php $cName = collect($categories)->firstWhere('id', $cId)->nama ?? 'Unknown'; @endphp
            <x-filter-tag route="dokumen.index" param="category_id" :value="$cId" :label="$cName" color="success" />
        @endforeach
    @endif
    @if(request('uploader_id'))
        @foreach((array)request('uploader_id') as $uId)
            @php $uName = collect($users)->firstWhere('id', $uId)->nama_lengkap ?? 'Unknown'; @endphp
            <x-filter-tag route="dokumen.index" param="uploader_id" :value="$uId" :label="$uName" color="warning" />
        @endforeach
    @endif
    @if(request('bank_id'))
        @foreach((array)request('bank_id') as $bId)
            @php $bName = collect($banks)->firstWhere('id', $bId)->nama ?? 'Unknown'; @endphp
            <x-filter-tag route="dokumen.index" param="bank_id" :value="$bId" :label="$bName" color="info" />
        @endforeach
    @endif
    @if(request('format'))
        @foreach((array)request('format') as $fmt)
            <x-filter-tag route="dokumen.index" param="format" :value="$fmt" :label="strtoupper($fmt)" color="danger" />
        @endforeach
    @endif
    
    @if(!empty(array_filter([request('search'), request('category_id'), request('uploader_id'), request('tanggal_dari'), request('tanggal_sampai'), request('format'), request('bank_id')])))
        <a href="{{ route('dokumen.index', ['reset' => 1]) }}" class="btn btn-sm btn-link text-danger text-decoration-none">Reset Semua</a>
    @endif
</div>
