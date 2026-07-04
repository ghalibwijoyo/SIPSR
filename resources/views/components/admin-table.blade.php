@props(['items', 'itemName'])

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">Nama {{ $itemName }}</th>
                        <th class="px-4 py-3 text-center">Jumlah Dokumen</th>
                        <th class="px-4 py-3 text-end text-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-4 py-3 fw-medium">
                                {{ $item->nama }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge bg-secondary rounded-pill">{{ $item->documents_count }}</span>
                            </td>
                            <td class="px-4 py-3 text-end text-nowrap">
                                <x-action-dropdown :item="$item" :itemName="$itemName" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                Belum ada {{ strtolower($itemName) }} yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-center align-items-center w-100">
                {{ $items->links('vendor.pagination.bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
