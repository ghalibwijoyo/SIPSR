@extends ('layouts.app')

@section ('title', 'Manajemen Bank — ArsiPSR')

@section ('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Manajemen Bank</h4>
        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addBankModal"
        >
            <i class="bi bi-plus-circle me-1"></i> Tambah Bank
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table
                    class="table table-hover table-striped align-middle mb-0"
                >
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Nama Bank</th>
                            <th class="px-4 py-3 text-center">
                                Jumlah Dokumen
                            </th>
                            <th class="px-4 py-3 text-end text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($banks as $Bank)
                            <tr>
                                <td class="px-4 py-3 fw-medium">
                                    {{ $Bank->nama }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="badge bg-secondary rounded-pill"
                                        >{{ $Bank->documents_count }}</span
                                    >
                                </td>
                                <td class="px-4 py-3 text-end text-nowrap">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Aksi">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
                                            <li>
                                                <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#editBankModal{{ $Bank->id }}">
                                                    <i class="bi bi-pencil text-primary me-2"></i>Edit Bank
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button" class="dropdown-item py-2 text-danger" data-bs-toggle="modal" data-bs-target="#deleteBankModal{{ $Bank->id }}">
                                                    <i class="bi bi-trash me-2"></i>Hapus
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td
                                    colspan="3"
                                    class="text-center py-4 text-muted"
                                >
                                    Belum ada Bank yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($banks->hasPages())
                <div
                    class="card-footer bg-white border-top py-3 d-flex justify-content-center align-items-center w-100"
                >
                    {{ $banks->links('vendor.pagination.bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    @foreach ($banks as $Bank)
        {{-- Edit Bank Modal --}}
        <div
            class="modal fade text-start"
            id="editBankModal{{ $Bank->id }}"
            tabindex="-1"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Bank</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <form
                        action="{{ route('banks.update', $Bank->id) }}"
                        method="POST"
                    >
                        @csrf
                        @method ('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nama Bank</label>
                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    value="{{ $Bank->nama }}"
                                    required
                                />
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Delete Bank Modal --}}
        <div
            class="modal fade text-start"
            id="deleteBankModal{{ $Bank->id }}"
            tabindex="-1"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-0">
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body text-center pb-4">
                        <div class="mb-3">
                            @if ($Bank->documents_count > 0)
                                <i
                                    class="bi bi-exclamation-triangle text-warning fs-1"
                                ></i>
                            @else
                                <i class="bi bi-trash text-danger fs-1"></i>
                            @endif
                        </div>
                        <h5 class="mb-2">Hapus Bank?</h5>

                        @if ($Bank->documents_count > 0)
                            <p class="text-muted mb-4">Bank <strong>{{ $Bank->nama }}</strong> sedang digunakan oleh {{ $Bank->documents_count }} dokumen. Anda tidak dapat menghapus Bank ini.</p>
                            <button
                                type="button"
                                class="btn btn-light w-100"
                                data-bs-dismiss="modal"
                            >
                                Mengerti
                            </button>
                        @else
                            <p class="text-muted mb-4">Anda yakin ingin menghapus Bank <strong>{{ $Bank->nama }}</strong> secara permanen?</p>
                            <form
                                action="{{ route('banks.destroy', $Bank->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method ('DELETE')
                                <button
                                    type="button"
                                    class="btn btn-light me-2"
                                    data-bs-dismiss="modal"
                                >
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-danger">
                                    Ya, Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Add Bank Modal --}}
    <div
        class="modal fade text-start"
        id="addBankModal"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bank Baru</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <form action="{{ route('banks.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bank</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                required
                                placeholder="Contoh: Bank Mandiri"
                            />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Simpan Bank
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
