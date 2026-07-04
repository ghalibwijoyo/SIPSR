@extends ('layouts.app')

@section ('title', 'Manajemen Kategori — ArsiPSR')

@section ('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Manajemen Kategori</h4>
        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addCategoryModal"
        >
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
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
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3 text-center">
                                Jumlah Dokumen
                            </th>
                            <th class="px-4 py-3 text-end text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-4 py-3 fw-medium">
                                    {{ $category->nama }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="badge bg-secondary rounded-pill"
                                        >{{ $category->documents_count }}</span
                                    >
                                </td>
                                <td class="px-4 py-3 text-end text-nowrap">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle border-0 dropdown-toggle-no-caret px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 150px;">
                                            <li>
                                                <button type="button" class="dropdown-item py-2 edit-category-btn" data-bs-toggle="modal" data-bs-target="#editCategoryGlobalModal" data-id="{{ $category->id }}" data-nama="{{ $category->nama }}">
                                                    <i class="bi bi-pencil text-primary me-2"></i>Edit Kategori
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button" class="dropdown-item py-2 text-danger delete-category-btn" data-bs-toggle="modal" data-bs-target="#deleteCategoryGlobalModal" data-id="{{ $category->id }}" data-nama="{{ $category->nama }}" data-count="{{ $category->documents_count }}">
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
                                    Belum ada kategori yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($categories->hasPages())
                <div
                    class="card-footer bg-white border-top py-3 d-flex justify-content-center align-items-center w-100"
                >
                    {{ $categories->links('vendor.pagination.bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    {{-- Global Edit Category Modal --}}
    <div class="modal fade text-start" id="editCategoryGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editCategoryForm" action="" method="POST">
                    @csrf
                    @method ('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="nama" id="editCategoryNama" class="form-control" required />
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

    {{-- Global Delete Category Modal --}}
    <div class="modal fade text-start" id="deleteCategoryGlobalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4">
                    <div class="mb-3" id="deleteCategoryIcon">
                        {{-- Icon will be injected by JS --}}
                    </div>
                    <h5 class="mb-2">Hapus Kategori?</h5>

                    <div id="deleteCategoryCantMsg" class="d-none">
                        <p class="text-muted mb-4">Kategori <strong id="deleteCategoryCantNama"></strong> sedang digunakan oleh <span id="deleteCategoryCount"></span> dokumen. Anda tidak dapat menghapus kategori ini.</p>
                        <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Mengerti</button>
                    </div>

                    <div id="deleteCategoryCanMsg" class="d-none">
                        <p class="text-muted mb-4">Anda yakin ingin menghapus kategori <strong id="deleteCategoryCanNama"></strong> secara permanen?</p>
                        <form id="deleteCategoryForm" action="" method="POST">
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

    {{-- Add Category Modal --}}
    <div
        class="modal fade text-start"
        id="addCategoryModal"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori Baru</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                required
                                placeholder="Contoh: Surat Keputusan"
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
                            Simpan Kategori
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
        // Edit Category
        const editButtons = document.querySelectorAll('.edit-category-btn');
        const editForm = document.getElementById('editCategoryForm');
        const editNama = document.getElementById('editCategoryNama');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                
                editForm.action = `/admin/categories/${id}`;
                editNama.value = nama;
            });
        });

        // Delete Category
        const deleteButtons = document.querySelectorAll('.delete-category-btn');
        const deleteForm = document.getElementById('deleteCategoryForm');
        const iconDiv = document.getElementById('deleteCategoryIcon');
        const cantMsg = document.getElementById('deleteCategoryCantMsg');
        const canMsg = document.getElementById('deleteCategoryCanMsg');
        const cantNama = document.getElementById('deleteCategoryCantNama');
        const canNama = document.getElementById('deleteCategoryCanNama');
        const countSpan = document.getElementById('deleteCategoryCount');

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
                    deleteForm.action = `/admin/categories/${id}`;
                }
            });
        });
    });
</script>
@endpush
