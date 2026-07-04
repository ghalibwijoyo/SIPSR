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
                                        <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
                                            <li>
                                                <button type="button" class="dropdown-item py-2 edit-bank-btn" data-bs-toggle="modal" data-bs-target="#editBankGlobalModal" data-id="{{ $Bank->id }}" data-nama="{{ $Bank->nama }}">
                                                    <i class="bi bi-pencil text-primary me-2"></i>Edit Bank
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button" class="dropdown-item py-2 text-danger delete-bank-btn" data-bs-toggle="modal" data-bs-target="#deleteBankGlobalModal" data-id="{{ $Bank->id }}" data-nama="{{ $Bank->nama }}" data-count="{{ $Bank->documents_count }}">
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

    {{-- Global Edit Bank Modal --}}
    <div class="modal fade text-start" id="editBankGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editBankForm" action="" method="POST">
                    @csrf
                    @method ('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bank</label>
                            <input type="text" name="nama" id="editBankNama" class="form-control" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Global Delete Bank Modal --}}
    <div class="modal fade text-start" id="deleteBankGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4">
                    <div class="mb-3" id="deleteBankIcon">
                        {{-- Icon will be injected by JS --}}
                    </div>
                    <h5 class="mb-2">Hapus Bank?</h5>
                    
                    <div id="deleteBankCantMsg" class="d-none">
                        <p class="text-muted mb-4">Bank <strong id="deleteBankCantNama"></strong> sedang digunakan oleh <span id="deleteBankCount"></span> dokumen. Anda tidak dapat menghapus Bank ini.</p>
                        <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Mengerti</button>
                    </div>

                    <div id="deleteBankCanMsg" class="d-none">
                        <p class="text-muted mb-4">Anda yakin ingin menghapus Bank <strong id="deleteBankCanNama"></strong> secara permanen?</p>
                        <form id="deleteBankForm" action="" method="POST">
                            @csrf
                            @method ('DELETE')
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit Bank
        const editButtons = document.querySelectorAll('.edit-bank-btn');
        const editForm = document.getElementById('editBankForm');
        const editNama = document.getElementById('editBankNama');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                
                editForm.action = `/admin/banks/${id}`;
                editNama.value = nama;
            });
        });

        // Delete Bank
        const deleteButtons = document.querySelectorAll('.delete-bank-btn');
        const deleteForm = document.getElementById('deleteBankForm');
        const iconDiv = document.getElementById('deleteBankIcon');
        const cantMsg = document.getElementById('deleteBankCantMsg');
        const canMsg = document.getElementById('deleteBankCanMsg');
        const cantNama = document.getElementById('deleteBankCantNama');
        const canNama = document.getElementById('deleteBankCanNama');
        const countSpan = document.getElementById('deleteBankCount');

        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const count = parseInt(this.getAttribute('data-count'));
                
                if (count > 0) {
                    iconDiv.innerHTML = '<i class="bi bi-exclamation-triangle text-warning fs-1"></i>';
                    cantMsg.classList.remove('d-none');
                    canMsg.classList.add('d-none');
                    cantNama.textContent = nama;
                    countSpan.textContent = count;
                } else {
                    iconDiv.innerHTML = '<i class="bi bi-trash text-danger fs-1"></i>';
                    cantMsg.classList.add('d-none');
                    canMsg.classList.remove('d-none');
                    canNama.textContent = nama;
                    deleteForm.action = `/admin/banks/${id}`;
                }
            });
        });
    });
</script>
@endpush
